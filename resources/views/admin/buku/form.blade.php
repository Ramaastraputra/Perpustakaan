@extends('layouts.app')

@section('title', 'Form Buku - Pustaka Tenang')

@section('content')
    @php
        $editing = $book->exists;
        $fields = [
            ['title', 'Judul Buku', 'text'],
            ['author', 'Penulis', 'text'],
            ['category', 'Kategori (contoh: Sains, Fiksi)', 'text'],
            ['genre_label', 'Label Genre (opsional)', 'text'],
            ['location', 'Lokasi Rak (buku fisik)', 'text'],
            ['file_format', 'Format File (E-Book)', 'text'],
            ['pages', 'Jumlah Halaman', 'number'],
            ['stock', 'Stok Eksemplar', 'number'],
        ];
    @endphp

    <section>
        <h1 class="text-3xl font-bold">{{ $editing ? 'Ubah Buku' : 'Tambah Buku' }}</h1>
    </section>

    @if ($errors->any())
        <div class="rounded-2xl bg-red-100 p-4 text-sm text-red-800">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $e)
                <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.buku.update', $book) : route('admin.buku.store') }}"
        class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($fields as [$name, $label, $type])
                <div>
                    <label class="text-sm font-medium">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $name }}"
                        value="{{ old($name, $book->$name ?? ($name === 'stock' ? 0 : '')) }}"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                </div>
            @endforeach

            <div>
                <label class="text-sm font-medium">Jenis Buku</label>
                <select name="type" class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none">
                    <option value="fisik" @selected(old('type', $book->type) === 'fisik')>Fisik</option>
                    <option value="ebook" @selected(old('type', $book->type) === 'ebook')>E-Book</option>
                </select>
            </div>
        </div>

        <div>
            <label class="text-sm font-medium">Sampul Buku (JPG/PNG, maks 2 MB)</label>
            <input type="file" name="cover" accept="image/*" class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 text-sm">
            @if ($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" class="mt-2 h-24 rounded-lg" alt="Sampul">
            @endif
        </div>

        <div>
            <label class="text-sm font-medium">Deskripsi</label>
            <textarea name="description" rows="3"
                class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white">Simpan</button>
            <a href="{{ route('admin.buku.index') }}"
                class="rounded-xl bg-soft px-6 py-3 text-sm font-semibold text-primary">Batal</a>
        </div>
    </form>
@endsection