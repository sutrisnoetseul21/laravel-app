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
        Schema::table('subjects', function (Blueprint $table) {
            // Hapus foreign key dan kolom exam_category_id
            $table->dropForeign(['exam_category_id']);
            $table->dropColumn('exam_category_id');
            
            // Tambah kolom description
            $table->text('description')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            // Hapus kolom description
            $table->dropColumn('description');
            
            // Kembalikan kolom exam_category_id
            $table->foreignId('exam_category_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('exam_categories')
                  ->onDelete('cascade');
        });
    }
};
