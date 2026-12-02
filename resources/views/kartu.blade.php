@extends('layouts.app')

@section('title', 'Kartu Anggota - Pustaka Tenang')

@section('content')
    @php
        $ini = mb_strtoupper(collect(explode(' ', trim($user->name)))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode(''));
        $ok = in_array($status, ['valid', 'denda']);
        $label = ['valid' => 'Aktif', 'denda' => 'Aktif • Denda', 'dibekukan' => 'Dibekukan', 'kedaluwarsa' => 'Kedaluwarsa'];
        $pill = ['valid' => 'bg-mint text-primary', 'denda' => 'bg-amber-100 text-amber-800', 'dibekukan' => 'bg-red-100 text-red-700', 'kedaluwarsa' => 'bg-amber-100 text-amber-800'];
    @endphp

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #kartu,
            #kartu * {
                visibility: visible;
            }

            #kartu {
                position: fixed;
                top: 20mm;
                left: 50%;
                transform: translateX(-50%);
                width: 140mm;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div x-data="kartu()" @keydown.escape.window="profileOpen = false" class="space-y-6">

        @if ($errors->any())
            <div class="rounded-2xl bg-red-100 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $e)
                <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        {{-- JUDUL --}}
        <section class="flex flex-wrap items-start justify-between gap-4">
            <div class="max-w-2xl">
                <p class="flex items-center gap-1 text-xs text-slate-500">
                    <span class="material-symbols-outlined text-[16px]">badge</span> Modul Anggota Pustaka Tenang
                    <span class="mx-1">›</span> <b class="text-slate-700">Kartu Anggota Digital</b>
                </p>
                <span
                    class="mt-3 inline-flex items-center gap-2 rounded-full bg-mint px-4 py-1.5 text-xs font-semibold text-primary">
                    ● Identitas Resmi Pemustaka {{ $status === 'dibekukan' ? 'Dibekukan' : 'Aktif' }} • Berlaku s.d.
                    {{ $expires->translatedFormat('j F Y') }}
                </span>
                <h1 class="mt-3 text-3xl font-bold">Kartu Anggota Digital Perpustakaan</h1>
                <p class="mt-1 text-slate-600">Identitas digital resmi untuk layanan peminjaman sirkulasi mandiri, akses
                    ruang baca multimedia, loker cerdas, dan reservasi bilik baca di Pustaka Tenang.</p>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-white px-5 py-3 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-mint text-primary"><span
                        class="material-symbols-outlined">verified</span></span>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Tingkat Keanggotaan</p>
                    <p class="font-bold">Anggota Reguler • Lv {{ $user->level }}</p>
                </div>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.25fr_1fr]">

            {{-- ============ KIRI ============ --}}
            <div class="space-y-5">

                {{-- KARTU --}}
                <div id="kartu"
                    class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-700 via-emerald-800 to-emerald-950 p-6 text-white shadow-xl">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-lg font-bold">
                                PT</div>
                            <div>
                                <p class="text-xl font-bold leading-tight">PUSTAKA TENANG</p>
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200">Kartu
                                    Keanggotaan Resmi</p>
                            </div>
                        </div>
                        <div class="flex gap-2 text-[10px] font-semibold">
                            <span class="rounded-full bg-white/15 px-3 py-1">● NFC AKTIF</span>
                            <span class="rounded-full bg-white/15 px-3 py-1 uppercase">Sanctuary Pass</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-5">
                        <div
                            class="flex h-28 w-24 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl font-bold">
                            {{ $ini }}</div>

                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200">Nama Lengkap</p>
                            <p class="text-2xl font-bold leading-tight">{{ $user->name }}</p>
                            <p class="mt-1 text-xs text-emerald-200">
                                Anggota Reguler • Sirkulasi & Bilik Baca
                                <span class="ml-1 rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-bold text-white">●
                                    {{ $label[$status] }}</span>
                            </p>

                            <div class="mt-3 flex items-center justify-between gap-3 rounded-xl bg-black/20 px-4 py-3">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200">Nomor
                                        Induk Anggota</p>
                                    <p class="text-lg font-bold tracking-wider">{{ $cardId }}</p>
                                </div>
                                <button type="button" @click="copy()" data-html2canvas-ignore
                                    class="rounded-lg bg-white/15 px-3 py-1.5 text-xs font-semibold hover:bg-white/25"
                                    x-text="copied ? 'Tersalin ✓' : 'Salin'">Salin</button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl bg-white p-5 text-slate-800">
                        <div class="flex flex-wrap items-center gap-5">
                            <div class="shrink-0 text-center">
                                <div class="rounded-xl bg-soft p-2"><canvas id="qr" width="144" height="144"
                                        class="h-36 w-36"></canvas></div>
                                <p class="mt-1 text-[10px] text-slate-500">Token aktif ({{ $tokenAge }})</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Barcode
                                    Sirkulasi Perpustakaan</p>
                                <canvas id="barcode" class="mt-2 max-w-full"></canvas>
                                <p class="mt-1 text-[11px] font-semibold tracking-wider text-slate-600">{{ $cardId }}</p>
                                <div class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-200 pt-3 text-xs">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase text-slate-400">Terdaftar Sejak</p>
                                        <p class="font-bold">{{ $joined->translatedFormat('j M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase text-slate-400">Masa Berlaku</p>
                                        <p class="font-bold">{{ $expires->translatedFormat('j M Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- AKSI --}}
                <div class="grid gap-3 rounded-2xl bg-white p-4 shadow-sm sm:grid-cols-2">
                    <button type="button" @click="download()" :disabled="busy"
                        class="flex items-center justify-center gap-2 rounded-xl bg-primary py-3 text-sm font-semibold text-white hover:bg-emerald-900 disabled:opacity-60">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        <span x-text="busy ? 'Menyiapkan...' : 'Unduh Kartu (Gambar)'">Unduh Kartu (Gambar)</span>
                    </button>
                    <button type="button" onclick="window.print()"
                        class="flex items-center justify-center gap-2 rounded-xl bg-soft py-3 text-sm font-semibold text-primary hover:bg-mint">
                        <span class="material-symbols-outlined text-[18px]">print</span> Cetak Kartu / Simpan PDF
                    </button>
                    <button type="button" disabled title="Belum tersedia pada versi ini"
                        class="flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-white py-3 text-sm font-semibold text-slate-400 ring-1 ring-slate-200">
                        <span class="material-symbols-outlined text-[18px]">wallet</span> Simpan ke Wallet (Segera)
                    </button>
                    <button type="button" @click="profileOpen = true"
                        class="flex items-center justify-center gap-2 rounded-xl bg-white py-3 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-soft">
                        <span class="material-symbols-outlined text-[18px]">manage_accounts</span> Perbarui Profil & Data
                    </button>
                </div>

                <div class="flex gap-3 rounded-2xl bg-mint/40 p-4 text-sm text-slate-700">
                    <span class="material-symbols-outlined text-primary">lightbulb</span>
                    <p><b>Tips Pindai Cepat:</b> Saat menggunakan anjungan sirkulasi mandiri atau loker cerdas, tingkatkan
                        kecerahan layar ponsel minimal 70% dan posisikan kode QR berjarak 10–15 cm dari sensor kamera.</p>
                </div>
            </div>

            {{-- ============ KANAN ============ --}}
            <div class="space-y-5">

                {{-- STATUS --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 font-semibold">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-mint text-primary"><span
                                    class="material-symbols-outlined text-[20px]">task_alt</span></span>
                            Status Keaktifan & Validasi
                        </h3>
                        <span
                            class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $pill[$status] }}">{{ $label[$status] }}</span>
                    </div>

                    <div class="mt-4 rounded-xl bg-soft/60 p-4">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold">Kuota Sirkulasi Fisik</span>
                            <span class="text-slate-600">{{ $used }} dari {{ $max }} Buku Digunakan</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-white">
                            <div class="h-2 rounded-full bg-primary" style="width: {{ round($used / $max * 100) }}%"></div>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-500">
                            {{ $left > 0 ? 'Tersedia kuota untuk ' . $left . ' buku lagi sebelum batas peminjaman tercapai.' : 'Kuota peminjaman penuh. Kembalikan buku untuk meminjam lagi.' }}
                        </p>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-soft/60 p-4">
                            <p class="flex items-center gap-1 text-[11px] text-slate-500"><span
                                    class="material-symbols-outlined text-[16px]">chair</span> Bilik Membaca</p>
                            <p class="mt-1 text-lg font-bold">{{ $weekHours }} Jam / Pekan</p>
                            <p class="text-[11px] text-slate-500">Sesi membaca pekan ini</p>
                        </div>
                        <div class="rounded-xl bg-soft/60 p-4">
                            <p class="flex items-center gap-1 text-[11px] text-slate-500"><span
                                    class="material-symbols-outlined text-[16px]">payments</span> Status Denda</p>
                            <p class="mt-1 text-lg font-bold {{ $fine > 0 ? 'text-red-600' : 'text-primary' }}">Rp
                                {{ number_format($fine, 0, ',', '.') }} ({{ $fine > 0 ? 'Ada' : 'Bebas' }})</p>
                            <p class="text-[11px] text-slate-500">
                                {{ $fine > 0 ? 'Kembalikan buku terlambat' : 'Catatan tertib & bersih' }}</p>
                        </div>
                    </div>
                </div>

                {{-- PETUNJUK --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 font-semibold">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-mint text-primary"><span
                                    class="material-symbols-outlined text-[20px]">self_improvement</span></span>
                            Petunjuk Sirkulasi
                        </h3>
                        <span class="text-[11px] text-slate-500">3 Langkah Mudah</span>
                    </div>
                    <ol class="mt-4 space-y-4 text-sm">
                        @foreach ([
                                ['Tunjukkan QR ke Pustakawan / Kios', 'Arahkan layar kartu ini pada sensor anjungan mandiri atau petugas di meja sirkulasi utama perpustakaan.'],
                                ['Pindai Koleksi Buku', 'Letakkan buku pada dudukan RFID pembaca sirkulasi untuk validasi otomatis judul dan tag keamanan buku.'],
                                ['Konfirmasi Struk Digital', 'Bukti peminjaman dan batas pengembalian (14 hari) akan otomatis tersinkronisasi ke tab peminjaman aktif Anda.'],
                            ] as $i => [$t, $d])
                            <li class="flex gap-3">
                                <span
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $i + 1 }}</span>
                                <div>
                                    <p class="font-semibold">{{ $t }}</p>
                                    <p class="text-xs text-slate-500">{{ $d }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- FASILITAS --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 font-semibold">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-soft text-primary"><span
                                    class="material-symbols-outlined text-[20px]">key</span></span>
                            Otorisasi Fasilitas
                        </h3>
                        <span class="text-[11px] text-slate-500">Hak Akses</span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        @foreach ([
                                ['lock', 'Loker Elektrik', 'Akses 6 Jam/Kunjungan'],
                                ['chair', 'Bilik Baca Mandiri', 'Area Hening Tenang'],
                                ['wifi', 'Wi-Fi Riset 1 Gbps', 'Otentikasi SSO'],
                                ['library_books', 'Koleksi Digital', 'Jurnal JSTOR & IEEE'],
                            ] as [$ic, $t, $d])
                            <div class="rounded-xl p-3 {{ $ok ? 'bg-soft/60' : 'bg-slate-100 text-slate-400' }}">
                                <span
                                    class="material-symbols-outlined text-[18px] {{ $ok ? 'text-primary' : '' }}">{{ $ok ? $ic : 'lock' }}</span>
                                <p class="mt-1 text-sm font-semibold {{ $ok ? '' : 'line-through' }}">{{ $t }}</p>
                                <p class="text-[11px] {{ $ok ? 'text-slate-500' : '' }}">{{ $d }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- KEAMANAN --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 font-semibold">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-mint text-primary"><span
                                    class="material-symbols-outlined text-[20px]">shield</span></span>
                            Keamanan & Verifikasi
                        </h3>
                        <span class="text-[11px] text-slate-500">Token unik per kartu</span>
                    </div>
                    <p class="mt-3 text-xs text-slate-600">Token QR Code bersifat unik untuk kartu Anda. Jika kartu
                        dibagikan atau dicurigai disalahgunakan, perbarui token supaya QR lama langsung tidak berlaku.</p>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <form method="POST" action="{{ route('kartu.token') }}"
                            onsubmit="return confirm('Perbarui token QR? QR lama tidak akan berlaku lagi.')">
                            @csrf
                            <button
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-soft py-3 text-sm font-semibold text-primary hover:bg-mint">
                                <span class="material-symbols-outlined text-[18px]">refresh</span> Perbarui Token QR
                            </button>
                        </form>

                        @if ($status === 'dibekukan')
                            <p
                                class="flex items-center justify-center rounded-xl bg-red-50 px-3 py-3 text-center text-xs font-semibold text-red-700">
                                Kartu dibekukan. Hubungi pustakawan untuk mengaktifkan kembali.
                            </p>
                        @else
                            <form method="POST" action="{{ route('kartu.bekukan') }}"
                                onsubmit="return confirm('Bekukan kartu? Peminjaman dinonaktifkan sampai pustakawan mengaktifkannya kembali.')">
                                @csrf
                                <button
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-50 py-3 text-sm font-semibold text-red-600 hover:bg-red-100">
                                    <span class="material-symbols-outlined text-[18px]">block</span> Bekukan Kartu
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL PROFIL --}}
        <div x-show="profileOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 p-4 backdrop-blur-sm">
            <form method="POST" action="{{ route('kartu.profil') }}" @click.outside="profileOpen = false"
                class="w-full max-w-md space-y-3 rounded-3xl bg-white p-6 shadow-2xl">
                @csrf
                <h3 class="text-xl font-bold">Perbarui Profil & Data</h3>
                <div>
                    <label class="text-sm font-medium">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="text-sm font-medium">Password Baru <span class="font-normal text-slate-400">(kosongkan
                            jika tidak diubah)</span></label>
                    <input type="password" name="password_baru"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="text-sm font-medium">Password Saat Ini <span class="font-normal text-slate-400">(wajib
                            jika mengganti password)</span></label>
                    <input type="password" name="current_password"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-2.5 outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex gap-2 pt-2">
                    <button class="flex-1 rounded-xl bg-primary py-2.5 text-sm font-semibold text-white">Simpan</button>
                    <button type="button" @click="profileOpen = false"
                        class="flex-1 rounded-xl bg-soft py-2.5 text-sm font-semibold text-primary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        function kartu() {
            return {
                profileOpen: {{ $errors->any() ? 'true' : 'false' }},
                copied: false,
                busy: false,

                init() {
                    this.$nextTick(() => {
                        if (window.QRCode) {
                            QRCode.toCanvas(document.getElementById('qr'), @js($qrValue), { width: 144, margin: 0 });
                        }
                        if (window.JsBarcode) {
                            JsBarcode(document.getElementById('barcode'), @js($cardId), {
                                format: 'CODE128', displayValue: false, height: 56, width: 2, margin: 0,
                            });
                        }
                    });
                },

                copy() {
                    if (!navigator.clipboard) return;
                    navigator.clipboard.writeText(@js($cardId)).then(() => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 1500);
                    }).catch(() => { });
                },

                async download() {
                    if (!window.html2canvas) {
                        alert('Pustaka unduhan gagal dimuat. Periksa koneksi internet.');
                        return;
                    }
                    this.busy = true;
                    try {
                        const canvas = await html2canvas(document.getElementById('kartu'), { scale: 2, backgroundColor: null });
                        const a = document.createElement('a');
                        a.download = 'kartu-anggota-' + @js($cardId) + '.png';
                        a.href = canvas.toDataURL('image/png');
                        a.click();
                    } catch (e) {
                        alert('Kartu gagal diunduh. Coba gunakan tombol Cetak lalu pilih Simpan sebagai PDF.');
                    }
                    this.busy = false;
                }
            };
        }
    </script>
@endsection