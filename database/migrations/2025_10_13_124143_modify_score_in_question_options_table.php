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
        Schema::table('question_options', function (Blueprint $table) {
            // Hapus kolom 'is_correct' jika kolom tersebut ada
            if (Schema::hasColumn('question_options', 'is_correct')) {
                $table->dropColumn('is_correct');
            }
            
            // Tambahkan kolom 'score' baru dengan tipe integer dan nilai default 0
            $table->integer('score')->default(0)->after('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('question_options', function (Blueprint $table) {
            // Logika untuk mengembalikan seperti semula jika migrasi di-rollback
            $table->dropColumn('score');
            $table->boolean('is_correct')->default(false);
        });
    }
};