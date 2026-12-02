<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'genre_label' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'type' => 'required|in:fisik,ebook',
            'location' => 'nullable|string|max:150',
            'file_format' => 'nullable|string|max:50',
            'pages' => 'nullable|integer|min:1',
            'stock' => 'required|integer|min:0',
            'cover' => 'nullable|image|max:2048',
        ];
    }

    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('admin.buku.index', compact('books'));
    }

    public function create()
    {
        return view('admin.buku.form', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('admin.buku.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);
        }

        $book->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui.');
    }
    public function destroy(Book $book)
    {
        if (Loan::where('book_id', $book->id)->where('status', 'aktif')->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam.');
        }

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}