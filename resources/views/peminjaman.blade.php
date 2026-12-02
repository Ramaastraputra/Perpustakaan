@extends('layouts.app')

@section('title', 'Peminjaman Aktif - Pustaka Tenang')
@section('own_flash', '1')

@section('content')
@php
    $daysLeft = fn ($l) => (int) now()->startOfDay()->diffInDays($l->due_date, false);
    $used = $loans->count();
    $pct = (int) round($used / $max * 100);
@endphp

{{-- NOTIFIKASI --}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" class="flex items-start gap-3 rounded-2xl bg-mint p-4 text-primary">
        <span class="material-symbols-outlined">check_circle</span>
        <div class="flex-1 text-sm">
            <p class="font-semibold">Permintaan Berhasil Diproses (SRS_PRJ_305)</p>
            <p>{{ session('success') }}</p>
        </div>
        <button type="button" @click="show = false" class="material-symbols-outlined text-[20px]">close</button>
    </div>
@endif
@if (session('error'))
    <div x-data="{ show: true }" x-show="show" class="flex items-start gap-3 rounded-2xl bg-red-100 p-4 text-red-800">
        <span class="material-symbols-outlined">error</span>
        <div class="flex-1 text-sm">
            <p class="font-semibold">Permintaan Tidak Dapat Diproses (SRS_PRJ_305)</p>
            <p>{{ session('error') }}</p>
        </div>
        <button type="button" @click="show = false" class="material-symbols-outlined text-[20px]">close</button>
    </div>
@endif

{{-- JUDUL --}}
<section class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <span class="material-symbols-outlined text-[16px] text-primary">local_library</span>
            Modul Sirkulasi Digital (SRS_PRJ_300 - 306)
        </p>
        <h1 class="mt-1 text-3xl font-bold">Peminjaman Aktif & Sirkulasi</h1>
    </div>
    <div class="flex items-center gap-3 rounded-full bg-white px-4 py-2 text-xs shadow-sm">
        <span class="font-semibold text-primary">● Kuota Terpakai: {{ $used }} / {{ $max }} Buku</span>
        <span class="h-4 w-px bg-slate-300"></span>
        <span class="text-slate-600">Sisa Kuota: {{ max(0, $max - $used) }} Slot</span>
    </div>
</section>

{{-- KETENTUAN --}}
<section class="flex gap-3 rounded-2xl bg-soft/70 p-4 text-sm text-slate-600">
    <span class="material-symbols-outlined text-slate-500">info</span>
    <div>
        <p class="font-semibold text-slate-700">Ketentuan Sirkulasi & Validasi Peminjaman (SRS_PRJ_306)</p>
        <p>Batas pinjam standar adalah <b>14 hari</b>. Perpanjangan mandiri dapat dilakukan <b>maksimal 2 kali</b> sebelum jatuh tempo, asalkan buku tidak sedang direservasi oleh peminjam lain.</p>
    </div>
</section>

{{-- STATISTIK --}}
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Peminjaman Aktif</p>
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-mint text-primary"><span class="material-symbols-outlined text-[18px]">menu_book</span></span>
        </div>
        <p class="mt-3 text-3xl font-bold">{{ $used }} <span class="text-base font-normal text-slate-500">/ {{ $max }} Buku</span></p>
        <div class="mt-2 h-2 rounded-full bg-soft"><div class="h-2 rounded-full bg-primary" style="width: {{ $pct }}%"></div></div>
        <p class="mt-2 text-[11px] text-slate-500">Kapasitas peminjaman {{ $pct >= 100 ? 'penuh' : 'aman' }} ({{ $pct }}%)</p>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo Terdekat</p>
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-peach text-brown"><span class="material-symbols-outlined text-[18px]">schedule</span></span>
        </div>
        @if ($nearest)
            @php $nd = $daysLeft($nearest); @endphp
            <p class="mt-3 text-3xl font-bold {{ $nd < 0 ? 'text-red-600' : 'text-brown' }}">
                {{ abs($nd) }} <span class="text-base font-normal text-slate-600">{{ $nd < 0 ? 'Hari Terlambat' : 'Hari Lagi' }}</span>
            </p>
            <p class="mt-2 text-[11px] text-slate-500">● {{ $nearest->due_date->translatedFormat('j M Y') }} • {{ $nearest->book->title }}</p>
        @else
            <p class="mt-3 text-3xl font-bold text-slate-400">-</p>
            <p class="mt-2 text-[11px] text-slate-500">Tidak ada peminjaman aktif</p>
        @endif
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Riwayat Selesai</p>
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sand text-amber-800"><span class="material-symbols-outlined text-[18px]">history</span></span>
        </div>
        <p class="mt-3 text-3xl font-bold">{{ $returnedTotal }} <span class="text-base font-normal text-slate-500">Buku</span></p>
        <p class="mt-2 text-[11px] text-slate-500">Tepat waktu {{ $score }}% dalam sirkulasi</p>
    </div>

    <div class="rounded-2xl bg-primary p-5 text-white shadow-sm">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-white/80">Skor Kepatuhan</p>
            <span class="material-symbols-outlined text-[20px]">verified</span>
        </div>
        <p class="mt-3 text-4xl font-bold">{{ $score }} <span class="text-lg font-normal text-white/80">/ 100</span></p>
        <p class="mt-2 text-xs text-white/90">
            {{ $score >= 90 ? 'Pembaca Teladan. Berhak atas opsi perpanjangan darurat.' : 'Kembalikan buku tepat waktu untuk menaikkan skor.' }}
        </p>
        <p class="mt-2 flex items-center gap-1 text-[11px] font-semibold">
            <span class="material-symbols-outlined text-[16px]">star</span> +50 XP tiap pengembalian awal
        </p>
    </div>
</section>

{{-- KOLEKSI DALAM GENGGAMAN --}}
<section>
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="flex items-center gap-2 text-xl font-semibold">
            Koleksi Dalam Genggaman
            <span class="rounded-full bg-soft px-3 py-0.5 text-xs font-medium text-slate-600">{{ $used }} Aktif</span>
        </h2>
        <p class="text-xs text-slate-500">Klik opsi buku untuk mengelola tenggat waktu peminjaman Anda.</p>
    </div>

    @if ($loans->isEmpty())
        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            <span class="material-symbols-outlined text-4xl">menu_book</span>
            <p class="mt-2">Belum ada buku yang sedang dipinjam.</p>
            <a href="{{ route('katalog') }}" class="mt-4 inline-block rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white">Jelajahi Katalog</a>
        </div>
    @else
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($loans as $loan)
                @php
                    $d = $daysLeft($loan);
                    $remain = 2 - $loan->renew_count;
                    $queued = $loan->book->queue_count > 0;
                    $canRenew = $remain > 0 && $d >= 0 && ! $queued;

                    if ($d < 0) {
                        $pill = 'bg-red-100 text-red-700';
                        $pillText = 'Terlambat ' . abs($d) . ' Hari';
                    } elseif ($d <= 5) {
                        $pill = 'bg-amber-100 text-amber-800';
                        $pillText = $d === 0 ? 'Jatuh Tempo Hari Ini' : 'Sisa ' . $d . ' Hari';
                    } else {
                        $pill = 'bg-mint text-primary';
                        $pillText = 'Sisa ' . $d . ' Hari (Aman)';
                    }
                @endphp

                <article class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex gap-4">
                        <div class="relative flex h-36 w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-emerald-800 to-emerald-950 p-2 text-center text-xs font-bold text-white shadow-md">
                            @if ($loan->book->cover)
                                <img src="{{ asset('storage/' . $loan->book->cover) }}" alt="{{ $loan->book->title }}" class="absolute inset-0 h-full w-full object-cover">
                            @else
                                {{ $loan->book->title }}
                            @endif
                            <span class="absolute bottom-1 left-1 rounded bg-white/90 px-1.5 py-0.5 text-[9px] font-semibold text-slate-600">
                                ID: PT-{{ str_pad($loan->book_id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $pill }}">{{ $pillText }}</span>
                                <span class="text-[10px] text-slate-400">SRS_PRJ_{{ 301 + $loop->index }}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-bold leading-snug">{{ $loan->book->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $loan->book->author }} • {{ $loan->book->category }}</p>

                            <div class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-soft/70 p-3 text-xs">
                                <div>
                                    <p class="text-slate-500">Dipinjam</p>
                                    <p class="font-semibold">{{ $loan->borrowed_at->translatedFormat('j F Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500">Jatuh Tempo</p>
                                    <p class="font-semibold {{ $d < 0 ? 'text-red-600' : 'text-brown' }}">{{ $loan->due_date->translatedFormat('j F Y') }}</p>
                                </div>
                            </div>

                            <div class="mt-2 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                                <span>Status Perpanjangan: <b class="text-slate-700">{{ $loan->renew_count }} dari 2 kali</b></span>
                                <span>
                                    @if ($queued) Diantre {{ $loan->book->queue_count }} orang
                                    @else Tersisa {{ $remain }} Kesempatan
                                    @endif
                                </span>
                            </div>

                            @if ($loan->late_days > 0)
                                <p class="mt-1 text-[11px] font-semibold text-red-600">
                                    Denda Rp{{ number_format($loan->fine, 0, ',', '.') }} ({{ $loan->late_days }} hari)
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <form method="POST" action="{{ route('perpanjang', $loan) }}">
                            @csrf
                            <button @disabled(! $canRenew)
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-primary py-2.5 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">
                                <span class="material-symbols-outlined text-[18px]">update</span> Perpanjang (+14 Hari)
                            </button>
                        </form>
                        <form method="POST" action="{{ route('kembalikan', $loan) }}" onsubmit="return confirm('Kembalikan buku ini?')">
                            @csrf
                            <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-soft py-2.5 text-sm font-semibold text-primary hover:bg-mint">
                                <span class="material-symbols-outlined text-[18px]">inventory_2</span> Kembalikan Buku
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- RIWAYAT --}}
<section class="rounded-2xl bg-white p-6 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Riwayat Sirkulasi Terakhir</h2>
            <p class="text-xs text-slate-500">Daftar buku yang baru saja diselesaikan dan dikembalikan ke perpustakaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('peminjaman') }}">
                <select name="riwayat" onchange="this.form.submit()" class="rounded-xl bg-soft px-3 py-2 text-xs outline-none">
                    <option value="30" @selected($range === '30')>Semua Riwayat (30 Hari)</option>
                    <option value="90" @selected($range === '90')>Riwayat 90 Hari</option>
                    <option value="semua" @selected($range === 'semua')>Seluruh Riwayat</option>
                </select>
            </form>
            <a href="{{ route('peminjaman.export') }}" title="Unduh riwayat (CSV)"
               class="material-symbols-outlined rounded-xl bg-soft p-2 text-[20px] text-primary">download</a>
        </div>
    </div>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-soft/60 text-[11px] uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="rounded-l-xl p-3">Judul Buku & Penulis</th>
                    <th>Tgl Peminjaman</th>
                    <th>Tgl Pengembalian</th>
                    <th>Total Perpanjangan</th>
                    <th class="rounded-r-xl">Status Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($history as $h)
                    @php $late = $h->returned_at->gt($h->due_date); @endphp
                    <tr class="border-t border-soft">
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <div class="relative h-12 w-9 shrink-0 overflow-hidden rounded bg-gradient-to-br from-emerald-800 to-emerald-950">
                                    @if ($h->book->cover)
                                        <img src="{{ asset('storage/' . $h->book->cover) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $h->book->title }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $h->book->author }} • {{ $h->book->category }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-xs">{{ $h->borrowed_at->translatedFormat('j M Y') }}</td>
                        <td class="text-xs font-semibold">{{ $h->returned_at->translatedFormat('j M Y') }}</td>
                        <td class="text-xs">{{ $h->renew_count }} Kali ({{ $h->renew_count ? 'Diperpanjang' : 'Tepat Waktu' }})</td>
                        <td>
                            <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $late ? 'bg-amber-100 text-amber-800' : 'bg-soft text-primary' }}">
                                {{ $late ? 'Dikembalikan Terlambat' : 'Telah Dikembalikan' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada riwayat pengembalian pada rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- LOKER --}}
<section class="flex flex-col gap-3 rounded-2xl bg-soft/70 p-5 sm:flex-row sm:items-center">
    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint text-primary">
        <span class="material-symbols-outlined">local_library</span>
    </div>
    <div class="flex-1">
        <p class="font-semibold">Loker Pengembalian 24 Jam Pustaka Tenang</p>
        <p class="text-sm text-slate-600">Kembalikan fisik buku kapan saja tanpa perlu antre di meja sirkulasi melalui Smart Drop Box Lantai 1.</p>
    </div>
    <a href="#" class="flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold shadow-sm">
        <span class="material-symbols-outlined text-[18px]">map</span> Lokasi Drop-Box Terdekat
    </a>
</section>
@endsection