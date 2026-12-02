@extends('layouts.base')

@section('body')
    @php
        $isStaff = auth()->user()->activeRole() === 'pustakawan';

        $menus = $isStaff ? [
            ['label' => 'Dashboard Staf', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
            ['label' => 'Kelola Buku', 'icon' => 'menu_book', 'route' => 'admin.buku.index', 'match' => 'admin.buku.*'],
            ['label' => 'Data Anggota', 'icon' => 'group', 'route' => 'admin.anggota', 'match' => 'admin.anggota'],
            ['label' => 'Peminjaman', 'icon' => 'swap_horiz', 'route' => 'admin.peminjaman', 'match' => 'admin.peminjaman'],
            ['label' => 'Peringkat Pembaca', 'icon' => 'emoji_events', 'route' => 'prestasi', 'match' => 'prestasi'],
            ['label' => 'Verifikasi Anggota', 'icon' => 'badge', 'route' => 'admin.verifikasi', 'match' => 'admin.verifikasi*'],
        ] : [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard'],
            ['label' => 'Katalog Buku', 'icon' => 'menu_book', 'route' => 'katalog'],
            ['label' => 'Peminjaman Aktif', 'icon' => 'bookmark', 'route' => 'peminjaman', 'badge' => auth()->user()->loans()->where('status', 'aktif')->count()],
            ['label' => 'Sesi Membaca', 'icon' => 'headphones', 'route' => 'sesi'],
            ['label' => 'Prestasi & Peringkat', 'icon' => 'emoji_events', 'route' => 'prestasi'],
            ['label' => 'Kartu Anggota', 'icon' => 'badge', 'route' => 'kartu'],
        ];
        $u = auth()->user()->profile();
    @endphp

    <div class="flex min-h-screen">
        {{-- SIDEBAR --}}
        <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-soft/70 p-4 lg:flex">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <div>
                    <p class="text-lg font-bold leading-tight text-primary">Pustaka Tenang</p>
                    <p class="text-[11px] text-slate-500">Perpustakaan Santai & Modern</p>
                </div>
            </div>

            <p class="mt-6 mb-2 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Navigasi Utama</p>
            <nav class="space-y-1">
                @foreach ($menus as $m)
                    @php $active = $m['route'] && request()->routeIs($m['match'] ?? $m['route']); @endphp
                    <a href="{{ $m['route'] ? route($m['route']) : '#' }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                                                                                                                                                                  {{ $active ? 'bg-primary text-white shadow' : 'text-slate-600 hover:bg-white/70' }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $m['icon'] }}</span>
                        {{ $m['label'] }}
                        @if (!empty($m['badge']))
                            <span
                                class="ml-auto rounded-full bg-soft px-2 py-0.5 text-[11px] font-semibold text-primary">{{ $m['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-3">
                <div class="rounded-2xl bg-soft p-4">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                        Suasana Membaca
                        <span class="material-symbols-outlined text-primary text-[18px]">spa</span>
                    </div>
                    <p class="mt-1 text-sm text-slate-600">Nyalakan audio santai untuk temani bacaan.</p>
                </div>
                <div class="flex items-center justify-between px-1 text-xs text-slate-500">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">help</span>
                        Bantuan</span>
                    <span>v1.4.0</span>
                </div>
            </div>
        </aside>

        {{-- KONTEN --}}
        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-10 flex items-center gap-4 bg-surface/90 px-6 py-3 backdrop-blur">
                <div class="flex w-full max-w-md items-center gap-2 rounded-full bg-soft px-4 py-2 text-sm text-slate-500">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    <input type="text" placeholder="Cari judul buku, penulis, atau topik santai..."
                        class="w-full bg-transparent outline-none placeholder:text-slate-400">
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <span
                        class="hidden items-center gap-1 rounded-full bg-sand px-3 py-1.5 text-xs font-semibold text-amber-800 sm:flex">
                        <span class="material-symbols-outlined text-[16px]">star</span> {{ $u['stars'] }} Bintang
                    </span>
                    <span
                        class="hidden items-center gap-1 rounded-full bg-mint px-3 py-1.5 text-xs font-semibold text-primary sm:flex">
                        <span class="material-symbols-outlined text-[16px]">bolt</span> {{ number_format($u['xp']) }} XP
                    </span>
                    <button class="material-symbols-outlined text-slate-500">notifications</button>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 text-left">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-primary font-bold text-white">
                                {{ strtoupper(substr($u['name'], 0, 1)) }}
                            </div>
                            <div class="hidden text-xs leading-tight sm:block">
                                <p class="font-semibold">{{ $u['name'] }}</p>
                                <p class="text-slate-500">{{ $u['title'] }} • Lvl {{ $u['level'] }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[20px] text-slate-400">expand_more</span>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak
                            class="absolute right-0 mt-2 w-60 rounded-2xl bg-white p-2 shadow-xl">

                            @if (auth()->user()->staff_access)
                                <p class="px-3 pb-1 pt-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    Ganti Peran</p>

                                @foreach (['anggota' => auth()->user()->name . ' (Pembaca)', 'pustakawan' => 'Pustakawan'] as $key => $label)
                                    @php $current = auth()->user()->activeRole() === $key; @endphp
                                    <form method="POST" action="{{ route('ganti.peran') }}">
                                        @csrf
                                        <input type="hidden" name="role" value="{{ $key }}">
                                        <button @disabled($current)
                                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm {{ $current ? 'bg-soft font-semibold text-primary' : 'hover:bg-soft' }}">
                                            {{ $label }}
                                            <span
                                                class="material-symbols-outlined text-[18px]">{{ $current ? 'check' : 'sync_alt' }}</span>
                                        </button>
                                    </form>
                                @endforeach

                                <div class="my-2 h-px bg-soft"></div>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">
                                    <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button
                            class="flex items-center gap-1.5 rounded-full border border-red-200 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                            <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="space-y-8 px-6 pb-10 pt-4">
                @sectionMissing('own_flash')
                    @if (session('success'))
                        <div class="rounded-2xl bg-mint p-4 text-sm font-medium text-primary">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-2xl bg-red-100 p-4 text-sm font-medium text-red-800">{{ session('error') }}</div>
                    @endif
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@endsection