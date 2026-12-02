@extends('layouts.app')

@section('title', 'Katalog Buku - Pustaka Tenang')

@section('content')
    @php
        $covers = [
            'Sastra & Puisi' => 'from-slate-200 to-slate-400',
            'Pengembangan Diri' => 'from-amber-100 to-orange-300',
            'Fiksi' => 'from-stone-500 to-stone-800',
            'Sains' => 'from-amber-700 to-stone-900',
            'Filosofi' => 'from-orange-200 to-teal-300',
        ];
    @endphp

    {{-- KUOTA PEMINJAMAN --}}
    <section
        class="flex flex-col gap-4 rounded-3xl bg-gradient-to-r from-soft via-white to-soft p-6 md:flex-row md:items-center md:justify-between">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary text-white">
                <span class="material-symbols-outlined">auto_stories</span>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-semibold">Status Kuota Peminjaman Aktif</h2>
                    <span class="rounded-full bg-mint px-3 py-0.5 text-xs font-semibold text-primary">
                        Sisa {{ $quota['max'] - $quota['used'] }} Slot Peminjaman
                    </span>
                </div>
                <p class="mt-1 max-w-xl text-sm text-slate-600">
                    Anda telah menggunakan {{ $quota['used'] }} dari {{ $quota['max'] }} slot buku aktif. Durasi standar
                    peminjaman adalah 14 hari kalender dengan batas perpanjangan mandiri maksimum 2 kali berturut-turut.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-sm">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Kapasitas Tas Buku</p>
                <p class="text-xl font-semibold text-primary">{{ $quota['used'] }} <span
                        class="text-sm font-normal text-slate-500">/ {{ $quota['max'] }} Buku</span></p>
            </div>
            <div class="flex gap-1.5">
                @for ($i = 1; $i <= $quota['max']; $i++)
                    <span class="h-10 w-3 rounded-full {{ $i <= $quota['used'] ? 'bg-primary' : 'bg-soft' }}"></span>
                @endfor
            </div>
        </div>
    </section>

    {{-- JUDUL --}}
    <section>
        <p class="flex items-center gap-1 text-xs font-medium text-slate-500">
            <span class="material-symbols-outlined text-[16px] text-primary">local_library</span> Koleksi Terbuka
        </p>
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h1 class="text-3xl font-bold">Katalog Pustaka & Sirkulasi</h1>
                <p class="mt-1 text-slate-600">Jelajahi karya sastra, buku saku, dan naskah pengetahuan untuk memperkaya
                    harimu.</p>
            </div>
            <span class="rounded-full bg-soft px-3 py-1 text-xs text-slate-600">● {{ $books->count() }} Koleksi
                Ditampilkan</span>
        </div>
    </section>

    {{-- PENCARIAN + URUTAN --}}
    <form method="GET" action="{{ route('katalog') }}" class="grid gap-3 md:grid-cols-[1fr_auto_auto]">
        <input type="hidden" name="kategori" value="{{ $activeCat }}">

        <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-sm">
            <span class="material-symbols-outlined text-slate-500">search</span>
            <input type="text" name="q" value="{{ $search }}"
                placeholder="Cari judul buku, penulis, genre, atau kata kunci..."
                class="w-full bg-transparent outline-none">
            @if ($search)
                <a href="{{ route('katalog', ['kategori' => $activeCat, 'urut' => $sort]) }}"
                    class="material-symbols-outlined text-slate-400">close</a>
            @endif
        </div>

        <select name="urut" onchange="this.form.submit()"
            class="rounded-2xl bg-white px-4 py-3 text-sm shadow-sm outline-none">
            <option value="populer" @selected($sort === 'populer')>Paling Populer</option>
            <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
            <option value="judul" @selected($sort === 'judul')>Judul A–Z</option>
        </select>

        <button type="button"
            class="flex items-center justify-center gap-2 rounded-2xl bg-soft px-5 py-3 text-sm font-semibold text-primary">
            <span class="material-symbols-outlined text-[20px]">tune</span> Filter Rak
        </button>
    </form>

    {{-- TAB KATEGORI --}}
    <div class="flex flex-wrap gap-2">
        @foreach ($categories->prepend('Semua') as $cat)
            <a href="{{ route('katalog', ['kategori' => $cat, 'urut' => $sort, 'q' => $search]) }}"
                class="rounded-full px-5 py-2 text-sm font-medium transition
                                                          {{ $activeCat === $cat ? 'bg-primary text-white' : 'bg-soft text-slate-600 hover:bg-mint' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    {{-- DAFTAR BUKU --}}
    @if ($books->isEmpty())
        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            <span class="material-symbols-outlined text-4xl">search_off</span>
            <p class="mt-2">Tidak ada buku yang cocok dengan pencarian Anda.</p>
        </div>
    @else
        <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($books as $book)
                <article class="flex flex-col rounded-2xl bg-white p-4 shadow-sm">
                    {{-- Sampul --}}
                    <div
                        class="relative flex h-52 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br {{ $covers[$book->category] ?? 'from-slate-200 to-slate-400' }}">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <p class="px-8 text-center text-xl font-bold text-white drop-shadow">{{ $book->title }}</p>
                        @endif
                        <span
                            class="absolute left-3 top-3 rounded-full bg-mint px-2.5 py-0.5 text-[11px] font-semibold text-primary">{{ $book->category }}</span>
                        <span
                            class="absolute bottom-3 left-3 right-3 rounded-full bg-white/90 px-3 py-1 text-[11px] text-slate-600">
                            @if ($book->type === 'ebook')
                                ● Tersedia E-Book • Akses Instan
                            @elseif ($book->stock > 0)
                                ● Tersedia (Fisik) • {{ $book->stock }} Eksemplar
                            @else
                                <span class="text-amber-700">● Sedang Dipinjam</span>
                            @endif
                        </span>
                    </div>

                    {{-- Info --}}
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="font-medium text-brown">{{ $book->genre_label }}</span>
                        <span class="font-semibold text-amber-700">★ {{ number_format($book->rating, 1) }}
                            <span class="font-normal text-slate-500">({{ number_format($book->rating_count / 1000, 1) }}k)</span>
                        </span>
                    </div>
                    <h3 class="mt-1 text-lg font-bold leading-snug">{{ $book->title }}</h3>
                    <p class="text-sm text-slate-600">{{ $book->author }}</p>
                    <p class="mt-2 line-clamp-2 text-sm text-slate-500">{{ $book->description }}</p>

                    {{-- Aksi --}}
                    <div class="mt-auto flex items-center justify-between gap-3 border-t border-soft pt-4">
                        @if ($book->type === 'ebook')
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[16px]">devices</span> {{ $book->file_format }} •
                                {{ $book->pages }} Halaman
                            </span>
                            <a href="#"
                                class="flex items-center gap-1 rounded-xl bg-brown px-4 py-2.5 text-sm font-semibold text-white">
                                <span class="material-symbols-outlined text-[18px]">auto_stories</span> Mulai Baca E-Book
                            </a>
                        @elseif ($book->stock > 0)
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[16px]">location_on</span> {{ $book->location }}
                            </span>

                            <form method="POST" action="{{ route('pinjam', $book) }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center gap-1 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white">
                                    <span class="material-symbols-outlined text-[18px]">library_books</span> Pinjam Cepat
                                </button>
                            </form>
                        @else
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[16px]">schedule</span> Antrean: {{ $book->queue_count }}
                                Orang
                            </span>
                            @if (in_array($book->id, $myReservations))
                                <form method="POST" action="{{ route('reservasi.batal', $book) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-xl bg-red-100 px-4 py-2.5 text-sm font-semibold text-red-700">Batalkan
                                        Reservasi</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('reservasi', $book) }}">
                                    @csrf
                                    <button
                                        class="flex items-center gap-1 rounded-xl bg-soft px-4 py-2.5 text-sm font-semibold text-primary">
                                        <span class="material-symbols-outlined text-[18px]">notifications_active</span> Reservasi
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    {{-- INFO DENDA --}}
    <section class="flex flex-col gap-3 rounded-2xl bg-soft/70 p-5 sm:flex-row sm:items-center">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-primary">
            <span class="material-symbols-outlined">check_circle</span>
        </div>
        <div class="flex-1">
            <p class="font-semibold">Peminjaman Tanpa Denda Terlambat Berlebih</p>
            <p class="text-sm text-slate-600">Pustaka Tenang mengedepankan kesadaran bersama. Anda akan menerima pengingat
                santai melalui surel 3 hari sebelum tenggat pengembalian.</p>
        </div>
        <a href="#" class="text-sm font-semibold text-primary">Baca Panduan Lengkap →</a>
    </section>
@endsection