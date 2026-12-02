<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::withCount(['reservations as queue_count' => fn ($q) => $q->where('status', 'menunggu')]);

        // Pencarian judul, penulis, genre, atau kata kunci
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('genre_label', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Filter kategori (tab)
        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('category', $request->kategori);
        }

        // Urutan
        match ($request->input('urut', 'populer')) {
            'rating' => $query->orderByDesc('rating'),
            'judul' => $query->orderBy('title'),
            default => $query->orderByDesc('rating_count'),
        };

        $books = $query->get();
        $categories = Book::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('katalog', [
            'books' => $books,
            'categories' => $categories,
            'activeCat' => $request->input('kategori', 'Semua'),
            'sort' => $request->input('urut', 'populer'),
            'search' => $request->input('q', ''),
            'quota'      => ['used' => auth()->user()->loans()->where('status', 'aktif')->count(), 'max' => 3],
            'myReservations' => auth()->user()->reservations()->where('status', 'menunggu')->pluck('book_id')->all(),
        ]);
    }
}