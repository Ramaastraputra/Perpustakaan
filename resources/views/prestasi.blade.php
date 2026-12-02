@extends('layouts.app')

@section('title', 'Prestasi & Peringkat - Pustaka Tenang')

@section('content')
@php
    $ini = fn ($n) => mb_strtoupper(collect(explode(' ', trim($n)))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode(''));
    $palette = ['bg-amber-100 text-amber-800', 'bg-soft text-primary', 'bg-peach text-brown', 'bg-mint text-primary'];
    $lvlClass = fn ($l) => $l >= 5 ? 'bg-amber-100 text-amber-800' : ($l == 4 ? 'bg-mint text-primary' : 'bg-soft text-slate-600');
    $dur = fn ($s) => intdiv((int) $s, 3600) . ' Jam';
    $durFull = fn ($s) => intdiv((int) $s, 3600) . ' Jam (' . number_format(intdiv((int) $s, 60), 0, ',', '.') . ' mnt)';
    $url = fn (array $o = []) => route('prestasi', array_merge(['tab' => 'peringkat', 'periode' => $period, 'peran' => $roleFilter, 'q' => $search], $o));
@endphp

<div x-data="{ tab: '{{ $tab }}', addOpen: false, editOpen: false, edit: {} }"
     @keydown.escape.window="addOpen = false; editOpen = false"
     class="space-y-6">

    @if ($errors->any())
        <div class="rounded-2xl bg-red-100 p-4 text-sm text-red-800">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    @unless ($isStaff)
    {{-- HERO --}}
    <section class="rounded-3xl bg-gradient-to-r from-soft via-white to-amber-50 p-6 md:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-5">
                <div class="relative flex h-24 w-24 shrink-0 items-center justify-center rounded-3xl bg-primary text-white">
                    <span class="material-symbols-outlined text-[44px]">auto_stories</span>
                    <span class="absolute -bottom-2 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">LVL {{ $me->level }}</span>
                </div>
                <div>
                    <span class="rounded-full bg-mint px-3 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-primary">Progres Pembaca</span>
                    <span class="ml-1 text-[11px] text-slate-500">• Reset Mingguan dalam {{ $daysToReset }} Hari</span>
                    <h1 class="mt-2 text-3xl font-bold">{{ $me->level_name }}</h1>
                    <p class="text-sm text-slate-600">
                        @if ($next)
                            Tingkat selanjutnya: <b>Level {{ $me->level + 1 }}: {{ $next['name'] }}</b>
                        @else
                            Level tertinggi telah tercapai.
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <div class="flex items-center gap-3 rounded-2xl bg-amber-100/70 px-5 py-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-800 text-white"><span class="material-symbols-outlined">star</span></span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-amber-800">Saldo Pustaka</p>
                        <p class="text-xl font-bold">{{ number_format($me->stars) }} <span class="text-xs font-normal text-amber-800">Bintang Tenang</span></p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-2xl bg-soft px-5 py-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white"><span class="material-symbols-outlined">timer</span></span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Sesi Pekan Ini</p>
                        <p class="text-xl font-bold">{{ $weekHours }} <span class="text-xs font-normal text-slate-500">Jam Santai</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <div class="flex justify-between text-xs text-slate-600">
                <span>⚡ {{ number_format($me->xp) }} / {{ number_format($next['xp'] ?? $me->xp) }} XP</span>
                <span class="font-semibold">
                    {{ $progress }}% tercapai
                    @if ($next) (Butuh {{ number_format($next['xp'] - $me->xp) }} XP lagi) @endif
                </span>
            </div>
            <div class="mt-1.5 h-2 rounded-full bg-white"><div class="h-2 rounded-full bg-primary" style="width: {{ $progress }}%"></div></div>
        </div>
    </section>

    {{-- TAB --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-soft/70 p-2">
        <div class="flex gap-1">
            <button type="button" @click="tab = 'lencana'"
                    :class="tab === 'lencana' ? 'bg-white shadow text-primary' : 'text-slate-600'"
                    class="flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-medium transition">
                <span class="material-symbols-outlined text-[18px]">emoji_events</span> Lencana, Misi & Hadiah
            </button>
            <button type="button" @click="tab = 'peringkat'"
                    :class="tab === 'peringkat' ? 'bg-white shadow text-primary' : 'text-slate-600'"
                    class="flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-medium transition">
                <span class="material-symbols-outlined text-[18px]">leaderboard</span> Peringkat & Kelola Anggota
            </button>
        </div>
        <span class="flex items-center gap-1 px-3 text-xs text-slate-500">
            <span class="material-symbols-outlined text-[16px]">info</span> Misi harian disegarkan tiap pukul 00:00 WIB
        </span>
    </div>

    {{-- ===== TAB 1 ===== --}}
    <div x-show="tab === 'lencana'" class="space-y-6">

        {{-- MISI HARIAN --}}
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-xl font-semibold">
                    <span class="material-symbols-outlined text-primary">checklist</span> Misi Harian Membaca
                </h2>
                <span class="rounded-full bg-mint px-3 py-1 text-xs font-semibold text-primary">
                    {{ collect($missions)->where('done', true)->count() }} dari {{ count($missions) }} Terselesaikan
                </span>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($missions as $m)
                    @php $pct = (int) round($m['value'] / $m['target'] * 100); @endphp
                    <div class="flex flex-col rounded-2xl bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <span>{{ $m['category'] }}</span>
                            <span class="rounded-full px-2.5 py-0.5 normal-case {{ $m['done'] ? 'bg-mint text-primary' : 'bg-peach text-brown' }}">
                                {{ $m['value'] }}/{{ $m['target'] }} {{ $m['unit'] }}
                            </span>
                        </div>
                        <h3 class="mt-2 text-lg font-bold leading-snug">{{ $m['title'] }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $m['desc'] }}</p>
                        <div class="mt-3 h-1.5 rounded-full bg-soft">
                            <div class="h-1.5 rounded-full {{ $m['done'] ? 'bg-primary' : 'bg-orange-300' }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
                            <div class="text-[11px] text-slate-500">
                                <p>Hadiah Misi</p>
                                <p class="font-semibold text-brown">+{{ $m['xp'] }} XP • +{{ $m['stars'] }} Bintang</p>
                            </div>

                            @if ($m['claimed'])
                                <span class="flex items-center gap-1 rounded-full bg-soft px-4 py-2 text-xs font-semibold text-slate-500">
                                    <span class="material-symbols-outlined text-[16px]">done_all</span> Telah Diklaim
                                </span>
                            @elseif ($m['done'])
                                <form method="POST" action="{{ route('prestasi.klaim', $m['key']) }}">
                                    @csrf
                                    <button class="rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-900">Klaim Hadiah</button>
                                </form>
                            @else
                                <a href="{{ route('sesi') }}" class="flex items-center gap-1 rounded-full bg-soft px-4 py-2 text-xs font-semibold text-primary">
                                    <span class="material-symbols-outlined text-[16px]">play_arrow</span> Lanjutkan
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-[1.35fr_1fr]">

            {{-- LENCANA --}}
            <section>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-xl font-semibold">
                        <span class="material-symbols-outlined text-primary">workspace_premium</span> Koleksi Lencana Membaca
                    </h2>
                    <span class="text-xs text-slate-500">
                        {{ collect($badges)->where('unlocked', true)->count() }} Terbuka • {{ collect($badges)->where('unlocked', false)->count() }} Terkunci
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($badges as $b)
                        <div class="rounded-2xl p-4 {{ $b['unlocked'] ? 'bg-white shadow-sm' : 'bg-soft/60' }} {{ $loop->last && count($badges) % 2 ? 'sm:col-span-2' : '' }}">
                            <div class="flex gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $b['unlocked'] ? $b['color'] : 'bg-white text-slate-400' }}">
                                    <span class="material-symbols-outlined">{{ $b['unlocked'] ? $b['icon'] : 'lock' }}</span>
                                </span>
                                <div class="min-w-0">
                                    <p class="flex items-center gap-1 font-semibold">
                                        {{ $b['title'] }}
                                        @if ($b['unlocked']) <span class="material-symbols-outlined text-[16px] text-primary">verified</span> @endif
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $b['desc'] }}</p>
                                </div>
                            </div>

                            @if ($b['unlocked'])
                                <p class="mt-3 text-[11px] font-semibold text-slate-600">
                                    Diraih {{ $b['date'] ? $b['date']->translatedFormat('j M Y') : 'hari ini' }}
                                </p>
                            @else
                                <div class="mt-3">
                                    <div class="flex justify-between text-[11px] text-slate-500">
                                        <span>Progres</span><span>{{ $b['value'] }}/{{ $b['target'] }} {{ $b['unit'] }}</span>
                                    </div>
                                    <div class="mt-1 h-1.5 rounded-full bg-white">
                                        <div class="h-1.5 rounded-full bg-slate-400" style="width: {{ (int) round($b['value'] / $b['target'] * 100) }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center gap-3 rounded-2xl bg-mint/40 p-5">
                    <span class="material-symbols-outlined text-primary">format_quote</span>
                    <div>
                        <p class="italic text-slate-700">"Buku adalah kawan duduk yang tak memuji berlebihan, dan sahabat yang tak membosankan."</p>
                        <p class="mt-1 text-xs text-slate-500">— Al-Jahiz (Refleksi Mingguan Perpustakaan)</p>
                    </div>
                </div>
            </section>

            {{-- TUKAR HADIAH --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-xl font-semibold">
                        <span class="material-symbols-outlined text-brown">redeem</span> Tukar Hadiah Bintang
                    </h2>
                    <span class="text-xs text-slate-500">Stok Terbatas</span>
                </div>

                @forelse ($rewards as $r)
                    <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-100 to-orange-200 text-brown">
                            <span class="material-symbols-outlined text-[30px]">{{ $r->icon }}</span>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold leading-tight">{{ $r->name }}</p>
                            <p class="text-xs text-slate-500">{{ $r->description }}</p>
                            <p class="mt-1 text-xs font-semibold text-amber-800">★ {{ $r->cost }} Bintang • Stok {{ $r->stock }}</p>
                        </div>

                        @if ($r->stock < 1)
                            <span class="rounded-xl bg-soft px-3 py-2 text-xs font-semibold text-slate-400">Stok Habis</span>
                        @elseif ($me->stars < $r->cost)
                            <span class="rounded-xl bg-soft px-3 py-2 text-xs font-semibold text-slate-400">Bintang Kurang</span>
                        @else
                            <form method="POST" action="{{ route('prestasi.tukar', $r) }}" onsubmit="return confirm('Tukar {{ $r->cost }} Bintang dengan {{ addslashes($r->name) }}?')">
                                @csrf
                                <button class="rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-900">Tukarkan</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="rounded-2xl bg-white p-6 text-center text-sm text-slate-500 shadow-sm">Belum ada hadiah tersedia.</p>
                @endforelse

                {{-- Riwayat bintang --}}
                <div class="rounded-2xl bg-soft/70 p-5" x-data="{ all: false }">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold">Riwayat Bintang Terkini</p>
                        @if ($logs->count() > 3)
                            <button type="button" @click="all = !all" class="text-xs font-semibold text-primary" x-text="all ? 'Ringkas' : 'Lihat Semua'">Lihat Semua</button>
                        @endif
                    </div>
                    <div class="mt-3 space-y-3">
                        @forelse ($logs as $log)
                            <div class="flex items-center justify-between gap-3 text-sm" @if ($loop->index >= 3) x-show="all" x-cloak @endif>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $log->stars > 0 ? 'bg-mint text-primary' : 'bg-peach text-brown' }}">
                                        <span class="material-symbols-outlined text-[18px]">{{ $log->stars > 0 ? 'add_circle' : 'remove_circle' }}</span>
                                    </span>
                                    <div>
                                        <p class="font-medium leading-tight">{{ $log->label }}</p>
                                        <p class="text-[11px] text-slate-500">
                                            {{ $log->created_at->isToday() ? 'Hari ini, ' . $log->created_at->format('H:i') . ' WIB'
                                                : ($log->created_at->isYesterday() ? 'Kemarin, ' . $log->created_at->format('H:i') . ' WIB'
                                                : $log->created_at->translatedFormat('j M Y')) }}
                                        </p>
                                    </div>
                                </div>
                                <span class="font-semibold {{ $log->stars > 0 ? 'text-primary' : 'text-brown' }}">
                                    {{ $log->stars > 0 ? '+' : '' }}{{ $log->stars }} ★
                                </span>
                            </div>
                        @empty
                            <p class="text-center text-xs text-slate-500">Belum ada riwayat bintang.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
    @endunless

    {{-- ===== TAB 2 ===== --}}
    <div x-show="tab === 'peringkat'" @if (! $isStaff) x-cloak @endif class="space-y-6">

        @if ($isStaff)
            <section>
                <h1 class="text-3xl font-bold">Peringkat Pembaca</h1>
                <p class="mt-1 text-slate-600">Pantau performa literasi pembaca dan kelola keanggotaan perpustakaan.</p>
            </section>
        @endif

        {{-- Info sinkronisasi --}}
        <section class="flex flex-col gap-3 rounded-2xl bg-soft/70 p-5 sm:flex-row sm:items-center">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary text-white"><span class="material-symbols-outlined">shield_person</span></span>
            <div class="flex-1">
                <p class="flex flex-wrap items-center gap-2 font-semibold">
                    Direktori Terpadu & Sinkronisasi Otomatis Anggota
                    @if ($isStaff) <span class="rounded-full bg-mint px-2.5 py-0.5 text-[10px] font-semibold text-primary">Mode Akses Pustakawan</span> @endif
                </p>
                <p class="text-sm text-slate-600">Data durasi baca dan skor XP disinkronkan dari bilik audio dan peminjaman buku.</p>
            </div>
            @if ($isStaff)
                <form method="POST" action="{{ route('admin.sinkron') }}">
                    @csrf
                    <button class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">sync</span> Sinkronisasi Data
                    </button>
                </form>
            @endif
        </section>

        {{-- Judul + periode --}}
        <section class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="flex items-center gap-2 text-2xl font-bold"><span class="material-symbols-outlined text-amber-700">emoji_events</span> Papan Peringkat Pembaca {{ $isStaff ? '& Direktori Anggota' : '' }}</h2>
                <p class="text-sm text-slate-500">Pantau performa literasi pembaca aktif perpustakaan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="flex rounded-xl bg-soft p-1 text-xs font-medium">
                    @foreach (['pekan' => 'Pekan Ini', 'bulan' => 'Bulan Ini', 'semua' => 'Sepanjang Masa'] as $k => $label)
                        <a href="{{ $url(['periode' => $k]) }}" class="rounded-lg px-3 py-1.5 {{ $period === $k ? 'bg-white shadow text-primary' : 'text-slate-600' }}">{{ $label }}</a>
                    @endforeach
                </div>
                @if ($isStaff)
                    <button type="button" @click="addOpen = true" class="flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white">
                        <span class="material-symbols-outlined text-[18px]">person_add</span> Tambah Anggota
                    </button>
                @endif
            </div>
        </section>

        {{-- Podium --}}
        @if ($podium->count())
        <section class="grid items-end gap-4 sm:grid-cols-3">
            @foreach ([1, 0, 2] as $i)
                @isset ($podium[$i])
                    @php $p = $podium[$i]; $first = $i === 0; @endphp
                    <div class="relative rounded-3xl p-5 text-center shadow-sm {{ $first ? 'bg-amber-50 sm:pb-8 sm:pt-8' : 'bg-white' }}">
                        @if ($first)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-amber-200 px-3 py-1 text-[11px] font-bold text-amber-900">★ Juara Membaca #1</span>
                        @else
                            <span class="absolute left-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-soft text-sm font-bold text-slate-600">{{ $p->rank }}</span>
                        @endif

                        <div class="mx-auto flex {{ $first ? 'h-24 w-24 text-2xl' : 'h-20 w-20 text-xl' }} items-center justify-center rounded-full font-bold {{ $palette[$p->user->id % 4] }}">
                            {{ $ini($p->user->name) }}
                        </div>
                        <p class="mt-3 text-lg font-bold">
                            {{ $p->user->name }}
                            @if ($p->user->id === $me->id) <span class="ml-1 rounded-full bg-primary px-2 py-0.5 align-middle text-[10px] font-semibold text-white">Profil Anda</span> @endif
                        </p>
                        <p class="text-xs text-slate-500">Level {{ $p->user->level }} • {{ $p->user->level_name }}</p>

                        <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-white/70 p-3 text-left text-xs">
                            <div><p class="text-slate-500">Durasi Baca</p><p class="text-sm font-bold">{{ $dur($p->seconds) }}</p></div>
                            <div class="text-right"><p class="text-slate-500">Total Poin</p><p class="text-sm font-bold text-primary">{{ number_format($p->xp, 0, ',', '.') }} XP</p></div>
                        </div>
                    </div>
                @endisset
            @endforeach
        </section>
        @endif

        {{-- Tabel --}}
        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <form method="GET" action="{{ route('prestasi') }}" class="flex flex-1 items-center gap-2 rounded-xl bg-soft px-4 py-2.5 sm:max-w-xs">
                    <input type="hidden" name="tab" value="peringkat">
                    <input type="hidden" name="periode" value="{{ $period }}">
                    <input type="hidden" name="peran" value="{{ $roleFilter }}">
                    <span class="material-symbols-outlined text-[18px] text-slate-500">search</span>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau ID anggota..." class="w-full bg-transparent text-sm outline-none">
                </form>

                <div class="flex items-center gap-3">
                    <div class="flex rounded-xl bg-soft p-1 text-xs font-medium">
                        @foreach (['semua' => 'Semua', 'anggota' => 'Anggota', 'pustakawan' => 'Pustakawan'] as $k => $label)
                            <a href="{{ $url(['peran' => $k]) }}" class="rounded-lg px-3 py-1.5 {{ $roleFilter === $k ? 'bg-primary text-white' : 'text-slate-600' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                    <span class="text-xs text-slate-500">Menampilkan {{ $rows->count() }} dari {{ $totalUsers }} Anggota</span>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-soft/60 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="rounded-l-xl p-3">Peringkat</th>
                            <th>Anggota</th>
                            <th>Level & Pangkat</th>
                            <th>Total XP / Waktu Baca</th>
                            <th class="{{ $isStaff ? '' : 'rounded-r-xl' }}">Status Keaktifan</th>
                            @if ($isStaff) <th class="rounded-r-xl text-right pr-3">Aksi Kelola</th> @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            @php $isMe = $r->user->id === $me->id; @endphp
                            <tr class="border-t border-soft {{ $isMe ? 'bg-mint/30' : '' }}">
                                <td class="p-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $r->rank === 1 ? 'bg-amber-100 text-amber-800' : ($isMe ? 'bg-primary text-white' : 'bg-soft text-slate-600') }}">#{{ $r->rank }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold {{ $palette[$r->user->id % 4] }}">{{ $ini($r->user->name) }}</span>
                                        <div>
                                            <p class="flex flex-wrap items-center gap-1 font-semibold">
                                                {{ $r->user->name }}
                                                @if ($isMe) <span class="rounded-full bg-primary px-2 py-0.5 text-[10px] font-semibold text-white">Profil Anda</span> @endif
                                                <span class="rounded bg-soft px-1.5 py-0.5 text-[10px] font-medium text-slate-500">ID: {{ $r->user->member_id ?? '-' }}</span>
                                            </p>
                                            <p class="text-[11px] text-slate-500">{{ $r->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $lvlClass($r->user->level) }}">Level {{ $r->user->level }}</span>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $r->user->role === 'pustakawan' ? 'Pustakawan' : $r->user->level_name }}</p>
                                </td>
                                <td>
                                    <p class="font-semibold">{{ number_format($r->xp, 0, ',', '.') }} XP</p>
                                    <p class="text-[11px] text-slate-500">{{ $durFull($r->seconds) }}</p>
                                </td>
                                <td>
                                    <span class="rounded-full px-3 py-1 text-[11px] font-semibold
                                        {{ $r->status === 'Sesi Berlangsung' ? 'bg-mint text-primary' : ($r->status === 'Aktif Membaca' ? 'bg-emerald-50 text-emerald-700' : 'bg-soft text-slate-500') }}">
                                        ● {{ $r->status }}
                                    </span>
                                </td>
                                @if ($isStaff)
                                    <td class="pr-3 text-right">
                                        <button type="button"
                                                @click="edit = @js(['id' => $r->user->id, 'name' => $r->user->name, 'username' => $r->user->username, 'email' => $r->user->email]); editOpen = true"
                                                class="inline-flex items-center gap-1 rounded-lg bg-soft px-3 py-1.5 text-xs font-semibold text-primary">
                                            <span class="material-symbols-outlined text-[16px]">edit</span> Ubah
                                        </button>
                                        @if ($isMe)
                                            <span class="material-symbols-outlined ml-1 align-middle text-[20px] text-slate-300">delete</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.anggota.destroy', $r->user) }}" class="ml-1 inline"
                                                  onsubmit="return confirm('Hapus {{ addslashes($r->user->name) }}? Riwayat membacanya ikut terhapus.')">
                                                @csrf @method('DELETE')
                                                <button class="material-symbols-outlined align-middle text-[20px] text-red-500">delete</button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-slate-500">Tidak ada anggota yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @if ($isStaff)
    {{-- MODAL TAMBAH --}}
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 p-4 backdrop-blur-sm">
        <form method="POST" action="{{ route('admin.anggota.store') }}" @click.outside="addOpen = false"
              class="w-full max-w-md space-y-3 rounded-3xl bg-white p-6 shadow-2xl">
            @csrf
            <h3 class="text-xl font-bold">Tambah Anggota</h3>
            <div><label class="text-sm font-medium">Nama Lengkap</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Username</label>
                <input type="text" name="username" required class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Email <span class="font-normal text-slate-400">(opsional)</span></label>
                <input type="email" name="email" class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Password (min. 8 karakter)</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div class="flex gap-2 pt-2">
                <button class="flex-1 rounded-xl bg-primary py-2.5 text-sm font-semibold text-white">Simpan</button>
                <button type="button" @click="addOpen = false" class="flex-1 rounded-xl bg-soft py-2.5 text-sm font-semibold text-primary">Batal</button>
            </div>
        </form>
    </div>

    {{-- MODAL UBAH --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 p-4 backdrop-blur-sm">
        <form method="POST" :action="'{{ url('/admin/anggota') }}/' + edit.id" @click.outside="editOpen = false"
              class="w-full max-w-md space-y-3 rounded-3xl bg-white p-6 shadow-2xl">
            @csrf @method('PUT')
            <h3 class="text-xl font-bold">Ubah Data Anggota</h3>
            <div><label class="text-sm font-medium">Nama Lengkap</label>
                <input type="text" name="name" x-model="edit.name" required class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Username</label>
                <input type="text" name="username" x-model="edit.username" required class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Email</label>
                <input type="email" name="email" x-model="edit.email" class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div><label class="text-sm font-medium">Password Baru <span class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary"></div>
            <div class="flex gap-2 pt-2">
                <button class="flex-1 rounded-xl bg-primary py-2.5 text-sm font-semibold text-white">Simpan Perubahan</button>
                <button type="button" @click="editOpen = false" class="flex-1 rounded-xl bg-soft py-2.5 text-sm font-semibold text-primary">Batal</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection