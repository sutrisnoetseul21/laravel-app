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
        // Membuat tabel 'exam_question'
        Schema::create('exam_question', function (Blueprint $table) {
            // Kolom ID Ujian (foreign key ke tabel 'exams')
            // onDelete('cascade') berarti jika ujian dihapus, relasi ini juga dihapus
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');

            // Kolom ID Soal (foreign key ke tabel 'questions')
            // onDelete('cascade') berarti jika soal dihapus, relasi ini juga dihapus
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');

            // Menjadikan kombinasi 'exam_id' dan 'question_id' sebagai primary key
            // Ini mencegah duplikasi soal yang sama dalam satu ujian
            $table->primary(['exam_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Perintah untuk menghapus tabel jika migrasi di-rollback
        Schema::dropIfExists('exam_question');
    }
};