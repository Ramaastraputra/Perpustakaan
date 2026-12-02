<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Note;
use App\Models\ReadingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingController extends Controller
{
    const DAILY_TARGET_MIN = 30;

    private function activeSession()
    {
        return ReadingSession::with('loan.book')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['berjalan', 'dijeda'])
            ->whereHas('loan', fn($q) => $q->where('status', 'aktif'))
            ->latest()->first();
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $session = $this->activeSession();

        $loans = $user->loans()->with('book')->where('status', 'aktif')->orderBy('due_date')->get();

        // Buku yang ditampilkan: dari sesi aktif, pilihan ?loan=, atau pinjaman pertama
        $loan = $session?->loan
            ?? $loans->firstWhere('id', (int) $request->input('loan'))
            ?? $loans->first();

        $book = $loan?->book;
        $total = $book ? ($book->pages ?: 300) : 0;
        $page = $loan ? min($loan->current_page, $total) : 0;
        $leftHours = round(max(0, $total - $page) * 1.1 / 60, 1);

        $notes = $book
            ? Note::where('user_id', $user->id)->where('book_id', $book->id)->latest()->take(5)->get()
            : collect();

        // Menit membaca hari ini
        $todaySeconds = ReadingSession::where('user_id', $user->id)
            ->where('created_at', '>=', now()->startOfDay())
            ->get()->sum(fn($s) => $s->elapsed);

        // Streak: hari berturut-turut yang punya sesi membaca
        $days = ReadingSession::where('user_id', $user->id)->get()
            ->map(fn($s) => $s->created_at->format('Y-m-d'))->unique();
        $cursor = now()->startOfDay();
        if (!$days->contains($cursor->format('Y-m-d'))) {
            $cursor = $cursor->subDay();
        }
        $streak = 0;
        while ($days->contains($cursor->format('Y-m-d'))) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return view('sesi', [
            'session' => $session,
            'loans' => $loans,
            'loan' => $loan,
            'book' => $book,
            'total' => $total,
            'page' => $page,
            'leftHours' => $leftHours,
            'notes' => $notes,
            'todayMin' => intdiv((int) $todaySeconds, 60),
            'streak' => $streak,
            'target' => self::DAILY_TARGET_MIN,
            'elapsed' => $session?->elapsed ?? 0,
            'ambient' => $session?->ambient ?? 'hujan',
            'volume' => $session?->volume ?? 65,
        ]);
    }

    public function start(Loan $loan)
    {
        abort_if($loan->user_id !== Auth::id() || $loan->status !== 'aktif', 403);

        if ($this->activeSession()) {
            return back()->with('error', 'Anda masih memiliki sesi membaca yang berjalan.');
        }

        ReadingSession::create([
            'user_id' => Auth::id(),
            'loan_id' => $loan->id,
            'start_page' => $loan->current_page,
            'resumed_at' => now(),
            'status' => 'berjalan',
        ]);

        return redirect()->route('sesi')->with('success', 'Sesi membaca dimulai. Selamat membaca!');
    }

    public function toggle()
    {
        $session = $this->activeSession();
        if (!$session) {
            return back()->with('error', 'Belum ada sesi yang berjalan.');
        }

        if ($session->status === 'berjalan') {
            $session->update([
                'accumulated_seconds' => $session->elapsed,
                'resumed_at' => null,
                'status' => 'dijeda',
            ]);
        } else {
            $session->update(['resumed_at' => now(), 'status' => 'berjalan']);
        }

        return back();
    }

    public function finish()
    {
        $session = $this->activeSession();
        if (!$session) {
            return back()->with('error', 'Belum ada sesi yang berjalan.');
        }

        $seconds = $session->elapsed;
        $loan = $session->loan;
        $total = $loan->book->pages ?: 300;
        $pagesRead = max(0, $loan->current_page - $session->start_page);
        $minutes = intdiv($seconds, 60);

        // Rumus hadiah (silakan ubah sesuai selera)
        $xp = $minutes * 2 + $pagesRead;   // 2 XP per menit + 1 XP per halaman
        $stars = intdiv($minutes, 5) * 3;     // 3 bintang tiap 5 menit

        $session->update([
            'accumulated_seconds' => $seconds,
            'resumed_at' => null,
            'ended_at' => now(),
            'status' => 'selesai',
            'xp_earned' => $xp,
            'stars_earned' => $stars,
        ]);

        Auth::user()->reward($xp, $stars, 'Sesi Membaca: ' . $loan->book->title);

        return redirect()->route('sesi')->with('summary', [
            'seconds' => $seconds,
            'page' => $loan->current_page,
            'total' => $total,
            'percent' => $total ? round($loan->current_page / $total * 100, 1) : 0,
            'xp' => $xp,
            'stars' => $stars,
        ]);
    }

    public function progress(Request $request, Loan $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);

        $max = $loan->book->pages ?: 300;
        $data = $request->validate(['page' => "required|integer|min:0|max:$max"]);

        $loan->update(['current_page' => $data['page']]);

        return back()->with('success', 'Progres tersimpan: halaman ' . $data['page'] . '.');
    }

    public function ambient(Request $request)
    {
        $data = $request->validate([
            'ambient' => 'required|in:hujan,kafe,hening',
            'volume' => 'required|integer|between:0,100',
        ]);

        $this->activeSession()?->update($data);

        return response()->json(['ok' => true]);
    }

    public function note(Request $request, Loan $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'page' => 'nullable|integer|min:0',
            'content' => 'required|string|max:1000',
        ], ['content.required' => 'Isi catatan wajib diisi.']);

        Note::create([
            'user_id' => Auth::id(),
            'book_id' => $loan->book_id,
            'page' => $data['page'] ?? null,
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Catatan tersimpan.');
    }
}