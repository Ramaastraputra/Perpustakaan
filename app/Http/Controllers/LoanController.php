<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    const MAX_LOANS = 3;
    const LOAN_DAYS = 14;

    public function store(Book $book)
    {
        $user = Auth::user();
        if ($user->card_status === 'dibekukan') {
            return back()->with('error', 'Kartu anggota Anda dibekukan. Silakan hubungi pustakawan.');
        }

        // Hanya buku fisik yang bisa dipinjam
        if ($book->type !== 'fisik') {
            return back()->with('error', 'Buku ini berupa E-Book dan tidak perlu dipinjam.');
        }

        // Stok habis
        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // Kuota maksimal 3 buku aktif
        $activeCount = $user->loans()->where('status', 'aktif')->count();
        if ($activeCount >= self::MAX_LOANS) {
            return back()->with('error', 'Kuota peminjaman Anda sudah penuh (maksimal ' . self::MAX_LOANS . ' buku aktif).');
        }

        // Buku yang sama tidak boleh dipinjam dua kali
        $alreadyBorrowed = $user->loans()
            ->where('book_id', $book->id)
            ->where('status', 'aktif')
            ->exists();
        if ($alreadyBorrowed) {
            return back()->with('error', 'Anda sedang meminjam buku ini.');
        }

        Loan::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(self::LOAN_DAYS),
            'status' => 'aktif',
        ]);

        $book->decrement('stock');

        // Tandai reservasi (jika ada) sebagai selesai
        Reservation::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'selesai']);

        return back()->with('success', 'Berhasil meminjam "' . $book->title . '". Tenggat pengembalian: ' . now()->addDays(self::LOAN_DAYS)->translatedFormat('j F Y') . '.');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $loans = $user->loans()
            ->with([
                'book' => fn($q) => $q->withCount([
                    'reservations as queue_count' => fn($r) => $r->where('status', 'menunggu'),
                ])
            ])
            ->where('status', 'aktif')
            ->orderBy('due_date')
            ->get();

        // Filter riwayat: 30 hari, 90 hari, atau semua
        $range = in_array($request->input('riwayat'), ['30', '90', 'semua']) ? $request->input('riwayat') : '30';

        $historyQuery = $user->loans()->with('book')->where('status', 'dikembalikan');
        if ($range !== 'semua') {
            $historyQuery->where('returned_at', '>=', now()->subDays((int) $range)->startOfDay());
        }
        $history = $historyQuery->orderByDesc('returned_at')->get();

        // Statistik kepatuhan
        $returnedTotal = $user->loans()->where('status', 'dikembalikan')->count();
        $onTime = $user->loans()->where('status', 'dikembalikan')
            ->whereColumn('returned_at', '<=', 'due_date')->count();
        $score = $returnedTotal ? (int) round($onTime / $returnedTotal * 100) : 100;

        return view('peminjaman', [
            'loans' => $loans,
            'history' => $history,
            'range' => $range,
            'max' => self::MAX_LOANS,
            'returnedTotal' => $returnedTotal,
            'score' => $score,
            'nearest' => $loans->first(),
        ]);
    }

    public function export()
    {
        $rows = Auth::user()->loans()->with('book')
            ->where('status', 'dikembalikan')->orderByDesc('returned_at')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Judul', 'Penulis', 'Tgl Peminjaman', 'Tgl Pengembalian', 'Total Perpanjangan']);
            foreach ($rows as $l) {
                fputcsv($out, [
                    $l->book->title,
                    $l->book->author,
                    $l->borrowed_at->format('Y-m-d'),
                    $l->returned_at?->format('Y-m-d'),
                    $l->renew_count,
                ]);
            }
            fclose($out);
        }, 'riwayat-peminjaman.csv', ['Content-Type' => 'text/csv']);
    }

    public function kembalikan(Loan $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);

        if ($loan->status === 'aktif') {
            $loan->update(['status' => 'dikembalikan', 'returned_at' => now()]);
            $loan->book->increment('stock');
            if ($loan->late_days === 0) {
                Auth::user()->reward(50, 0, 'Bonus Pengembalian Tepat Waktu: ' . $loan->book->title);
            }
        }

        return back()->with('success', 'Buku "' . $loan->book->title . '" berhasil dikembalikan.');
    }

    public function perpanjang(Loan $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);

        if ($loan->status !== 'aktif') {
            return back()->with('error', 'Peminjaman ini sudah selesai.');
        }
        if ($loan->renew_count >= 2) {
            return back()->with('error', 'Batas perpanjangan (2 kali) sudah tercapai.');
        }
        if ($loan->late_days > 0) {
            return back()->with('error', 'Buku sudah melewati tenggat, silakan kembalikan terlebih dahulu.');
        }
        if (Reservation::where('book_id', $loan->book_id)->where('status', 'menunggu')->exists()) {
            return back()->with('error', 'Buku ini sedang diantre anggota lain, tidak bisa diperpanjang.');
        }

        $newDue = Carbon::parse($loan->due_date)->addDays(self::LOAN_DAYS);

        $loan->update([
            'due_date' => $newDue,
            'renew_count' => $loan->renew_count + 1,
        ]);

        return back()->with('success', 'Peminjaman diperpanjang sampai ' . $newDue->translatedFormat('j F Y') . '.');
    }
}