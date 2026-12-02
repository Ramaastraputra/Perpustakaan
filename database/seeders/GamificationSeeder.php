<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\ReadingSession;
use App\Models\Reward;
use App\Models\RewardLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GamificationSeeder extends Seeder
{
    public function run(): void
    {
        // Hadiah yang bisa ditukar
        foreach ([
            ['Bookmark Kulit Sintetis', 'Edisi Eksklusif Pustaka Tenang', 150, 20, 'bookmark'],
            ['Voucher Kopi Santai Kafe', 'Nikmati di Pojok Kafe Baca Lantai 1', 250, 15, 'local_cafe'],
            ['Tas Jinak Buku Kanvas (Tote)', 'Bahan ramah lingkungan, muat laptop', 500, 10, 'shopping_bag'],
        ] as [$name, $desc, $cost, $stock, $icon]) {
            Reward::firstOrCreate(['name' => $name], [
                'description' => $desc,
                'cost' => $cost,
                'stock' => $stock,
                'icon' => $icon,
            ]);
        }

        // Saldo awal Bima untuk demo
        User::where('username', 'bima_pembaca')->update(['xp' => 1250, 'stars' => 340]);

        // Anggota contoh agar papan peringkat terisi
        $book = Book::first();
        foreach ([
            ['Rania Maharani', 'rania_m', 'rania.m@pustaka.test', 'AGT-0901', 3420, 42],
            ['Siti Rahma', 'siti_rahma', 'siti.rahma@pustaka.test', 'AGT-0902', 1180, 22],
            ['Dimas Pratama', 'dimas_p', 'dimas.p@pustaka.test', 'AGT-0903', 980, 18],
            ['Farhan Malik', 'farhan_m', 'farhan.m@pustaka.test', 'AGT-0904', 820, 15],
        ] as [$name, $username, $email, $memberId, $xp, $hours]) {
            if (User::where('username', $username)->exists()) {
                continue;
            }

            $u = User::create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'anggota',
                'member_id' => $memberId,
            ]);
            $u->forceFill(['xp' => $xp, 'stars' => intdiv($xp, 5)])->save();

            $loan = Loan::create([
                'user_id' => $u->id,
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(20),
                'due_date' => now()->subDays(6),
                'returned_at' => now()->subDays(8),
                'status' => 'dikembalikan',
            ]);
            ReadingSession::create([
                'user_id' => $u->id,
                'loan_id' => $loan->id,
                'status' => 'selesai',
                'accumulated_seconds' => $hours * 3600,
                'ended_at' => now()->subDays(8),
            ]);
            RewardLog::create(['user_id' => $u->id, 'label' => 'Data contoh', 'xp' => $xp, 'stars' => 0]);
        }
    }
}