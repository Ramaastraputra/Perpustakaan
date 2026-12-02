@extends('layouts.app')

@section('title', 'Dashboard - Pustaka Tenang')

@section('content')
    {{-- HERO --}}
    <section
        class="flex flex-col gap-4 rounded-3xl bg-gradient-to-r from-soft via-pink-50 to-soft p-8 md:flex-row md:items-center md:justify-between">
        <div>
            <span class="rounded-full bg-soft px-3 py-1 text-xs text-slate-600">● Ruang Tenang Aktif •
                {{ now()->translatedFormat('j F Y') }}</span>
            <h1 class="mt-3 text-3xl font-bold">Selamat Sore, {{ $user['name'] }}!</h1>
            <p class="mt-1 max-w-lg text-slate-600">Luangkan waktu sejenak untuk menenangkan pikiran di antara lembaran
                aksara dan aroma teh hangat.</p>
        </div>
        <div class="flex items-center gap-4 rounded-2xl bg-white/90 p-4 shadow-sm">
            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-100 text-xl font-bold text-primary">
                {{ $user['level'] }}
            </div>
            <div>
                <p class="font-semibold">{{ $user['title'] }}</p>
                <p class="text-xs text-slate-500">⚡ {{ number_format($user['xp']) }} XP / <span class="text-amber-700">★
                        {{ $user['stars'] }} Bintang</span></p>
            </div>
        </div>
    </section>

    {{-- AKSI CEPAT --}}
    <section class="grid gap-4 md:grid-cols-2">
        <a href="{{ route('sesi') }}" class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-mint text-primary"><span
                    class="material-symbols-outlined">headphones</span></div>
            <div class="flex-1">
                <p class="font-semibold">Mulai Sesi Membaca Hening</p>
                <p class="text-sm text-slate-500">Putar ambient suara alam & nyalakan timer fokus</p>
            </div>
            <span class="material-symbols-outlined text-primary">arrow_forward</span>
        </a>
        <a href="#" class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-peach text-brown"><span
                    class="material-symbols-outlined">explore</span></div>
            <div class="flex-1">
                <p class="font-semibold">Jelajahi Katalog Lengkap</p>
                <p class="text-sm text-slate-500">Temukan lebih dari 4.500 buku pilihan kurator</p>
            </div>
            <span class="material-symbols-outlined text-brown">arrow_forward</span>
        </a>
    </section>

    {{-- TARGET + BUKU AKTIF --}}
    <section class="grid gap-6 lg:grid-cols-[1fr_1.7fr]">
        <div class="space-y-6">
            {{-- Target harian --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="flex items-center gap-2 font-semibold"><span
                            class="material-symbols-outlined text-primary">timer</span> Target Harian</p>
                    <span class="rounded-full bg-peach px-3 py-1 text-xs font-semibold text-brown">🔥 7 Hari Streak!</span>
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <div class="relative h-24 w-24 shrink-0">
                        <svg viewBox="0 0 100 100" class="-rotate-90">
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#e4eaff" stroke-width="10" />
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#3d6b5b" stroke-width="10"
                                stroke-linecap="round" stroke-dasharray="251.2" stroke-dashoffset="82.9" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-lg font-bold">67%</span><span class="text-[10px] text-slate-500">20/30m</span>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold">Tersisa 10 Menit</p>
                        <p class="text-sm text-slate-500">Kamu membaca 20 menit hari ini. Selesaikan 1 bab lagi untuk
                            mempertahankan rekor membaca 7 hari berturut-turut!</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between rounded-xl bg-soft/70 px-4 py-2.5 text-xs">
                    <span class="text-slate-600">● Latihan Sadar Aksara</span>
                    <a href="#" class="font-semibold text-primary">Sesuaikan Target ›</a>
                </div>
            </div>

            {{-- Aktivitas --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="flex items-center gap-2 font-semibold"><span
                            class="material-symbols-outlined text-brown">bar_chart</span> Aktivitas Membaca</p>
                    <span class="text-xs text-slate-500">Bulan Ini</span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-soft/70 p-4">
                        <p class="text-xs text-slate-500">Durasi Membaca</p>
                        <p class="mt-1 text-2xl font-bold">18j 45m</p>
                        <p class="text-[11px] text-primary">↗ +2.5 jam vs bln lalu</p>
                    </div>
                    <div class="rounded-xl bg-soft/70 p-4">
                        <p class="text-xs text-slate-500">Buku Selesai</p>
                        <p class="mt-1 text-2xl font-bold">6 Buku</p>
                        <p class="text-[11px] text-slate-500">Tahun 2024</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sedang dibaca --}}
        <div>
            <div class="mb-3 flex items-start justify-between">
                <div>
                    <h2 class="text-xl font-semibold">Sedang Dibaca & Dipinjam</h2>
                    <p class="text-sm text-slate-500">Buku aktif di tanganmu. Ingat tenggat pengembalian untuk ketenangan
                        hati.</p>
                </div>
                <span class="rounded-full bg-soft px-3 py-1 text-xs text-slate-600">{{ count($borrowed) }} Buku Aktif</span>
            </div>

            <div class="space-y-4">
                @foreach ($borrowed as $b)
                    @php $pct = round($b['page'] / $b['total'] * 100); @endphp
                    <div class="flex gap-5 rounded-2xl bg-white p-5 shadow-sm">
                        <div
                            class="relative h-44 w-32 shrink-0 overflow-hidden rounded-lg bg-gradient-to-br {{ $b['color'] }} p-3 shadow-md">
                            @if ($b['cover'])
                                <img src="{{ asset('storage/' . $b['cover']) }}" alt="{{ $b['title'] }}"
                                    class="absolute inset-0 h-full w-full object-cover">
                            @else
                                <p class="mt-8 text-center text-sm font-bold text-white/90">{{ $b['title'] }}</p>
                            @endif
                            <span
                                class="absolute left-0 top-2 rounded-r bg-primary px-2 py-0.5 text-[10px] font-semibold text-white">Aktif</span>
                        </div>

                        <div class="flex flex-1 flex-col">
                            <div class="flex items-center justify-between text-xs">
                                <span
                                    class="rounded-full bg-mint px-2.5 py-1 font-medium text-primary">{{ $b['category'] }}</span>
                                <span class="text-amber-700">⏱ {{ $b['due'] }}</span>
                            </div>
                            <h3 class="mt-2 text-xl font-bold">{{ $b['title'] }}</h3>
                            <p class="text-sm text-slate-500">{{ $b['author'] }}</p>
                            <div class="mt-3 flex justify-between text-xs text-slate-600">
                                <span>Halaman {{ $b['page'] }} dari {{ $b['total'] }}</span>
                                <span class="font-semibold {{ $b['accent'] }}">{{ $pct }}%</span>
                            </div>
                            <div class="mt-1 h-2 rounded-full bg-soft">
                                <div class="h-2 rounded-full {{ $b['bar'] }}" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-auto grid grid-cols-2 gap-3 pt-4">
                                <a href="#"
                                    class="flex items-center justify-center gap-2 rounded-xl {{ $b['bar'] === 'bg-primary' ? 'bg-primary text-white' : 'bg-soft text-primary' }} py-2.5 text-sm font-semibold">
                                    <span class="material-symbols-outlined text-[18px]">auto_stories</span> Lanjut Baca
                                </a>
                                <a href="#"
                                    class="rounded-xl bg-soft py-2.5 text-center text-sm font-semibold text-primary">Detail
                                    Buku</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- REKOMENDASI --}}
    <section>
        <div class="mb-4 flex items-end justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-semibold"><span
                        class="material-symbols-outlined text-primary">thumb_up</span> Rekomendasi Santai & Populer</h2>
                <p class="text-sm text-slate-500">Kurasi buku terpilih untuk ketenangan batin, mindfulness, dan hidup
                    bersahaja.</p>
            </div>
            <a href="#" class="text-sm font-semibold text-primary">Lihat Semua Koleksi ›</a>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($recommendations as $r)
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div
                        class="relative flex h-52 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br {{ $r['color'] }}">
                        @if ($r['cover'])
                            <img src="{{ asset('storage/' . $r['cover']) }}" alt="{{ $r['title'] }}"
                                class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <p class="px-6 text-center text-lg font-bold text-white drop-shadow">{{ $r['title'] }}</p>
                        @endif
                        <span
                            class="absolute right-3 top-3 rounded-full bg-white px-2 py-0.5 text-xs font-semibold text-amber-700">★
                            {{ $r['rating'] }}</span>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-medium">
                        @foreach ($r['tags'] as $i => $tag)
                            <span
                                class="rounded-full px-2.5 py-1 {{ $i === 0 ? 'bg-mint text-primary' : 'bg-soft text-slate-600' }}">{{ $tag }}</span>
                        @endforeach
                    </div>
                    <h3 class="mt-2 text-lg font-bold leading-snug">{{ $r['title'] }}</h3>
                    <p class="text-sm text-slate-500">{{ $r['author'] }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $r['desc'] }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs text-primary">✓ Tersedia {{ $r['stock'] }} Eksemplar</span>
                        <button class="material-symbols-outlined rounded-xl bg-soft p-2 text-primary">bookmark_add</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- KUTIPAN --}}
    <section class="flex flex-col gap-3 rounded-2xl bg-soft/70 p-5 sm:flex-row sm:items-center">
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-mint font-bold text-primary">99</div>
        <div class="flex-1">
            <p class="italic text-slate-700">"Membaca bukan lomba kecepatan, melainkan ruang berlabuh bagi jiwa yang mencari
                hening."</p>
            <p class="text-xs text-slate-500">Pesan Pustaka Tenang Hari Ini</p>
        </div>
        <button class="rounded-full bg-white px-4 py-2 text-sm font-medium">Bagikan Renungan</button>
    </section>
@endsection