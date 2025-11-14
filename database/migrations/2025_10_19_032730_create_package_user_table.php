<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade'); //

            // (Opsional) tambahkan info lain jika perlu, misal:
            // $table->timestamp('purchased_at')->useCurrent();
            // $table->decimal('purchase_price', 10, 2)->nullable();

            $table->timestamps();

            // Pastikan user tidak bisa beli paket yang sama 2x
            $table->unique(['user_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_user');
    }
};