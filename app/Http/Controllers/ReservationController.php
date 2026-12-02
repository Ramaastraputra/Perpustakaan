<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function store(Book $book)
    {
        $user = Auth::user();

        if ($book->type !== 'fisik' || $book->stock > 0) {
            return back()->with('error', 'Buku ini tersedia, silakan langsung dipinjam.');
        }

        if ($user->loans()->where('book_id', $book->id)->where('status', 'aktif')->exists()) {
            return back()->with('error', 'Anda sedang meminjam buku ini.');
        }

        $sudah = Reservation::where('user_id', $user->id)
            ->where('book_id', $book->id)->where('status', 'menunggu')->exists();
        if ($sudah) {
            return back()->with('error', 'Anda sudah mereservasi buku ini.');
        }

        Reservation::create(['user_id' => $user->id, 'book_id' => $book->id]);

        return back()->with('success', 'Reservasi "' . $book->title . '" berhasil. Anda masuk antrean.');
    }

    public function destroy(Book $book)
    {
        Reservation::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Reservasi dibatalkan.');
    }
}