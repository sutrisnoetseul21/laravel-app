<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('packages', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Judul paket, e.g., "TRY OUT SKD 2026 PART 20"
        $table->string('slug')->unique();
        $table->string('thumbnail')->nullable(); // Gambar sampul paket
        $table->text('short_description')->nullable(); // Deskripsi singkat di kartu
        $table->longText('long_description')->nullable(); // Deskripsi detail di "Tentang Paket"
        $table->integer('original_price'); // Harga asli/coret
        $table->integer('sale_price'); // Harga jual/setelah diskon
        $table->integer('discount_percentage')->nullable(); // Persentase diskon
        $table->string('active_until_text')->nullable(); // Teks masa aktif
        $table->string('status')->default('draft'); // Status: 'draft' atau 'published'
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
