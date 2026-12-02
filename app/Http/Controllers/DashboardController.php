<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $styles = [
            ['color' => 'from-emerald-800 to-emerald-950', 'bar' => 'bg-primary', 'accent' => 'text-primary'],
            ['color' => 'from-orange-200 to-orange-400', 'bar' => 'bg-brown', 'accent' => 'text-brown'],
        ];

        $loans = Auth::user()->loans()->with('book')
            ->where('status', 'aktif')->orderBy('due_date')->get();

        $borrowed = $loans->values()->map(function ($loan, $i) use ($styles) {
            $days = (int) now()->startOfDay()->diffInDays($loan->due_date, false);

            return [
                'title' => $loan->book->title,
                'cover' => $loan->book->cover,
                'author' => $loan->book->author,
                'category' => $loan->book->category,
                'due' => ($days >= 0 ? $days . ' hari lagi' : 'terlambat ' . abs($days) . ' hari')
                    . ' (' . $loan->due_date->translatedFormat('j M Y') . ')',
                'page' => $loan->current_page,
                'total' => $loan->book->pages ?? 300,
            ] + $styles[$i % 2];
        })->all();

        $recommendations = Book::where('type', 'fisik')->orderByDesc('rating')->take(3)->get()
            ->map(fn($b) => [
                'title' => $b->title,
                'cover' => $b->cover,
                'author' => $b->author,
                'rating' => $b->rating,
                'tags' => array_values(array_filter([$b->category, $b->genre_label])),
                'desc' => $b->description,
                'stock' => $b->stock,
                'color' => 'from-stone-200 to-stone-400',
            ])->all();

        return view('dashboard', [
            'user' => Auth::user()->profile(),
            'borrowed' => $borrowed,
            'recommendations' => $recommendations,
        ]);
    }
}