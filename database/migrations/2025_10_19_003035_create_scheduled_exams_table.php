<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_exams', function (Blueprint $table) {
            $table->id();
            
            // Menghubungkan ke template Ujian (Soal & Durasi)
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade'); //

            $table->string('title'); // Judul Sesi, misal: "Try Out SKD Serentak - Batch 1"
            
            // Ini "Kode Unik" yang Anda minta untuk arsip
            $table->string('unique_code')->unique(); // Misal: "SKD-B1-2025"
            
            // Ini "Token" yang Anda minta untuk user
            $table->string('token', 10)->unique(); // Misal: "A5B7C1"

            $table->dateTime('start_time'); // Waktu tes bisa mulai diakses
            $table->dateTime('end_time');   // Waktu tes ditutup
            
            $table->enum('status', ['pending', 'ongoing', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_exams');
    }
};