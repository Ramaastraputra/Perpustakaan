<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Hujan di Bulan Juni',
                'author' => 'Sapardi Djoko Damono',
                'category' => 'Sastra & Puisi',
                'genre_label' => 'Koleksi Puisi Klasik',
                'description' => 'Untaian puisi penuh ketabahan, kearifan, dan keheningan kasih sayang.',
                'rating' => 4.8,
                'rating_count' => 1200,
                'type' => 'fisik',
                'location' => 'Lantai 2, Sayap Barat',
                'stock' => 3,
            ],
            [
                'title' => 'Ikigai: Rahasia Hidup Bahagia',
                'author' => 'Héctor García & Francesc Miralles',
                'category' => 'Pengembangan Diri',
                'genre_label' => 'Filosofi Hidup Jepang',
                'description' => 'Menelusuri rahasia umur panjang dan kepuasan batin masyarakat kepulauan Jepang.',
                'rating' => 4.7,
                'rating_count' => 3400,
                'type' => 'ebook',
                'file_format' => 'EPUB',
                'pages' => 198,
                'stock' => 0,
            ],
            [
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'category' => 'Fiksi',
                'genre_label' => 'Novel Narasi Sejarah',
                'description' => 'Kisah tentang kehilangan, persahabatan, keluarga, dan cinta.',
                'rating' => 4.9,
                'rating_count' => 4100,
                'type' => 'fisik',
                'location' => 'Lantai 2, Sayap Timur',
                'stock' => 0,
            ],
            [
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'category' => 'Sains',
                'genre_label' => 'Sains Populer & Kosmologi',
                'description' => 'Perjalanan luar biasa menyusuri 15 miliar tahun evolusi kosmik dan manusia.',
                'rating' => 4.9,
                'rating_count' => 2800,
                'type' => 'fisik',
                'location' => 'Lantai 1, Ruang Sains',
                'stock' => 2,
            ],
            [
                'title' => 'Garis Waktu',
                'author' => 'Fiersa Besari',
                'category' => 'Sastra & Puisi',
                'genre_label' => 'Refleksi & Perjalanan',
                'description' => 'Sebuah perjalanan mengikhlaskan hal yang tidak ditakdirkan bersama.',
                'rating' => 4.6,
                'rating_count' => 1900,
                'type' => 'ebook',
                'file_format' => 'PDF / EPUB',
                'pages' => 212,
                'stock' => 0,
            ],
            [
                'title' => 'Dunia Sophie',
                'author' => 'Jostein Gaarder',
                'category' => 'Filosofi',
                'genre_label' => 'Novel Sejarah Filsafat',
                'description' => 'Surat misterius membawa gadis remaja mengarungi sejarah pemikiran manusia.',
                'rating' => 4.8,
                'rating_count' => 3100,
                'type' => 'fisik',
                'location' => 'Lantai 2, Sayap Barat',
                'stock' => 0,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}