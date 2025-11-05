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
        Schema::table('exams', function (Blueprint $table) {
            // Hapus foreign key constraint dulu (ganti 'exams_package_id_foreign' jika namanya beda)
            // Anda bisa cek nama constraint di database Anda
            try {
                $table->dropForeign(['package_id']);
            } catch (\Exception $e) {
                 // Abaikan jika constraint tidak ada atau nama beda
                 // Anda mungkin perlu menyesuaikan ini
            }
            
            // Hapus kolomnya
            $table->dropColumn('package_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // Tambahkan kembali kolom jika di-rollback
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
        });
    }
};