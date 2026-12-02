<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $bima = User::where('username', 'bima_pembaca')->first();

        // Bima sedang meminjam 2 buku (sesuai buku berstatus "Sedang Dipinjam" di katalog)
        $loans = [
            ['title' => 'Laut Bercerita', 'borrowed_days_ago' => 9, 'page' => 120],
            ['title' => 'Dunia Sophie', 'borrowed_days_ago' => 5, 'page' => 60],
        ];

        foreach ($loans as $item) {
            $book = Book::where('title', $item['title'])->first();

            Loan::create([
                'user_id' => $bima->id,
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays($item['borrowed_days_ago']),
                'due_date' => now()->subDays($item['borrowed_days_ago'])->addDays(14),
                'current_page' => $item['page'],
                'status' => 'aktif',
            ]);
        }
    }
}