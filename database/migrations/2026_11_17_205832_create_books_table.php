<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('category');                     // Fiksi, Sains, Sejarah, dst. (untuk tab filter)
            $table->string('genre_label')->nullable();      // contoh: "Koleksi Puisi Klasik"
            $table->text('description')->nullable();
            $table->decimal('rating', 2, 1)->default(0);    // contoh: 4.8
            $table->unsignedInteger('rating_count')->default(0);
            $table->enum('type', ['fisik', 'ebook'])->default('fisik');
            $table->string('location')->nullable();        // contoh: "Lantai 2, Sayap Barat"
            $table->string('file_format')->nullable();      // contoh: "EPUB", "PDF / EPUB"
            $table->unsignedInteger('pages')->nullable();
            $table->unsignedInteger('stock')->default(0);   // jumlah eksemplar fisik
            $table->string('cover')->nullable();            // nama file gambar sampul
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
