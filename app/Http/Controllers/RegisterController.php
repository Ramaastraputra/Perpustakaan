<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|min:4|max:30|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'required' => ':attribute wajib diisi.',
            'username.unique' => 'Username sudah dipakai, pilih yang lain.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ], [
            'name' => 'Nama lengkap',
            'username' => 'Username',
            'password' => 'Password',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'anggota',
        ]);

        $user->update(['member_id' => 'AGT-' . str_pad($user->id, 4, '0', STR_PAD_LEFT)]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! ID Anggota Anda: ' . $user->member_id . '. Silakan login.');
    }
}