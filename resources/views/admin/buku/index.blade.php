@extends('layouts.app')

@section('title', 'Kelola Buku - Pustaka Tenang')

@section('content')
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold">Kelola Buku</h1>
            <p class="mt-1 text-slate-600">{{ $books->count() }} judul dalam koleksi.</p>
        </div>
        <a href="{{ route('admin.buku.create') }}"
            class="flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white">
            <span class="material-symbols-outlined text-[20px]">add</span> Tambah Buku
        </a>
    </section>

    <section class="overflow-x-auto rounded-2xl bg-white p-4 shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase text-slate-500">
                <tr>
                    <th class="p-3">Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Stok</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $b)
                    <tr class="border-t border-soft">
                        <td class="p-3 font-medium">{{ $b->title }}</td>
                        <td>{{ $b->author }}</td>
                        <td>{{ $b->category }}</td>
                        <td>{{ $b->type === 'ebook' ? 'E-Book' : 'Fisik' }}</td>
                        <td>{{ $b->type === 'ebook' ? '-' : $b->stock }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.buku.edit', $b) }}"
                                class="rounded-lg bg-soft px-3 py-1.5 text-xs font-semibold text-primary">Ubah</a>
                            <form method="POST" action="{{ route('admin.buku.destroy', $b) }}" class="inline"
                                onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button
                                    class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection