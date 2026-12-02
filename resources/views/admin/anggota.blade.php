@extends('layouts.app')

@section('title', 'Data Anggota - Pustaka Tenang')

@section('content')
    <section>
        <h1 class="text-3xl font-bold">Data Anggota</h1>
        <p class="mt-1 text-slate-600">{{ $members->count() }} anggota terdaftar.</p>
    </section>

    <section class="overflow-x-auto rounded-2xl bg-white p-4 shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase text-slate-500">
                <tr>
                    <th class="p-3">ID Anggota</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Pinjaman Aktif</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $m)
                    <tr class="border-t border-soft">
                        <td class="p-3">{{ $m->member_id }}</td>
                        <td class="font-medium">{{ $m->name }}</td>
                        <td>{{ $m->username }}</td>
                        <td>{{ $m->email ?? '-' }}</td>
                        <td>{{ $m->active_loans_count }} / 3</td>
                        <td>{{ $m->created_at->translatedFormat('j M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-500">Belum ada anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection