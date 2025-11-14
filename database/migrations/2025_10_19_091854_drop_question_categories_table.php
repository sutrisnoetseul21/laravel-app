<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// Panggil model yang mungkin masih berelasi untuk update data
use App\Models\Question; 

return new class extends Migration {
    public function up(): void {
        // (Sangat Penting) Hapus data/relasi yang mungkin masih terkait sebelum drop tabel
        // Contoh: Jika ada soal yang question_category_id nya belum di-null kan oleh migrasi sebelumnya
        // Question::whereNotNull('question_category_id')->update(['question_category_id' => null]); 
        // Atau tangani relasi lain jika ada

        // Hapus tabel lama
        Schema::dropIfExists('question_categories');
    }

    public function down(): void {
        // Buat kembali tabel question_categories jika rollback
        Schema::create('question_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Sesuaikan dengan struktur lama Anda
            $table->string('slug')->nullable(); // Sesuaikan
            $table->timestamps();
        });
    }
};