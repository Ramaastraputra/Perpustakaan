@extends('layouts.app')

@section('title', 'Verifikasi Anggota - Pustaka Tenang')

@section('content')
    @php
        $ini = fn($n) => mb_strtoupper(collect(explode(' ', trim($n)))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode(''));

        $badge = [
            'valid' => ['Sah & Aktif', 'bg-mint text-primary'],
            'denda' => ['Denda Pending', 'bg-peach text-brown'],
            'dibekukan' => ['Dibekukan', 'bg-red-100 text-red-700'],
            'kedaluwarsa' => ['Kedaluwarsa', 'bg-amber-100 text-amber-800'],
        ];
        $cardLabel = ['valid' => 'Aktif', 'denda' => 'Aktif • Denda', 'dibekukan' => 'Dibekukan', 'kedaluwarsa' => 'Kedaluwarsa'];
        $banner = [
            'valid' => ['VALID & SAH (KARTU TERVERIFIKASI)', 'Kartu anggota digital terbukti valid, aktif dalam basis data perpustakaan, dan memiliki hak otorisasi sirkulasi peminjaman buku.', 'bg-mint', 'text-primary', 'verified'],
            'denda' => ['DENDA PENDING (PEMINJAMAN DITANGGUHKAN)', 'Kartu sah, tetapi anggota memiliki denda keterlambatan. Peminjaman baru ditangguhkan sampai buku terlambat dikembalikan.', 'bg-amber-100', 'text-amber-800', 'warning'],
            'dibekukan' => ['KARTU DIBEKUKAN', 'Status kartu dibekukan oleh pustakawan. Peminjaman dan akses fasilitas dinonaktifkan hingga kartu diaktifkan kembali.', 'bg-red-100', 'text-red-700', 'block'],
            'kedaluwarsa' => ['KARTU KEDALUWARSA', 'Masa berlaku kartu telah berakhir. Anggota perlu memperpanjang keanggotaan.', 'bg-amber-100', 'text-amber-800', 'event_busy'],
        ];
        $st = $info['status'] ?? null;
        $cardId = $member ? ($member->member_id ?? $member->username) : null;
    @endphp

    <style>
        #reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover;
        }

        #reader {
            border: 0 !important;
        }
    </style>

    <div x-data="verifier()" @keydown.escape.window="archive = false" class="space-y-6">

        {{-- JUDUL --}}
        <section class="flex flex-wrap items-start justify-between gap-4">
            <div class="max-w-2xl">
                <p
                    class="flex flex-wrap items-center gap-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <span class="material-symbols-outlined text-[16px] text-primary">badge</span>
                    SRS_PRJ_700 • Fasilitas Kartu Anggota Digital & Verifikasi
                    <span class="text-slate-400">SRS_PRJ_703 / SRS_PRJ_704</span>
                </p>
                <h1 class="mt-1 text-3xl font-bold">Verifikasi & Validasi Kartu Anggota Perpustakaan</h1>
                <p class="mt-1 text-slate-600">Pemindaian QR code kartu digital dan validasi keabsahan status keaktifan
                    anggota untuk sirkulasi peminjaman (SRS_PRJ_700).</p>
            </div>
            <div class="flex flex-col gap-2 text-xs">
                <span class="rounded-full bg-white px-3 py-1.5 shadow-sm">Sensor: <b class="text-primary">Siaga</b></span>
                <span class="rounded-full bg-white px-3 py-1.5 shadow-sm">Webcam: <b
                        :class="camState === 'Siap' ? 'text-primary' : 'text-red-600'" x-text="camState"></b></span>
                <span class="rounded-full bg-white px-3 py-1.5 shadow-sm">Shift: <b>{{ $shift }}</b>
                    ({{ $staffName }})</span>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[400px_1fr]">

            {{-- ============ KOLOM KIRI ============ --}}
            <div class="space-y-6">

                {{-- PEMINDAI --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-mint text-primary">
                                <span class="material-symbols-outlined">qr_code_scanner</span>
                            </span>
                            <div>
                                <h2 class="font-semibold leading-tight">Pemindai QR Code Kartu</h2>
                                <p class="text-[11px] text-slate-500">SRS_PRJ_703: Verifikasi Peminjaman</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-soft px-3 py-1 text-[11px] font-semibold text-primary">⚡
                            Auto-Scan</span>
                    </div>

                    <div class="relative mt-4 h-60 overflow-hidden rounded-2xl bg-slate-800">
                        <div id="reader" class="absolute inset-0"></div>

                        <div x-show="!camOn" class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <span
                                class="flex h-28 w-28 items-center justify-center rounded-2xl border-2 border-dashed border-white/40 text-white/60">
                                <span class="material-symbols-outlined text-[40px]">center_focus_weak</span>
                            </span>
                        </div>

                        <span class="absolute left-3 top-3 text-[10px] font-bold"
                            :class="camOn ? 'text-red-400' : 'text-slate-400'">
                            ● <span x-text="camOn ? 'REC LIVE' : 'KAMERA NONAKTIF'"></span>
                        </span>

                        <div
                            class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 bg-gradient-to-t from-slate-900/80 to-transparent px-3 pb-2 pt-8 text-[11px] text-white">
                            <span>Arahkan QR Code Kartu Anggota ke Kotak</span>
                            <button type="button" @click="toggleCam()" class="flex shrink-0 items-center gap-2">
                                Kamera
                                <span class="relative inline-block h-5 w-9 rounded-full transition"
                                    :class="camOn ? 'bg-primary' : 'bg-slate-500'">
                                    <span class="absolute top-0.5 h-4 w-4 rounded-full bg-white transition-all"
                                        :class="camOn ? 'left-[18px]' : 'left-0.5'"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <p x-show="camError" x-cloak class="mt-2 text-xs text-red-600" x-text="camError"></p>

                    <div
                        class="my-4 flex items-center gap-3 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <span class="h-px flex-1 bg-soft"></span> Atau Manual / Barcode Scanner <span
                            class="h-px flex-1 bg-soft"></span>
                    </div>

                    <form x-ref="form" method="GET" action="{{ route('admin.verifikasi') }}">
                        <label class="text-xs font-semibold text-slate-600">Nomor ID Anggota / Barcode Kartu</label>
                        <div class="mt-1 flex items-center gap-2 rounded-xl bg-soft/70 px-3 py-2.5">
                            <span class="material-symbols-outlined text-[20px] text-slate-500">badge</span>
                            <input x-ref="manual" type="text" name="id" x-model="id" autocomplete="off"
                                placeholder="contoh: AGT-0001" class="w-full bg-transparent text-sm outline-none">
                            <button type="button" x-show="id" @click="reset()"
                                class="material-symbols-outlined text-[18px] text-slate-400">close</button>
                            <span class="material-symbols-outlined text-[20px] text-slate-400">barcode_scanner</span>
                        </div>
                        <p class="mt-2 flex items-start gap-1 text-[11px] text-slate-500">
                            <span class="material-symbols-outlined text-[14px]">info</span>
                            Siap menerima sinyal pemindai USB otomatis tanpa klik kursor.
                        </p>

                        <div class="mt-4 flex gap-3">
                            <button
                                class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-primary py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                                <span class="material-symbols-outlined text-[18px]">how_to_reg</span> Verifikasi Anggota
                            </button>
                            <a href="{{ route('admin.verifikasi') }}"
                                class="flex items-center gap-2 rounded-xl bg-soft px-5 py-3 text-sm font-semibold text-primary">
                                <span class="material-symbols-outlined text-[18px]">restart_alt</span> Reset
                            </a>
                        </div>
                    </form>
                </div>

                {{-- RIWAYAT CEPAT --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="flex items-center gap-2 font-semibold">
                            <span class="material-symbols-outlined text-slate-500">history</span> Riwayat Pemindaian Cepat
                        </h2>
                        <span class="text-[11px] text-slate-500">Shift Saat Ini</span>
                    </div>

                    <div class="mt-3 space-y-2">
                        @forelse ($recentScans as $r)
                            @continue(!$r->member)
                            @php
                                $rid = $r->member->member_id ?? $r->member->username;
                                $b = $badge[$r->result] ?? $badge['valid'];
                            @endphp
                            <a href="{{ route('admin.verifikasi', ['id' => $rid]) }}"
                                class="flex items-center gap-3 rounded-xl p-3 hover:bg-soft/70 {{ $loop->first ? 'bg-mint/40' : '' }}">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-soft text-sm font-bold text-primary">{{ $ini($r->member->name) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $r->member->name }}</p>
                                    <p class="text-[11px] text-slate-500">#{{ $rid }} • {{ $r->created_at->format('H:i') }} WIB
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $b[1] }}">{{ $b[0] }}</span>
                            </a>
                        @empty
                            <p class="rounded-xl bg-soft/60 p-4 text-center text-xs text-slate-500">Belum ada pemindaian pada
                                shift ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- ============ KOLOM KANAN ============ --}}
            <div>
                @if (!$q)
                    <div class="rounded-2xl bg-white p-12 text-center text-slate-500 shadow-sm">
                        <span class="material-symbols-outlined text-5xl text-slate-300">qr_code_2</span>
                        <p class="mt-3 font-semibold text-slate-700">Belum ada kartu yang diverifikasi</p>
                        <p class="mt-1 text-sm">Pindai QR code kartu anggota atau ketik nomor ID anggota, lalu tekan
                            <b>Verifikasi Anggota</b>.
                        </p>
                    </div>

                @elseif ($notFound)
                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <h2 class="flex items-center gap-2 text-lg font-semibold">
                            <span class="material-symbols-outlined text-slate-500">fact_check</span> Hasil Validasi Keabsahan
                            Kartu
                        </h2>
                        <div class="mt-4 flex gap-3 rounded-2xl bg-red-100 p-4 text-red-700">
                            <span class="material-symbols-outlined">gpp_bad</span>
                            <div>
                                @if ($expired)
                                    <p class="font-bold">QR KARTU TIDAK BERLAKU</p>
                                    <p class="mt-1 text-sm">Token QR untuk <b>{{ $q }}</b> sudah diperbarui atau tidak valid. Minta
                                        anggota menampilkan QR terbaru dari halaman Kartu Anggota.</p>
                                @else
                                    <p class="font-bold">KARTU TIDAK DIKENALI</p>
                                    <p class="mt-1 text-sm">Nomor "<b>{{ $q }}</b>" tidak terdaftar sebagai anggota perpustakaan.
                                        Periksa kembali nomor ID atau minta anggota membuat registrasi.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                @else
                    <div class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="flex items-center gap-2 text-lg font-semibold">
                                    <span class="material-symbols-outlined text-slate-500">fact_check</span> Hasil Validasi
                                    Keabsahan Kartu
                                </h2>
                                <p class="text-[11px] text-slate-500">SRS_PRJ_704: Hasil Validasi Peminjaman</p>
                            </div>
                            <div class="flex gap-2 text-[11px]">
                                <span class="rounded-full bg-soft px-3 py-1">🕒 {{ now()->format('H:i:s') }} WIB</span>
                                <span class="rounded-full bg-soft px-3 py-1 font-semibold text-primary">Terverifikasi</span>
                            </div>
                        </div>

                        {{-- Banner status --}}
                        <div class="flex gap-3 rounded-2xl p-4 {{ $banner[$st][2] }} {{ $banner[$st][3] }}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/70">
                                <span class="material-symbols-outlined">{{ $banner[$st][4] }}</span>
                            </span>
                            <div>
                                <p class="font-bold">{{ $banner[$st][0] }}</p>
                                <p class="mt-1 text-sm">{{ $banner[$st][1] }}</p>
                            </div>
                        </div>

                        {{-- Kartu digital --}}
                        <div class="rounded-2xl bg-soft/60 p-5">
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">badge</span> Kartu Anggota Digital
                                    <span class="font-normal normal-case text-slate-400">(SRS_PRJ_701)</span>
                                </span>
                                <span class="flex items-center gap-1 normal-case">
                                    Status:
                                    <span
                                        class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $badge[$st][1] }}">{{ $cardLabel[$st] }}</span>
                                </span>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-3xl font-bold text-white">
                                        {{ $ini($member->name) }}
                                    </div>
                                    <div>
                                        <p class="text-2xl font-bold leading-tight">{{ $member->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Nomor Anggota:</p>
                                        <p class="font-semibold">{{ $member->member_id ?? '-' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Berlaku s/d: <b
                                                class="text-slate-700">{{ $info['expires']->translatedFormat('j M Y') }}</b></p>
                                        <p class="text-xs text-slate-500">Tipe: <b class="text-slate-700">Reguler</b></p>
                                    </div>
                                </div>

                                <div class="rounded-2xl bg-white p-4 text-center shadow-sm">
                                    <canvas id="qrcard" data-value="{{ $cardId }}" width="96" height="96"
                                        class="mx-auto h-24 w-24"></canvas>
                                    <p class="mt-2 text-[11px] font-semibold">*{{ $cardId }}*</p>
                                    <p class="text-[9px] uppercase tracking-wider text-slate-400">QR & Barcode Unik Anggota</p>
                                </div>
                            </div>
                        </div>

                        {{-- Kuota & denda --}}
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-soft/60 p-5">
                                <p
                                    class="flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <span class="material-symbols-outlined text-[16px]">library_books</span> Kuota Sirkulasi
                                </p>
                                <p class="mt-2 text-xl font-bold">Sisa {{ $info['left'] }} Buku Lagi
                                    <span
                                        class="text-sm font-normal text-slate-500">{{ $info['used'] }}/{{ $info['max'] }}</span>
                                </p>
                                <div class="mt-2 h-2 rounded-full bg-white">
                                    <div class="h-2 rounded-full bg-primary"
                                        style="width: {{ round($info['used'] / $info['max'] * 100) }}%"></div>
                                </div>
                                <div class="mt-2 flex justify-between text-[11px] text-slate-500">
                                    <span>Maksimum {{ $info['max'] }} buku pinjaman</span>
                                    <span>Tersisa {{ $info['left'] }} kuota</span>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-soft/60 p-5">
                                <p
                                    class="flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <span class="material-symbols-outlined text-[16px]">payments</span> Tanggungan Denda
                                </p>
                                <p class="mt-2 text-xl font-bold {{ $info['fine'] > 0 ? 'text-red-600' : '' }}">
                                    Rp {{ number_format($info['fine'], 0, ',', '.') }}
                                    <span
                                        class="text-sm font-normal text-slate-500">({{ $info['fine'] > 0 ? 'Ada Denda' : 'Bebas Denda' }})</span>
                                </p>
                                <p class="mt-2 text-[11px] text-slate-500">
                                    {{ $info['late'] > 0 ? $info['late'] . ' buku terlambat dikembalikan.' : 'Tidak ada denda aktif atau keterlambatan pengembalian.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Buku dipinjam --}}
                        <div class="rounded-2xl bg-soft/60 p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="flex items-center gap-1 text-sm font-semibold">
                                    <span class="material-symbols-outlined text-[18px] text-slate-500">menu_book</span>
                                    Buku Sedang Dipinjam ({{ $info['used'] }} Judul)
                                </p>
                                @if ($info['loans']->first())
                                    <span class="text-[11px] text-slate-500">Jatuh Tempo:
                                        {{ $info['loans']->first()->due_date->translatedFormat('j M Y') }}</span>
                                @endif
                            </div>

                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @forelse ($info['loans'] as $l)
                                    @php $d = (int) now()->startOfDay()->diffInDays($l->due_date, false); @endphp
                                    <div class="flex items-center gap-3 rounded-xl bg-white p-3 shadow-sm">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-white">
                                            <span class="material-symbols-outlined text-[20px]">auto_stories</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold">{{ $l->book->title }}</p>
                                            <p class="text-[11px] {{ $d < 0 ? 'font-semibold text-red-600' : 'text-slate-500' }}">
                                                Kode: BUK-{{ str_pad($l->book_id, 4, '0', STR_PAD_LEFT) }} •
                                                {{ $d < 0 ? 'Terlambat ' . abs($d) . ' Hari' : 'Sisa ' . $d . ' Hari' }}
                                            </p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-500 sm:col-span-2">Tidak ada buku yang sedang dipinjam.</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- Hak akses --}}
                        @php $ok = in_array($st, ['valid', 'denda']); @endphp
                        <div class="rounded-2xl bg-soft/60 p-5">
                            <p class="flex items-center gap-1 text-sm font-semibold">
                                <span class="material-symbols-outlined text-[18px] text-slate-500">key</span> Otorisasi Hak
                                Akses Ruang & Fasilitas
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                @foreach ([['lock_open', 'Loker Elektrik (Akses Diizinkan)'], ['chair', 'Bilik Baca Mandiri (Lantai 2)'], ['article', 'Jurnal Ilmiah Online (IEEE & Scopus)'], ['wifi', 'Wi-Fi Riset Kecepatan Tinggi']] as [$ic, $lb])
                                    <span
                                        class="flex items-center gap-1.5 rounded-xl px-3 py-2 {{ $ok ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-400 line-through' }}">
                                        <span class="material-symbols-outlined text-[16px]">{{ $ok ? $ic : 'lock' }}</span>
                                        {{ $lb }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Aksi --}}
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <button type="button" @click="lend = !lend" @disabled(!$info['canLend'])
                                title="{{ $info['canLend'] ? '' : 'Kartu belum memenuhi syarat peminjaman' }}"
                                class="flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">
                                Lanjutkan ke Transaksi Peminjaman <span
                                    class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>

                            <button type="button" @click="archive = true"
                                class="flex items-center gap-2 rounded-xl bg-soft px-5 py-3 text-sm font-semibold text-primary">
                                <span class="material-symbols-outlined text-[18px]">history</span> Arsip Riwayat
                            </button>

                            <form method="POST" action="{{ route('admin.verifikasi.bekukan', $member) }}"
                                onsubmit="return confirm('{{ $member->card_status === 'dibekukan' ? 'Aktifkan kembali' : 'Bekukan' }} kartu {{ addslashes($member->name) }}?')">
                                @csrf
                                <button class="flex items-center gap-1 px-3 py-3 text-sm font-semibold text-red-600">
                                    <span
                                        class="material-symbols-outlined text-[18px]">{{ $member->card_status === 'dibekukan' ? 'lock_open' : 'pause_circle' }}</span>
                                    {{ $member->card_status === 'dibekukan' ? 'Aktifkan Kembali Kartu' : 'Bekukan Status Kartu' }}
                                </button>
                            </form>
                        </div>

                        {{-- Panel pinjamkan --}}
                        @if ($info['canLend'])
                            <form x-show="lend" x-cloak method="POST" action="{{ route('admin.verifikasi.pinjamkan', $member) }}"
                                class="rounded-2xl border border-mint bg-mint/30 p-5">
                                @csrf
                                <p class="font-semibold">Pinjamkan Buku kepada {{ $member->name }}</p>
                                @if ($books->isEmpty())
                                    <p class="mt-2 text-sm text-slate-600">Tidak ada buku fisik yang tersedia untuk dipinjamkan.</p>
                                @else
                                    <div class="mt-3 flex flex-wrap gap-3">
                                        <select name="book_id" required
                                            class="min-w-0 flex-1 rounded-xl bg-white px-4 py-3 text-sm outline-none">
                                            <option value="">Pilih buku...</option>
                                            @foreach ($books as $b)
                                                <option value="{{ $b->id }}">{{ $b->title }} — {{ $b->author }} (stok {{ $b->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <button
                                            class="rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white">Pinjamkan</button>
                                    </div>
                                    <p class="mt-2 text-[11px] text-slate-500">Tenggat pengembalian otomatis 14 hari dari hari ini.</p>
                                @endif
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- MODAL ARSIP --}}
        <div x-show="archive" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 p-4 backdrop-blur-sm">
            <div @click.outside="archive = false"
                class="max-h-[80vh] w-full max-w-2xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="flex items-center justify-between p-5">
                    <h3 class="text-lg font-bold">Arsip Riwayat Verifikasi</h3>
                    <button type="button" @click="archive = false"
                        class="material-symbols-outlined text-slate-500">close</button>
                </div>
                <div class="max-h-[60vh] overflow-y-auto px-5 pb-5">
                    <table class="w-full text-left text-sm">
                        <thead class="sticky top-0 bg-soft text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="p-3">Anggota</th>
                                <th>ID</th>
                                <th>Waktu</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($archive as $a)
                                @continue(!$a->member)
                                @php $b = $badge[$a->result] ?? $badge['valid']; @endphp
                                <tr class="border-t border-soft">
                                    <td class="p-3 font-medium">{{ $a->member->name }}</td>
                                    <td class="text-xs">{{ $a->member->member_id ?? '-' }}</td>
                                    <td class="text-xs">{{ $a->created_at->translatedFormat('j M Y, H:i') }}</td>
                                    <td><span
                                            class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $b[1] }}">{{ $b[0] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-6 text-center text-slate-500">Belum ada riwayat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        function verifier() {
            let scanner = null;

            return {
                id: @js($q),
                camOn: false,
                camState: 'Memeriksa...',
                camError: '',
                lend: false,
                archive: false,

                init() {
                    this.$nextTick(() => this.$refs.manual && this.$refs.manual.focus());

                    // Pemindai USB bekerja seperti keyboard: arahkan ketikan ke kolom input
                    window.addEventListener('keydown', (e) => {
                        const tag = (document.activeElement && document.activeElement.tagName) || '';
                        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || e.ctrlKey || e.metaKey || e.altKey) return;
                        if (e.key.length === 1 && this.$refs.manual) this.$refs.manual.focus();
                    });

                    // Status webcam
                    if (navigator.mediaDevices && navigator.mediaDevices.enumerateDevices) {
                        navigator.mediaDevices.enumerateDevices()
                            .then(d => { this.camState = d.some(x => x.kind === 'videoinput') ? 'Siap' : 'Tidak Tersedia'; })
                            .catch(() => { this.camState = 'Tidak Tersedia'; });
                    } else {
                        this.camState = 'Tidak Tersedia';
                    }

                    // QR kartu anggota
                    const card = document.getElementById('qrcard');
                    if (card && window.QRCode) {
                        QRCode.toCanvas(card, card.dataset.value, { width: 96, margin: 0 });
                    }
                },

                async toggleCam() {
                    this.camError = '';
                    if (this.camOn) { await this.stopCam(); return; }

                    if (!window.Html5Qrcode) {
                        this.camError = 'Pustaka pemindai gagal dimuat. Periksa koneksi internet.';
                        return;
                    }
                    try {
                        scanner = new Html5Qrcode('reader');
                        await scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 180, height: 180 } },
                            (text) => this.onScan(text),
                            () => { }
                        );
                        this.camOn = true;
                    } catch (e) {
                        scanner = null;
                        this.camError = 'Kamera tidak dapat dibuka. Izinkan akses kamera di browser, lalu coba lagi.';
                    }
                },

                async stopCam() {
                    try { if (scanner) { await scanner.stop(); scanner.clear(); } } catch (e) { }
                    scanner = null;
                    this.camOn = false;
                },

                async onScan(text) {
                    this.id = String(text).trim();
                    await this.stopCam();
                    this.$refs.form.submit();
                },

                reset() {
                    this.id = '';
                    this.$refs.manual.focus();
                }
            };
        }
    </script>
@endsection