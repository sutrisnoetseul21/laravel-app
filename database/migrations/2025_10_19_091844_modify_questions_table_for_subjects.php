<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log; // <-- (Opsional) Tambahkan ini untuk logging jika ada error

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // Tambahkan kolom baru untuk subject_id
            $table->foreignId('subject_id')
                  ->nullable() // Boleh null sementara saat migrasi
                  ->after('id') // Posisikan di awal (opsional)
                  ->constrained('subjects') // Pastikan tabel 'subjects' sudah ada
                  ->onDelete('set null');

            // Hapus foreign key dan kolom lama (question_category_id)
            if (Schema::hasColumn('questions', 'question_category_id')) {
                
                // (REVISI) Coba hapus foreign key dengan nama konvensi
                try {
                    // Nama konvensi Laravel: nama_tabel_nama_kolom_foreign
                    // Jadi: questions_question_category_id_foreign
                    $table->dropForeign(['question_category_id']); 
                    // Jika Anda tahu nama constraint spesifiknya, bisa juga:
                    // $table->dropForeign('nama_constraint_spesifik'); 
                } catch (\Exception $e) {
                    // Jika gagal (mungkin karena nama constraint beda),
                    // kita abaikan errornya karena dropColumn biasanya juga menghapus constraint.
                    // Log::warning("Could not drop foreign key constraint for question_category_id using convention: " . $e->getMessage());
                }

                // Hapus kolomnya
                $table->dropColumn('question_category_id');
            }
        });

         // (Opsional tapi disarankan) Update data lama jika perlu
         // Contoh: Set semua soal lama ke subject default ID 1
         // if (Schema::hasTable('questions')) { // Cek tabel ada
         //    DB::table('questions')->whereNull('subject_id')->update(['subject_id' => 1]);
         // }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // Logika rollback: hapus subject_id, tambahkan kembali question_category_id
            
            // Hapus foreign key & kolom subject_id (jika ada)
            if (Schema::hasColumn('questions', 'subject_id')) {
                 try {
                     $table->dropForeign(['subject_id']);
                 } catch (\Exception $e) {} // Abaikan jika gagal
                
                $table->dropColumn('subject_id');
            }

            // Tambahkan kembali kolom question_category_id (jika belum ada)
            if (!Schema::hasColumn('questions', 'question_category_id')) {
                $table->foreignId('question_category_id')
                      ->nullable() // Sesuaikan dengan definisi lama Anda
                      // Kita tidak bisa langsung 'constrained' karena tabelnya mungkin belum ada saat rollback
                      ->after('id'); // Posisikan kembali (opsional)
                
                // Tambahkan constraint secara manual jika tabel question_categories ada
                if (Schema::hasTable('question_categories')) {
                    $table->foreign('question_category_id')
                          ->references('id')
                          ->on('question_categories')
                          ->onDelete('cascade'); // Sesuaikan dengan onDelete lama Anda
                }
            }
        });
    }
};