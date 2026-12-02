<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanHistorySeeder extends Seeder
{
    public function run(): void
    {
        $bima = User::where('username', 'bima_pembaca')->first();

        // [judul, dipinjam berapa hari lalu, dikembalikan setelah berapa hari, jumlah perpanjangan]
        $items = [
            ['Cosmos', 25, 12, 0],
            ['Laut Bercerita', 28, 20, 1],
            ['Hujan di Bulan Juni', 29, 13, 0],
        ];

        foreach ($items as [$title, $ago, $after, $renew]) {
            $book = Book::where('title', $title)->first();
            $borrowed = now()->subDays($ago);

            Loan::create([
                'user_id' => $bima->id,
                'book_id' => $book->id,
                'borrowed_at' => $borrowed,
                'due_date' => $borrowed->copy()->addDays(14 * ($renew + 1)),
                'returned_at' => $borrowed->copy()->addDays($after),
                'status' => 'dikembalikan',
                'renew_count' => $renew,
            ]);
        }
    }
}