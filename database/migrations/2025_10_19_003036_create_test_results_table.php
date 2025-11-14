<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            
            // Siapa yang mengerjakan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //
            
            // Template ujian apa yang dikerjakan
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade'); //

            // **KUNCI UTAMA:** Ini tes serentak atau bukan?
            // Jika NULL, berarti tes dari paket beli (mandiri)
            // Jika terisi, berarti tes serentak
            $table->foreignId('scheduled_exam_id')->nullable()->constrained('scheduled_exams')->onDelete('set null');

            $table->dateTime('started_at'); // Kapan user klik "Mulai"
            $table->dateTime('finished_at')->nullable(); // Kapan user klik "Selesai"
            
            $table->decimal('score', 5, 2)->default(0); // Nilai akhir, misal 85.50
            
            $table->enum('status', ['ongoing', 'completed', 'timeout'])->default('ongoing');
            
            $table->json('answers')->nullable(); // Menyimpan jawaban user, misal: {"1": "A", "2": "C"}
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};