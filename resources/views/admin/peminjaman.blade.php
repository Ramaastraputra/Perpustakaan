@extends('layouts.app')

@section('title', 'Peminjaman Aktif - Pustaka Tenang')

@section('content')
    <section>
        <h1 class="text-3xl font-bold">Peminjaman Aktif</h1>
        <p class="mt-1 text-slate-600">Daftar buku yang sedang Anda pinjam. Kembalikan sebelum tenggat agar tetap tenang.
        </p>
    </section>

    @if ($loans->isEmpty())
        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            <span class="material-symbols-outlined text-4xl">menu_book</span>
            <p class="mt-2">Belum ada buku yang sedang dipinjam.</p>
            <a href="{{ route('katalog') }}"
                class="mt-4 inline-block rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white">Jelajahi
                Katalog</a>
        </div>
    @else
        <section class="space-y-4">
            @foreach ($loans as $loan)
                @php $days = (int) now()->startOfDay()->diffInDays($loan->due_date, false); @endphp
                <div class="flex flex-col gap-4 rounded-2xl bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                    <div
                        class="relative flex h-24 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-emerald-800 to-emerald-950 p-2 text-center text-[10px] font-bold text-white">
                        @if ($loan->book->cover)
                            <img src="{{ asset('storage/' . $loan->book->cover) }}" alt=""
                                class="absolute inset-0 h-full w-full object-cover">
                        @else
                            {{ $loan->book->title }}
                        @endif
                    </div>

                    <div class="flex-1">
                        <span
                            class="rounded-full bg-mint px-2.5 py-1 text-xs font-medium text-primary">{{ $loan->book->category }}</span>
                        <h3 class="mt-2 text-lg font-bold">{{ $loan->book->title }}</h3>
                        <p class="text-sm text-slate-500">{{ $loan->book->author }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Dipinjam {{ $loan->borrowed_at->translatedFormat('j M Y') }} •
                            <span class="{{ $days < 0 ? 'font-semibold text-red-600' : 'text-amber-700' }}">
                                @if ($days >= 0) Tenggat {{ $days }} hari lagi ({{ $loan->due_date->translatedFormat('j M Y') }})
                                @else Tenggat lewat ({{ $loan->due_date->translatedFormat('j M Y') }})
                                @endif
                            </span>
                        </p>
                        @if ($loan->late_days > 0)
                            <p class="mt-1 text-xs font-semibold text-red-600">
                                Terlambat {{ $loan->late_days }} hari • Denda Rp{{ number_format($loan->fine, 0, ',', '.') }}
                            </p>
                        @endif
                        <p class="mt-1 text-xs text-slate-500">Perpanjangan: {{ $loan->renew_count }} / 2 kali</p>
                    </div>

                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('perpanjang', $loan) }}">
                            @csrf
                            <button @disabled($loan->renew_count >= 2 || $loan->late_days > 0)
                                class="rounded-xl bg-sand px-4 py-2.5 text-sm font-semibold text-amber-800 disabled:cursor-not-allowed disabled:opacity-40">
                                Perpanjang
                            </button>
                        </form>
                        <form method="POST" action="{{ route('kembalikan', $loan) }}"
                            onsubmit="return confirm('Kembalikan buku ini?')">
                            @csrf
                            <button
                                class="rounded-xl bg-soft px-4 py-2.5 text-sm font-semibold text-primary hover:bg-mint">Kembalikan</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </section>
    @endif
@endsection