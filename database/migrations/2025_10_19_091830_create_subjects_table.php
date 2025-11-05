<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            // Relasi ke Kategori Besar
            $table->foreignId('exam_category_id')
                  ->constrained('exam_categories') // Pastikan tabel 'exam_categories' dibuat duluan
                  ->onDelete('cascade');
            $table->string('name'); // Nama Pelajaran (Tes Wawasan Kebangsaan)
            $table->string('abbreviation')->nullable(); // Singkatan (TWK)
            $table->integer('passing_grade')->nullable(); // Passing Grade
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('subjects');
    }
};