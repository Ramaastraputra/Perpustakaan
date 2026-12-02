@extends('layouts.base')

@section('title', 'Registrasi Anggota - Pustaka Tenang')

@section('body')
    <div class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-lg rounded-3xl bg-white p-8 shadow-lg">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <span class="text-lg font-semibold">Pustaka Tenang</span>
            </div>

            <p class="mt-6 text-xs font-semibold uppercase tracking-wider text-primary">Keanggotaan</p>
            <h1 class="mt-1 text-3xl font-bold">Registrasi Anggota Baru</h1>
            <p class="mt-2 text-slate-600">Buat akun untuk meminjam koleksi, mencatat bacaan, dan menikmati ruang hening
                digital.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-2xl bg-red-100 p-4 text-sm text-red-800">
                    <p class="font-semibold">Registrasi belum berhasil:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="text-sm font-medium">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="text-sm font-medium">Email <span
                            class="font-normal text-slate-400">(opsional)</span></label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium">Password</label>
                        <input type="password" name="password"
                            class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Ulangi Password</label>
                        <input type="password" name="password_confirmation"
                            class="mt-1 w-full rounded-xl bg-soft/60 px-4 py-3 outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>

                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-primary py-3.5 font-semibold text-white shadow hover:bg-emerald-900">
                    Daftar Sekarang <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-primary">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection