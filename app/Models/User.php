<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'member_id',
        'current_session_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'card_expires_at' => 'date',
        ];
    }

    public function isStaff(): bool
    {
        return $this->role === 'pustakawan';
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Tingkatan pembaca (batas XP minimal tiap level)
    public const LEVELS = [
        1 => ['xp' => 0, 'name' => 'Pembaca Pemula'],
        2 => ['xp' => 250, 'name' => 'Pencari Aksara'],
        3 => ['xp' => 750, 'name' => 'Penjelajah Halaman'],
        4 => ['xp' => 1000, 'name' => 'Pengembara Kata'],
        5 => ['xp' => 2000, 'name' => 'Penjelajah Pengetahuan'],
        6 => ['xp' => 3000, 'name' => 'Filosof Penjelajah'],
    ];

    public function getLevelAttribute(): int
    {
        $level = 1;
        foreach (self::LEVELS as $n => $l) {
            if ($this->xp >= $l['xp']) {
                $level = $n;
            }
        }

        return $level;
    }

    public function getLevelNameAttribute(): string
    {
        return self::LEVELS[$this->level]['name'];
    }

    // Data ringkas untuk header dan dashboard
    public function profile(): array
    {
        return [
            'name' => $this->name,
            'title' => $this->activeRole() === 'pustakawan' ? 'Pustakawan' : $this->level_name,
            'level' => $this->level,
            'xp' => $this->xp,
            'stars' => $this->stars,
        ];
    }

    // Tambah/kurangi XP & bintang sekaligus mencatatnya di riwayat
    public function reward(int $xp, int $stars, string $label): void
    {
        if ($xp === 0 && $stars === 0) {
            return;
        }

        $this->increment('xp', $xp);
        $this->increment('stars', $stars);

        RewardLog::create([
            'user_id' => $this->id,
            'label' => $label,
            'xp' => $xp,
            'stars' => $stars,
        ]);
    }

    // Peran yang sedang dipakai (hanya bisa berbeda dari peran asli jika punya izin ganti peran)
    public function activeRole(): string
    {
        $chosen = session('active_role');

        if ($this->staff_access && in_array($chosen, ['anggota', 'pustakawan'], true)) {
            return $chosen;
        }

        return $this->role;
    }
}
