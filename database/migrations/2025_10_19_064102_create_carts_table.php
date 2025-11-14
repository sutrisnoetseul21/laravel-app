<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade'); //
            $table->timestamps();
            // User tidak bisa menambah paket yang sama 2x ke keranjang
            $table->unique(['user_id', 'package_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('carts');
    }
};