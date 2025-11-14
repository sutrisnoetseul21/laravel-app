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
        Schema::table('users', function (Blueprint $table) {
            
            // Cek dulu sebelum menambahkan no_hp
            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('password');
            }

            // Cek dulu sebelum menambahkan alamat
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_hp');
            }

            // Cek dulu sebelum menambahkan role (PENTING untuk controller Anda)
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('alamat');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fungsi ini untuk 'rollback', jika kolomnya ada, hapus
        Schema::table('users', function (Blueprint $table) {
            
            if (Schema::hasColumn('users', 'no_hp')) {
                $table->dropColumn('no_hp');
            }

            if (Schema::hasColumn('users', 'alamat')) {
                $table->dropColumn('alamat');
            }

            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            
        });
    }
};