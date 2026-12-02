@extends('layouts.base')

@section('title', 'Masuk - Pustaka Tenang')

@section('body')
    <div class="flex min-h-screen flex-col">
        <header class="flex items-center justify-between px-8 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <span class="text-lg font-semibold leading-tight">Pustaka<br>Tenang</span>
            </div>
            <a href="#" class="flex items-center gap-1 text-sm text-slate-600">
                <span class="material-symbols-outlined text-[18px]">help</span> Bantuan
            </a>
        </header>

        <main class="mx-auto grid w-full max-w-6xl flex-1 gap-6 px-6 py-6 lg:grid-cols-[1fr_1.15fr]">
            {{-- KIRI --}}
            <section class="hidden rounded-3xl bg-soft/70 p-8 lg:flex lg:flex-col">
                <span class="w-fit rounded-full bg-soft px-3 py-1 text-xs text-slate-600">● Sistem Perpustakaan Tenang &
                    Modern v1.4</span>
                <p class="mt-6 text-xs font-semibold uppercase tracking-wider text-primary">Arsip & Ruang Literasi</p>
                <h1 class="mt-2 text-4xl font-bold leading-tight">Selamat Datang di Pustaka Tenang</h1>
                <p class="mt-3 text-slate-600">Sebuah pelataran baca digital yang dirancang hening, hangat, dan tanpa
                    distraksi untuk ketenangan budi pekerti Anda.</p>

                <div
                    class="relative mt-6 h-56 overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-700 to-amber-200">
                    <p class="absolute bottom-3 left-3 right-3 text-xs italic text-white">
                        "Membaca adalah dialog sunyi antara jiwa yang ingin tahu dan kebijaksanaan masa silam."
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-white p-4">
                        <p class="text-xl font-semibold text-primary">14.280+</p>
                        <p class="text-xs text-slate-500">Koleksi Buku & Naskah</p>
                    </div>
                    <div class="rounded-xl bg-white p-4">
                        <p class="text-xl font-semibold text-primary">99.8%</p>
                        <p class="text-xs text-slate-500">Keheningan & Uptime Sesi</p>
                    </div>
                </div>

                <p class="mt-auto flex items-center gap-2 pt-8 text-xs text-slate-500">
                    <span class="material-symbols-outlined text-primary text-[18px]">verified_user</span> Protokol Keamanan
                    SRS_PRJ_800-810
                </p>
            </section>

            {{-- KANAN --}}
            <section class="rounded-3xl bg-white p-8 shadow-lg"
                x-data="{ role: '{{ old('role', 'anggota') }}', show: false }">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary">Autentikasi Pengguna</p>
                        <h2 class="mt-1 text-3xl font-bold">Masuk ke Akun Anda</h2>
                    </div>
                    <span class="rounded-full bg-soft px-3 py-1 text-[11px] text-slate-600">SRS_PRJ_800</span>
                </div>
                <p class="mt-2 text-slate-600">Pilih peran dan masukkan kredensial untuk melanjutkan sesi membaca Anda.</p>

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="role" :value="role">

                    {{-- Tab peran --}}
                    <div class="grid grid-cols-2 gap-1 rounded-2xl bg-soft p-1.5">
                        <button type="button" @click="role = 'anggota'"
                            :class="role === 'anggota' ? 'bg-white shadow text-primary' : 'text-slate-600'"
                            class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-medium transition">
                            <span class="material-symbols-outlined text-[18px]">menu_book</span> Anggota / Pembaca
                        </button>
                        <button type="button" @click="role = 'pustakawan'"
                            :class="role === 'pustakawan' ? 'bg-white shadow text-primary' : 'text-slate-600'"
                            class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-medium transition">
                            <span class="material-symbols-outlined text-[18px]">local_library</span> Pustakawan (Staf)
                        </button>
                    </div>
                    <p class="mt-2 flex items-start gap-1 text-xs text-slate-500">
                        <span class="material-symbols-outlined text-[14px]">info</span>
                        <span x-show="role === 'anggota'">Akses Anggota: Peminjaman koleksi, catatan personal, dan ruang
                            hening digital.</span>
                        <span x-show="role === 'pustakawan'" x-cloak>Akses Staf: Pengelolaan koleksi, anggota, dan transaksi
                            peminjaman.</span>
                    </p>

                    @if (session('success'))
                        <div class="mt-4 rounded-2xl bg-mint p-4 text-sm font-medium text-primary">{{ session('success') }}
                        </div>
                    @endif

                    {{-- Pesan error --}}
                    @if (session('error') || $errors->any())
                        <div x-data="{ show: true }" x-show="show"
                            class="mt-4 flex items-start gap-3 rounded-2xl bg-red-100 p-4 text-red-800">
                            <span class="material-symbols-outlined">error</span>
                            <div class="flex-1 text-sm">
                                <p class="font-semibold">Gagal Autentikasi (SRS_PRJ_806)</p>
                                <p>{{ session('error') ?? 'Username dan password wajib diisi.' }}</p>
                            </div>
                            <button type="button" @click="show = false"
                                class="material-symbols-outlined text-[20px]">close</button>
                        </div>
                    @endif

                    {{-- Username --}}
                    <div class="mt-5">
                        <div class="flex justify-between text-sm font-medium">
                            <label for="username">Username</label>
                            <span class="text-xs font-normal text-slate-400">Wajib diisi</span>
                        </div>
                        <div class="mt-1 flex items-center gap-2 rounded-xl bg-soft/60 px-4 py-3">
                            <span class="material-symbols-outlined text-slate-500 text-[20px]">person</span>
                            <input id="username" name="username" type="text" value="{{ old('username') }}"
                                placeholder="bima_pembaca" class="w-full bg-transparent outline-none">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mt-4">
                        <label for="password" class="text-sm font-medium">Password</label>
                        <div class="mt-1 flex items-center gap-2 rounded-xl bg-soft/60 px-4 py-3">
                            <span class="material-symbols-outlined text-slate-500 text-[20px]">lock</span>
                            <input id="password" name="password" :type="show ? 'text' : 'password'"
                                class="w-full bg-transparent outline-none">
                            <button type="button" @click="show = !show"
                                class="material-symbols-outlined text-slate-500 text-[20px]"
                                x-text="show ? 'visibility_off' : 'visibility'">visibility</button>
                        </div>
                    </div>

                    {{-- Info sesi tunggal --}}
                    <div class="mt-5 flex gap-3 rounded-2xl bg-soft/70 p-4 text-sm text-slate-600">
                        <span class="material-symbols-outlined text-primary">devices</span>
                        <div>
                            <p class="font-semibold text-primary">Ketentuan Keamanan Sesi Tunggal (SRS_PRJ_805)</p>
                            <p>Setiap akun hanya diperbolehkan memiliki <b>1 sesi login aktif</b>. Sesi baru akan otomatis
                                mengakhiri dan mencabut akses sesi aktif di peramban atau perangkat lain.</p>
                        </div>
                    </div>

                    <button type="submit"
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-primary py-3.5 font-semibold text-white shadow transition hover:bg-emerald-900">
                        Login <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>
                    <p class="mt-3 text-center text-xs text-slate-500">Dengan masuk, Anda mematuhi Tata Tertib Penggunaan
                        Ruang Baca Pustaka Tenang.</p>
                </form>

                <div class="mt-5 flex items-center justify-between rounded-2xl bg-surface p-4 text-sm text-slate-600">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-brown">badge</span> Belum memiliki ID Anggota
                        perpustakaan?
                    </span>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-soft px-4 py-2 text-xs font-semibold text-primary">Registrasi Anggota
                        Baru</a>
                </div>
            </section>
        </main>

        <footer class="flex items-center justify-between px-8 py-5 text-xs text-slate-500">
            <span class="flex items-center gap-2"><span
                    class="material-symbols-outlined text-primary text-[18px]">spa</span> Ruang Baca & Arsip Digital yang
                Teduh</span>
            <span class="flex gap-4"><a href="#">Privasi</a><a href="#">Ketentuan</a><span class="text-slate-400">© 2025
                    Pustaka Tenang</span></span>
        </footer>
    </div>
@endsection