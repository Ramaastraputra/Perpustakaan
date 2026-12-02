<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Anggota
        User::create([
            'name' => 'Bima',
            'username' => 'bima_pembaca',
            'email' => 'bima@pustakatenang.test',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
            'member_id' => 'AGT-0001',
        ]);

        // Akun Pustakawan
        User::create([
            'name' => 'Siti Pustakawan',
            'username' => 'siti_staf',
            'email' => 'siti@pustakatenang.test',
            'password' => Hash::make('staf12345'),
            'role' => 'pustakawan',
            'member_id' => 'STF-0001',
        ]);

        $this->call(BookSeeder::class);
        $this->call(LoanSeeder::class);
    }
}