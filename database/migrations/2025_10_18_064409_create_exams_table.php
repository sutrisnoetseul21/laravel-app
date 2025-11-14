<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_exams_table.php
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            // PASTIKAN BARIS INI ADA DAN BENAR
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade'); 
            $table->string('title');
            $table->integer('duration')->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
