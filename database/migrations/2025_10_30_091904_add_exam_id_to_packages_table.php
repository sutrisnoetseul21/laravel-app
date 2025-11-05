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
        Schema::table('packages', function (Blueprint $table) {
            // Tambahkan kolom exam_id setelah package_category_id (atau sesuaikan)
            // Buat nullable() dan nullOnDelete() agar jika Exam dihapus, Paket tidak ikut terhapus (opsional)
            $table->foreignId('exam_id')
                  ->nullable()
                  ->after('package_category_id')
                  ->constrained('exams')
                  ->nullOnDelete(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropForeign(['exam_id']);
            $table->dropColumn('exam_id');
        });
    }
};