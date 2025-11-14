<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //
            $table->string('invoice_number')->unique();
            $table->bigInteger('total_amount'); // Total harga (termasuk kode unik)
            $table->integer('unique_code'); // Kode unik (misal: 123)
            $table->string('payment_method')->default('manual_transfer');
            $table->enum('status', ['pending', 'waiting_payment', 'waiting_confirmation', 'paid', 'cancelled', 'failed'])->default('pending');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('orders');
    }
};