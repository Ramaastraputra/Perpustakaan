@extends('layouts.app')

@section('title', 'Dashboard Staf - Pustaka Tenang')

@section('content')
    <section>
        <h1 class="text-3xl font-bold">Dashboard Pustakawan</h1>
        <p class="mt-1 text-slate-600">Ringkasan koleksi, anggota, dan sirkulasi perpustakaan.</p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $s)
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $s['bg'] }}">
                    <span class="material-symbols-outlined">{{ $s['icon'] }}</span>
                </div>
                <p class="mt-3 text-3xl font-bold">{{ $s['value'] }}</p>
                <p class="text-sm text-slate-500">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Peminjaman Terbaru</h2>
            <a href="{{ route('admin.peminjaman') }}" class="text-sm font-semibold text-primary">Lihat semua ›</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Peminjam</th>
                        <th>Buku</th>
                        <th>Tenggat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $l)
                        <tr class="border-t border-soft">
                            <td class="py-3">{{ $l->user->name }}</td>
                            <td>{{ $l->book->title }}</td>
                            <td>{{ $l->due_date->translatedFormat('j M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-slate-500">Belum ada peminjaman aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection