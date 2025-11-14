<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('test_results', function (Blueprint $table) {
            // Tambahkan kolom baru setelah 'skor'
            $table->json('score_breakdown')->nullable()->after('score');
        });
    }
    public function down(): void {
        Schema::table('test_results', function (Blueprint $table) {
            $table->dropColumn('score_breakdown');
        });
    }
};