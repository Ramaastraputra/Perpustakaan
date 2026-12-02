@extends('layouts.app')

@section('title', 'Sesi Membaca - Pustaka Tenang')

@section('content')
    @php
        $names = ['hujan' => 'Hujan Tenang', 'kafe' => 'Kafe Pustaka', 'hening' => 'Hening Total'];
        $running = $session && $session->status === 'berjalan';
        $left = max(0, $target - $todayMin);
    @endphp

    @if ($errors->any())
        <div class="rounded-2xl bg-red-100 p-4 text-sm text-red-800">
            @foreach ($errors->all() as $e)
            <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    {{-- JUDUL --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-mint text-primary">
                <span class="material-symbols-outlined">spa</span>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold">Ruang Baca Tenang</h1>
                    <span class="rounded-full bg-soft px-3 py-0.5 text-[11px] font-medium text-slate-600">
                        ● {{ $session ? ($running ? 'Sesi Fokus Berjalan' : 'Sesi Dijeda') : 'Belum Ada Sesi' }}
                    </span>
                </div>
                <p class="text-sm text-slate-600">Lepaskan bising dunia luar, resapi tiap jengkal pemikiran bijak hari ini.
                </p>
            </div>
        </div>
        <div class="flex gap-2 text-xs">
            <span class="rounded-full bg-white px-3 py-1.5 shadow-sm">♪ {{ $names[$ambient] ?? 'Hening Total' }}
                ({{ $volume }}%)</span>
            <span class="rounded-full bg-white px-3 py-1.5 shadow-sm">🔥 Streak {{ $streak }} Hari</span>
        </div>
    </section>

    @if (!$loan)
        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            <span class="material-symbols-outlined text-4xl">menu_book</span>
            <p class="mt-2">Pinjam buku terlebih dahulu untuk memulai sesi membaca.</p>
            <a href="{{ route('katalog') }}"
                class="mt-4 inline-block rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white">Jelajahi
                Katalog</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">

            {{-- KOLOM KIRI --}}
            <div class="space-y-6">

                {{-- BUKU --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-5 sm:flex-row">
                        <div
                            class="relative h-52 w-36 shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-emerald-800 to-emerald-950 p-3 shadow-lg">
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                    class="absolute inset-0 h-full w-full object-cover">
                            @else
                                <p class="mt-10 text-center text-sm font-bold text-white/90">{{ $book->title }}</p>
                            @endif
                            <span
                                class="absolute bottom-2 left-2 rounded bg-white/90 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-700">{{ $book->category }}</span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div
                                class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <span>Sedang Dibaca</span>
                                <span
                                    class="rounded-full bg-soft px-2.5 py-0.5 normal-case">{{ $book->type === 'ebook' ? 'E-Book' : 'Buku Fisik' }}</span>
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">{{ $book->title }}</h2>
                            <p class="text-sm text-slate-600">
                                {{ $book->author }}{{ $book->genre_label ? ' • ' . $book->genre_label : '' }}
                            </p>

                            @if (!$session && $loans->count() > 1)
                                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                                    <span class="text-slate-500">Ganti buku:</span>
                                    @foreach ($loans as $l)
                                        <a href="{{ route('sesi', ['loan' => $l->id]) }}"
                                            class="rounded-full px-3 py-1 {{ $l->id === $loan->id ? 'bg-primary text-white' : 'bg-soft text-slate-600' }}">
                                            {{ $l->book->title }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('sesi.progres', $loan) }}"
                                x-data="{ page: {{ $page }}, total: {{ $total }} }" class="mt-4 rounded-xl bg-soft/70 p-4">
                                @csrf
                                <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                                    <span class="flex items-center gap-2 font-semibold">
                                        Halaman saat ini:
                                        <input type="number" name="page" x-model.number="page" min="0" :max="total"
                                            class="w-16 rounded-lg bg-white px-2 py-1 text-center outline-none">
                                    </span>
                                    <span class="text-slate-500">dari {{ $total }} hlm</span>
                                    <span class="font-bold text-primary"
                                        x-text="(total ? (page / total * 100).toFixed(1) : 0) + '%'"></span>
                                </div>
                                <input type="range" min="0" :max="total" x-model.number="page"
                                    class="mt-3 w-full accent-emerald-700">
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-xs text-slate-500">{{ max(0, $total - $page) }} halaman tersisa
                                        (~{{ $leftHours }} jam)</p>
                                    <button
                                        class="flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white">
                                        <span class="material-symbols-outlined text-[18px]">save</span> Simpan Progres Halaman
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- TIMER --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm"
                    x-data="timer({{ $elapsed }}, {{ $running ? 'true' : 'false' }})">
                    <p class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <span class="material-symbols-outlined text-[16px]">timer</span>
                        Durasi Sesi Membaca {{ $session ? 'Berjalan' : '' }}
                    </p>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="font-mono text-5xl font-bold tracking-wider" x-text="fmt()">00:00:00</p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $session ? 'Fokus mengalir • Timer bertambah otomatis' : 'Tekan mulai untuk memulai sesi fokus' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            @if (!$session)
                                <form method="POST" action="{{ route('sesi.mulai', $loan) }}">
                                    @csrf
                                    <button
                                        class="flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white">
                                        <span class="material-symbols-outlined text-[18px]">play_arrow</span> Mulai Sesi Membaca
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('sesi.jeda') }}">
                                    @csrf
                                    <button
                                        class="flex items-center gap-2 rounded-full bg-soft px-6 py-3 text-sm font-semibold text-primary">
                                        <span
                                            class="material-symbols-outlined text-[18px]">{{ $running ? 'pause' : 'play_arrow' }}</span>
                                        {{ $running ? 'Jeda Sesi' : 'Lanjutkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('sesi.akhiri') }}"
                                    onsubmit="return confirm('Akhiri sesi membaca?')">
                                    @csrf
                                    <button
                                        class="flex items-center gap-2 rounded-full bg-brown px-6 py-3 text-sm font-semibold text-white">
                                        <span class="material-symbols-outlined text-[18px]">flag</span> Akhiri Sesi Membaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- AUDIO AMBIEN --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm"
                    x-data="ambient('{{ $ambient }}', {{ $volume }}, '{{ route('sesi.suasana') }}', '{{ csrf_token() }}', '{{ asset('audio') }}')">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="flex items-center gap-2 text-lg font-semibold">
                                <span class="material-symbols-outlined text-primary">headphones</span> Suasana Audio Ambien
                            </h3>
                            <p class="text-xs text-slate-500">Frekuensi tenang untuk mengisolasi kebisingan sekitar.</p>
                        </div>
                        <div class="flex items-center gap-2 rounded-full bg-soft px-4 py-2 text-xs">
                            <span class="material-symbols-outlined text-[18px] text-slate-500">volume_up</span>
                            <input type="range" min="0" max="100" x-model.number="vol"
                                @input="if (audio) audio.volume = vol / 100" @change="save()" class="w-28 accent-emerald-700">
                            <span class="w-8 text-right" x-text="vol + '%'"></span>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach ([
                                ['hujan', 'water_drop', 'Hujan Tenang', 'Rintik hujan lembut di jendela perpustakaan tua.'],
                                ['kafe', 'local_cafe', 'Kafe Pustaka', 'Denting cangkir kopi lembut & aroma hangat buku.'],
                                ['hening', 'volume_off', 'Hening Total', 'Zen sanctuary murni tanpa alunan suara latar.'],
                            ] as [$key, $icon, $label, $desc])
                            <button type="button" @click="pick('{{ $key }}')"
                                :class="amb === '{{ $key }}' ? 'bg-mint/60 ring-2 ring-primary/40' : 'bg-soft/70 hover:bg-soft'"
                                class="rounded-2xl p-4 text-left transition">
                                <div class="flex items-center justify-between">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-primary">
                                        <span class="material-symbols-outlined">{{ $icon }}</span>
                                    </span>
                                    <span x-show="amb === '{{ $key }}' && playing" x-cloak
                                        class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-primary">Memutar</span>
                                </div>
                                <p class="mt-3 font-semibold">{{ $label }}</p>
                                <p class="text-xs text-slate-500">{{ $desc }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN --}}
            <div class="space-y-6">
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 font-semibold"><span
                                class="material-symbols-outlined text-brown">edit_note</span> Kutipan & Insight</h3>
                        <span class="rounded-full bg-soft px-3 py-0.5 text-[10px] font-semibold text-primary">JURNAL
                            HALAMAN</span>
                    </div>

                    <form method="POST" action="{{ route('sesi.catatan', $loan) }}"
                        class="mt-4 space-y-3 rounded-xl bg-soft/70 p-4">
                        @csrf
                        <div class="flex items-center justify-between text-xs">
                            <label class="font-semibold">Nomor Halaman:</label>
                            <input type="number" name="page" value="{{ $page }}" min="0"
                                class="w-20 rounded-lg bg-white px-2 py-1 text-center outline-none">
                        </div>
                        <textarea name="content" rows="3"
                            placeholder="Tuliskan kutipan mengena atau refleksi pikiranmu di sini..."
                            class="w-full rounded-lg bg-white p-3 text-sm outline-none"></textarea>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] text-slate-500">Otomatis tersimpan ke profil</p>
                            <button
                                class="flex items-center gap-1 rounded-full bg-brown px-4 py-2 text-xs font-semibold text-white">
                                <span class="material-symbols-outlined text-[16px]">add_circle</span> Simpan Catatan
                            </button>
                        </div>
                    </form>

                    <p class="mt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tersimpan dari buku ini
                    </p>
                    <div class="mt-3 space-y-3">
                        @forelse ($notes as $n)
                            <div class="rounded-xl p-4 {{ $loop->odd ? 'bg-amber-50' : 'bg-soft/70' }}">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-500">
                                    <span>{{ $n->page !== null ? 'HLM ' . $n->page : 'CATATAN' }}</span>
                                    <span>{{ $n->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-2 text-sm italic text-slate-700">"{{ $n->content }}"</p>
                                <p class="mt-2 text-[11px] text-slate-500">{{ $book->author }} • Refleksi Pribadi</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-soft/70 p-4 text-center text-xs text-slate-500">Belum ada catatan untuk buku
                                ini.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-mint text-primary">
                        <span class="material-symbols-outlined">auto_stories</span>
                    </div>
                    <div>
                        <p class="font-semibold">Target Harian: {{ $target }} Menit</p>
                        <p class="text-xs text-slate-500">
                            @if ($left > 0)
                                Tersisa {{ $left }} menit lagi untuk mengklaim 50 XP & menjaga streak harianmu!
                            @else
                                Target hari ini tercapai. Pertahankan streak-mu!
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- POPUP SESI SELESAI --}}
    @if (session('summary'))
        @php $s = session('summary'); @endphp
        <div x-data="{ open: true }" x-show="open" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 p-4 backdrop-blur-sm"
            @keydown.escape.window="open = false">
            <div @click.outside="open = false" class="w-full max-w-sm rounded-3xl bg-white p-8 text-center shadow-2xl">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mint text-primary">
                    <span class="material-symbols-outlined text-[32px]">workspace_premium</span>
                </div>

                <h2 class="mt-5 text-2xl font-bold">Sesi Membaca Selesai!</h2>
                <p class="mt-1 text-sm text-slate-600">Luar biasa! Durasi membacamu otomatis tersimpan ke catatan profil.</p>

                <div class="mt-5 space-y-2 rounded-2xl bg-soft/70 p-4 text-left text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Waktu Fokus:</span>
                        <span class="font-semibold text-primary">{{ intdiv($s['seconds'], 60) }} Menit {{ $s['seconds'] % 60 }}
                            Detik</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Halaman Terbaca:</span>
                        <span class="font-semibold">{{ $s['page'] }} dari {{ $s['total'] }} hlm
                            ({{ number_format($s['percent'], 1, '.', '') }}%)</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="whitespace-nowrap text-slate-500">Hadiah Didapat:</span>
                        <span class="flex flex-wrap justify-end gap-1.5 font-semibold">
                            <span class="whitespace-nowrap rounded-full bg-amber-100 px-2.5 py-0.5 text-xs text-amber-800">⚡
                                +{{ $s['xp'] }} XP</span>
                            <span class="whitespace-nowrap rounded-full bg-sand px-2.5 py-0.5 text-xs text-brown">★
                                +{{ $s['stars'] }} Bintang</span>
                        </span>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}"
                    class="mt-6 block w-full rounded-full bg-primary py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                    Kembali ke Dashboard
                </a>

                <button type="button" @click="open = false"
                    class="mt-2 block w-full rounded-full py-2.5 text-sm font-medium text-slate-500 hover:bg-soft">
                    Tetap di Halaman Ini
                </button>

            </div>
        </div>
    @endif

    <script>
        function timer(start, running) {
            return {
                s: start,
                run: running,
                init() { setInterval(() => { if (this.run) this.s++; }, 1000); },
                fmt() {
                    const p = n => String(n).padStart(2, '0');
                    return p(Math.floor(this.s / 3600)) + ':' + p(Math.floor(this.s % 3600 / 60)) + ':' + p(this.s % 60);
                }
            };
        }

        function ambient(initial, volume, url, token, base) {
            return {
                amb: initial,
                vol: volume,
                playing: false,
                audio: null,
                files: { hujan: base + '/golden-brown.mp3', kafe: base + '/relax.mp3' },
                pick(a) {
                    if (this.audio) { this.audio.pause(); this.audio = null; }
                    this.playing = false;
                    this.amb = a;
                    if (this.files[a]) {
                        this.audio = new Audio(this.files[a]);
                        this.audio.loop = true;
                        this.audio.volume = this.vol / 100;
                        this.audio.onerror = () => { this.playing = false; };
                        this.audio.play().then(() => { this.playing = true; }).catch(() => { });
                    }
                    this.save();
                },
                save() {
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                        body: JSON.stringify({ ambient: this.amb, volume: this.vol })
                    });
                }
            };
        }
    </script>
@endsection