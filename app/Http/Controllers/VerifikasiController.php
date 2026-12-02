<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CardVerification;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    // Ringkasan status kartu & sirkulasi seorang anggota
    private function summary(User $m): array
    {
        $loans = $m->loans()->with('book')->where('status', 'aktif')->orderBy('due_date')->get();
        $max = LoanController::MAX_LOANS;
        $used = $loans->count();
        $fine = (int) $loans->sum(fn($l) => $l->fine);
        $expires = Carbon::parse($m->card_expires_at ?? $m->created_at->copy()->addYear()->endOfYear());

        $status = match (true) {
            $m->card_status === 'dibekukan' => 'dibekukan',
            $expires->lt(today()) => 'kedaluwarsa',
            $fine > 0 => 'denda',
            default => 'valid',
        };

        return [
            'loans' => $loans,
            'used' => $used,
            'max' => $max,
            'left' => max(0, $max - $used),
            'fine' => $fine,
            'late' => $loans->filter(fn($l) => $l->late_days > 0)->count(),
            'expires' => $expires,
            'status' => $status,
            'canLend' => $status === 'valid' && $used < $max,
        ];
    }

    public function index(Request $request)
    {
        $me = Auth::user();
        $q = trim((string) $request->input('id'));

        // QR kartu berbentuk "ID.TOKEN"; input manual / barcode hanya "ID"
        $lookup = $q;
        $token = null;
        if (str_contains($q, '.')) {
            [$lookup, $token] = explode('.', $q, 2);
        }
        $expired = false;

        $member = null;
        $info = null;
        $notFound = false;

        if ($q !== '') {
            $member = User::where('role', 'anggota')
                ->where(fn($w) => $w->where('member_id', $lookup)->orWhere('username', $lookup))
                ->first();

            if ($member && $token !== null && !hash_equals((string) $member->card_token, $token)) {
                $member = null;
                $expired = true;
            }

            if ($member) {
                $info = $this->summary($member);

                // Catat pemindaian (tidak dobel jika di-refresh dalam 30 detik)
                $dup = CardVerification::where('staff_id', $me->id)
                    ->where('member_id', $member->id)
                    ->where('created_at', '>=', now()->subSeconds(30))
                    ->exists();

                if (!$dup) {
                    CardVerification::create([
                        'staff_id' => $me->id,
                        'member_id' => $member->id,
                        'result' => $info['status'],
                    ]);
                }
            } else {
                $notFound = true;
            }
        }

        $books = collect();
        if ($info && $info['canLend']) {
            $books = Book::where('type', 'fisik')
                ->where('stock', '>', 0)
                ->whereNotIn('id', $info['loans']->pluck('book_id'))
                ->orderBy('title')->get();
        }

        $hour = now()->hour;

        return view('admin.verifikasi', [
            'q' => $lookup,
            'expired' => $expired,
            'member' => $member,
            'info' => $info,
            'notFound' => $notFound,
            'books' => $books,
            'recentScans' => CardVerification::with('member')->whereDate('created_at', today())->latest()->take(6)->get(),
            'archive' => CardVerification::with('member')->latest()->take(50)->get(),
            'shift' => $hour < 12 ? 'Pagi' : ($hour < 17 ? 'Siang' : 'Malam'),
            'staffName' => explode(' ', trim($me->name))[0],
        ]);
    }

    private function backTo(User $user)
    {
        return redirect()->route('admin.verifikasi', ['id' => $user->member_id ?? $user->username]);
    }

    public function toggleFreeze(User $user)
    {
        abort_if($user->role !== 'anggota', 404);

        if ($user->id === Auth::id()) {
            return $this->backTo($user)->with('error', 'Kartu Anda sendiri tidak dapat dibekukan.');
        }

        $freeze = $user->card_status !== 'dibekukan';
        $user->card_status = $freeze ? 'dibekukan' : 'aktif';
        $user->save();

        return $this->backTo($user)->with(
            'success',
            $freeze ? 'Kartu ' . $user->name . ' dibekukan.' : 'Kartu ' . $user->name . ' diaktifkan kembali.'
        );
    }

    public function lend(Request $request, User $user)
    {
        abort_if($user->role !== 'anggota', 404);

        $data = $request->validate(['book_id' => 'required|exists:books,id']);
        $info = $this->summary($user);
        $back = $this->backTo($user);

        if ($info['status'] !== 'valid') {
            return $back->with('error', 'Kartu belum memenuhi syarat untuk peminjaman.');
        }
        if ($info['left'] < 1) {
            return $back->with('error', 'Kuota peminjaman anggota sudah penuh.');
        }

        $book = Book::findOrFail($data['book_id']);

        if ($book->type !== 'fisik' || $book->stock < 1) {
            return $back->with('error', 'Stok buku ini sedang habis.');
        }
        if ($info['loans']->contains('book_id', $book->id)) {
            return $back->with('error', 'Anggota sedang meminjam buku ini.');
        }

        Loan::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(LoanController::LOAN_DAYS),
            'status' => 'aktif',
        ]);
        $book->decrement('stock');

        return $back->with('success', '"' . $book->title . '" dipinjamkan kepada ' . $user->name . '. Tenggat ' . now()->addDays(LoanController::LOAN_DAYS)->translatedFormat('j F Y') . '.');
    }
}