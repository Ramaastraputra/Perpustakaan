<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role === 'pustakawan' ? 'admin.dashboard' : 'dashboard');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role' => 'required|in:anggota,pustakawan',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'role' => $request->role,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $request->session()->forget('active_role');

            $user = Auth::user();

            // Simpan ID sesi aktif (aturan 1 sesi login)
            $user->update(['current_session_id' => $request->session()->getId()]);

            // Data untuk tampilan dashboard
            session([
                'user' => [
                    'name' => $user->name,
                    'title' => $user->role === 'pustakawan' ? 'Pustakawan' : 'Pengembara Kata',
                    'level' => 4,
                    'xp' => 1250,
                    'stars' => 340,
                ]
            ]);

            return redirect()->route(Auth::user()->role === 'pustakawan' ? 'admin.dashboard' : 'dashboard');
        }

        return back()
            ->withInput($request->only('username', 'role'))
            ->with('error', 'Username atau kata sandi tidak cocok. Silakan periksa kembali kredensial akun terdaftar Anda.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->update(['current_session_id' => null]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function switchRole(Request $request)
    {
        $data = $request->validate(['role' => 'required|in:anggota,pustakawan']);

        // Hanya akun yang diberi izin yang boleh berganti peran
        abort_if(!Auth::user()->staff_access, 403);

        session(['active_role' => $data['role']]);

        return redirect()->route($data['role'] === 'pustakawan' ? 'admin.dashboard' : 'dashboard');
    }
}