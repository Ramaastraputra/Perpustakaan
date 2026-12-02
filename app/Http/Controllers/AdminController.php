<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            ['label' => 'Judul Buku', 'value' => Book::count(), 'icon' => 'menu_book', 'bg' => 'bg-mint text-primary'],
            ['label' => 'Anggota Terdaftar', 'value' => User::where('role', 'anggota')->count(), 'icon' => 'group', 'bg' => 'bg-soft text-primary'],
            ['label' => 'Peminjaman Aktif', 'value' => Loan::where('status', 'aktif')->count(), 'icon' => 'swap_horiz', 'bg' => 'bg-sand text-amber-800'],
            ['label' => 'Terlambat', 'value' => Loan::where('status', 'aktif')->whereDate('due_date', '<', today())->count(), 'icon' => 'schedule', 'bg' => 'bg-red-100 text-red-700'],
        ];

        $latest = Loan::with(['user', 'book'])->where('status', 'aktif')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }

    public function anggota()
    {
        $members = User::where('role', 'anggota')
            ->withCount(['loans as active_loans_count' => fn($q) => $q->where('status', 'aktif')])
            ->orderBy('name')->get();

        return view('admin.anggota', compact('members'));
    }

    public function peminjaman()
    {
        $loans = Loan::with(['user', 'book'])->where('status', 'aktif')->orderBy('due_date')->get();

        return view('admin.peminjaman', compact('loans'));
    }

    public function kembali(Loan $loan)
    {
        if ($loan->status === 'aktif') {
            $loan->update(['status' => 'dikembalikan', 'returned_at' => now()]);
            $loan->book->increment('stock');
            if ($loan->late_days === 0) {
                $loan->user->reward(50, 0, 'Bonus Pengembalian Tepat Waktu: ' . $loan->book->title);
            }
        }

        return back()->with('success', 'Buku "' . $loan->book->title . '" berhasil dikembalikan.');
    }
}