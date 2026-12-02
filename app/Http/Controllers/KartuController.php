<?php

namespace App\Http\Controllers;

use App\Models\ReadingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KartuController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->activeRole() === 'pustakawan') {
            return redirect()->route('admin.dashboard');
        }

        // Token QR dibuat saat kartu pertama kali dibuka
        if (!$user->card_token) {
            $user->forceFill(['card_token' => Str::random(16), 'card_token_at' => now()])->save();
        }

        $loans = $user->loans()->where('status', 'aktif')->get();
        $max = LoanController::MAX_LOANS;
        $used = $loans->count();
        $fine = (int) $loans->sum(fn($l) => $l->fine);
        $expires = Carbon::parse($user->card_expires_at ?? $user->created_at->copy()->addYear()->endOfYear());

        $status = match (true) {
            $user->card_status === 'dibekukan' => 'dibekukan',
            $expires->lt(today()) => 'kedaluwarsa',
            $fine > 0 => 'denda',
            default => 'valid',
        };

        $weekHours = round(
            ReadingSession::where('user_id', $user->id)
                ->where('created_at', '>=', now()->startOfWeek())->get()
                ->sum(fn($s) => $s->elapsed) / 3600,
            1
        );

        $cardId = $user->member_id ?? $user->username;

        return view('kartu', [
            'user' => $user,
            'cardId' => $cardId,
            'qrValue' => $cardId . '.' . $user->card_token,
            'tokenAge' => Carbon::parse($user->card_token_at ?? now())->diffForHumans(),
            'expires' => $expires,
            'joined' => $user->created_at,
            'status' => $status,
            'used' => $used,
            'max' => $max,
            'left' => max(0, $max - $used),
            'fine' => $fine,
            'weekHours' => $weekHours,
        ]);
    }

    public function refreshToken()
    {
        Auth::user()->forceFill(['card_token' => Str::random(16), 'card_token_at' => now()])->save();

        return back()->with('success', 'Token QR diperbarui. QR lama tidak berlaku lagi.');
    }

    public function freeze()
    {
        $user = Auth::user();
        abort_if($user->activeRole() === 'pustakawan', 403);

        if ($user->card_status === 'dibekukan') {
            return back()->with('error', 'Kartu sudah dibekukan. Hubungi pustakawan untuk mengaktifkannya kembali.');
        }

        $user->forceFill(['card_status' => 'dibekukan'])->save();

        return back()->with('success', 'Kartu dibekukan. Hubungi pustakawan untuk mengaktifkannya kembali.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password_baru' => 'nullable|min:8',
            'current_password' => 'required_with:password_baru|nullable|current_password',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'current_password.required_with' => 'Password saat ini wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini salah.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'] ?? null;
        if (!empty($data['password_baru'])) {
            $user->password = Hash::make($data['password_baru']);
        }
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}