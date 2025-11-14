<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama grup (e.g., "PPPK Batch 1", "SKD Tatap Muka A")
            $table->text('description')->nullable(); // Deskripsi grup (opsional)
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('groups');
    }
};