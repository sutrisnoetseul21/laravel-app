<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_user', function (Blueprint $table) {
            // Tambahkan kolom ini
            $table->timestamp('expires_at')->nullable()->after('package_id');
        });
    }

    public function down(): void
    {
        Schema::table('package_user', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};