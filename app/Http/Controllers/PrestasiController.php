<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Note;
use App\Models\ReadingSession;
use App\Models\Reward;
use App\Models\RewardLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PrestasiController extends Controller
{
    // ---------- Misi harian ----------
    private function missions(User $user): array
    {
        $today = now()->startOfDay();
        $sessions = ReadingSession::where('user_id', $user->id)->where('created_at', '>=', $today)->get();

        $readMin = intdiv((int) $sessions->sum(fn($s) => $s->elapsed), 60);
        $rainMin = intdiv((int) $sessions->where('ambient', 'hujan')->sum(fn($s) => $s->elapsed), 60);
        $notes = Note::where('user_id', $user->id)->where('created_at', '>=', $today)->count();

        $claimed = DB::table('mission_claims')
            ->where('user_id', $user->id)
            ->where('claimed_on', today()->toDateString())
            ->pluck('mission_key')->all();

        // key => [kategori, judul, deskripsi, progres, target, satuan, xp, bintang]
        $defs = [
            'rutinitas' => ['Rutinitas', 'Baca selama 20 Menit hari ini', 'Selesaikan sesi membaca buku apapun di ruang baca atau mode mandiri.', $readMin, 20, 'mnt', 25, 10],
            'refleksi' => ['Refleksi Diri', 'Catat 1 Kutipan Inspiratif', 'Simpan kutipan bermakna ke buku catatan refleksi santai Anda.', $notes, 1, 'Selesai', 15, 5],
            'suasana' => ['Suasana Audio', 'Membaca di Suasana Hujan Tenang', 'Aktifkan soundscape Hujan Tenang di bilik audio selama 15 menit.', $rainMin, 15, 'mnt', 30, 15],
        ];

        $out = [];
        foreach ($defs as $key => [$cat, $title, $desc, $val, $target, $unit, $xp, $stars]) {
            $val = min($val, $target);
            $out[] = [
                'key' => $key,
                'category' => $cat,
                'title' => $title,
                'desc' => $desc,
                'value' => $val,
                'target' => $target,
                'unit' => $unit,
                'xp' => $xp,
                'stars' => $stars,
                'done' => $val >= $target,
                'claimed' => in_array($key, $claimed),
            ];
        }

        return $out;
    }

    // ---------- Lencana ----------
    private function badges(User $user): array
    {
        $sessions = ReadingSession::where('user_id', $user->id)->get();

        $totalH = round($sessions->sum(fn($s) => $s->elapsed) / 3600, 1);
        $ambientH = round($sessions->whereIn('ambient', ['hujan', 'kafe'])->sum(fn($s) => $s->elapsed) / 3600, 1);
        $early = $sessions->filter(fn($s) => $s->created_at->hour < 7)->count();
        $returned = Loan::where('user_id', $user->id)->where('status', 'dikembalikan')->count();
        $genres = Loan::with('book')->where('user_id', $user->id)->get()->pluck('book.category')->unique()->count();

        // [key, ikon, warna, judul, deskripsi, nilai, target, satuan]
        $defs = [
            ['fajar', 'wb_sunny', 'bg-amber-100 text-amber-700', 'Pembaca Fajar', 'Menyelesaikan 3 kali sesi membaca saat matahari terbit (sebelum pukul 07:00).', $early, 3, 'Sesi'],
            ['kutu', 'auto_stories', 'bg-mint text-primary', 'Kutu Buku Santai', 'Menuntaskan 5 buku bacaan utuh dengan tempo rileks tanpa terburu-buru.', $returned, 5, 'Buku'],
            ['zen', 'spa', 'bg-peach text-brown', 'Fokus Zen', 'Menghabiskan akumulasi 3 jam membaca dengan iringan audio alami.', $ambientH, 3, 'Jam'],
            ['genre', 'category', 'bg-soft text-primary', 'Kolektor Genre', 'Pinjam dan baca minimal 5 buku dari kategori genre yang berlainan.', $genres, 5, 'Genre'],
            ['seratus', 'timer', 'bg-soft text-primary', 'Penjelajah 100 Jam', 'Dedikasikan waktu 100 jam di dalam ruang hening Pustaka Tenang.', $totalH, 100, 'Jam'],
        ];

        // Simpan lencana yang baru terbuka
        foreach ($defs as $d) {
            if ($d[5] >= $d[6]) {
                DB::table('user_badges')->insertOrIgnore([
                    'user_id' => $user->id,
                    'badge_key' => $d[0],
                    'unlocked_at' => now(),
                ]);
            }
        }
        $dates = DB::table('user_badges')->where('user_id', $user->id)->pluck('unlocked_at', 'badge_key');

        return collect($defs)->map(function ($d) use ($dates) {
            [$key, $icon, $color, $title, $desc, $val, $target, $unit] = $d;
            $unlocked = $val >= $target;

            return [
                'key' => $key,
                'icon' => $icon,
                'color' => $color,
                'title' => $title,
                'desc' => $desc,
                'value' => min($val, $target),
                'target' => $target,
                'unit' => $unit,
                'unlocked' => $unlocked,
                'date' => $unlocked && isset($dates[$key]) ? Carbon::parse($dates[$key]) : null,
            ];
        })->all();
    }

    // ---------- Halaman utama ----------
    public function index(Request $request)
    {
        $me = Auth::user();
        $isStaff = $me->activeRole() === 'pustakawan';

        $tab = ($isStaff || $request->input('tab') === 'peringkat') ? 'peringkat' : 'lencana';
        $period = in_array($request->input('periode'), ['pekan', 'bulan', 'semua']) ? $request->input('periode') : 'pekan';
        $roleFilter = in_array($request->input('peran'), ['anggota', 'pustakawan']) ? $request->input('peran') : 'semua';
        $search = trim((string) $request->input('q'));

        // Data pribadi (khusus anggota)
        $missions = [];
        $badges = [];
        $rewards = collect();
        $logs = collect();
        $next = null;
        $progress = 100;
        $weekHours = 0;

        if (!$isStaff) {
            $missions = $this->missions($me);
            $badges = $this->badges($me);
            $rewards = Reward::orderBy('cost')->get();
            $logs = RewardLog::where('user_id', $me->id)->where('stars', '!=', 0)->latest()->take(30)->get();
            $next = User::LEVELS[$me->level + 1] ?? null;
            $progress = $next ? min(100, round($me->xp / $next['xp'] * 100, 1)) : 100;
            $weekHours = round(
                ReadingSession::where('user_id', $me->id)
                    ->where('created_at', '>=', now()->startOfWeek())->get()
                    ->sum(fn($s) => $s->elapsed) / 3600,
                1
            );
        }

        // Papan peringkat
        $since = match ($period) {
            'pekan' => now()->startOfWeek(),
            'bulan' => now()->startOfMonth(),
            default => null,
        };

        $xpMap = RewardLog::selectRaw('user_id, SUM(xp) as total')
            ->when($since, fn($q) => $q->where('created_at', '>=', $since))
            ->groupBy('user_id')->pluck('total', 'user_id');

        $secMap = ReadingSession::selectRaw('user_id, SUM(accumulated_seconds) as total')
            ->when($since, fn($q) => $q->where('created_at', '>=', $since))
            ->groupBy('user_id')->pluck('total', 'user_id');

        $running = ReadingSession::where('status', 'berjalan')->pluck('user_id')->unique()->all();
        $recent = ReadingSession::where('created_at', '>=', now()->subDays(3))->pluck('user_id')->unique()->all();

        $ranking = User::all()->map(function ($u) use ($period, $xpMap, $secMap, $running, $recent) {
            return (object) [
                'user' => $u,
                'xp' => $period === 'semua' ? (int) $u->xp : (int) ($xpMap[$u->id] ?? 0),
                'seconds' => (int) ($secMap[$u->id] ?? 0),
                'status' => in_array($u->id, $running) ? 'Sesi Berlangsung'
                    : (in_array($u->id, $recent) ? 'Aktif Membaca' : 'Istirahat Santai'),
            ];
        })->sortByDesc('xp')->values();

        $ranking->each(function ($r, $i) {
            $r->rank = $i + 1;
        });

        $podium = $ranking->take(3)->values();

        $rows = $ranking->filter(function ($r) use ($search, $roleFilter) {
            if ($roleFilter !== 'semua' && $r->user->role !== $roleFilter) {
                return false;
            }
            if ($search !== '') {
                $hay = mb_strtolower($r->user->name . ' ' . $r->user->member_id . ' ' . $r->user->email);
                if (!str_contains($hay, mb_strtolower($search))) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('prestasi', [
            'me' => $me,
            'isStaff' => $isStaff,
            'tab' => $tab,
            'period' => $period,
            'roleFilter' => $roleFilter,
            'search' => $search,
            'missions' => $missions,
            'badges' => $badges,
            'rewards' => $rewards,
            'logs' => $logs,
            'next' => $next,
            'progress' => $progress,
            'weekHours' => $weekHours,
            'daysToReset' => (int) now()->startOfDay()->diffInDays(now()->next('Monday')),
            'podium' => $podium,
            'rows' => $rows,
            'totalUsers' => $ranking->count(),
        ]);
    }

    // ---------- Klaim misi ----------
    public function claim(string $key)
    {
        $user = Auth::user();
        abort_if($user->activeRole() === 'pustakawan', 403);

        $mission = collect($this->missions($user))->firstWhere('key', $key);
        abort_if(!$mission, 404);

        if ($mission['claimed']) {
            return back()->with('error', 'Hadiah misi ini sudah diklaim.');
        }
        if (!$mission['done']) {
            return back()->with('error', 'Misi belum selesai.');
        }

        $inserted = DB::table('mission_claims')->insertOrIgnore([
            'user_id' => $user->id,
            'mission_key' => $key,
            'claimed_on' => today()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted) {
            $user->reward($mission['xp'], $mission['stars'], 'Misi Harian: ' . $mission['title']);
        }

        return back()->with('success', 'Hadiah misi diklaim: +' . $mission['xp'] . ' XP dan +' . $mission['stars'] . ' Bintang.');
    }

    // ---------- Tukar hadiah ----------
    public function redeem(Reward $reward)
    {
        abort_if(Auth::user()->activeRole() === 'pustakawan', 403);

        $error = DB::transaction(function () use ($reward) {
            $r = Reward::lockForUpdate()->find($reward->id);
            $u = User::lockForUpdate()->find(Auth::id());

            if ($r->stock < 1) {
                return 'Stok hadiah sudah habis.';
            }
            if ($u->stars < $r->cost) {
                return 'Bintang Anda belum cukup untuk hadiah ini.';
            }

            $r->decrement('stock');
            $u->reward(0, -$r->cost, 'Penukaran: ' . $r->name);

            return null;
        });

        return $error
            ? back()->with('error', $error)
            : back()->with('success', 'Penukaran berhasil! Tunjukkan bukti ini ke meja pustakawan untuk mengambil "' . $reward->name . '".');
    }

    // ---------- Khusus pustakawan ----------
    public function sync()
    {
        foreach (User::where('role', 'anggota')->get() as $u) {
            $this->badges($u);
        }

        return back()->with('success', 'Data anggota berhasil disinkronkan.');
    }

    public function storeMember(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|min:4|max:30|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'anggota',
        ]);
        $user->update(['member_id' => 'AGT-' . str_pad($user->id, 4, '0', STR_PAD_LEFT)]);

        return back()->with('success', 'Anggota "' . $user->name . '" berhasil ditambahkan (' . $user->member_id . ').');
    }

    public function updateMember(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|min:8',
        ]);

        $user->fill(Arr::only($data, ['name', 'username', 'email']));
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('success', 'Data "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroyMember(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Akun Anda sendiri tidak dapat dihapus.');
        }
        if ($user->loans()->where('status', 'aktif')->exists()) {
            return back()->with('error', 'Tidak dapat dihapus: anggota masih memiliki peminjaman aktif.');
        }

        $user->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }
}