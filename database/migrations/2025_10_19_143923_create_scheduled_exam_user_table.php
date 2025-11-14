<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('scheduled_exam_user', function (Blueprint $table) {
            // Tidak perlu ID primary biasa, cukup kombinasi foreign key
            $table->foreignId('scheduled_exam_id')->constrained('scheduled_exams')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //

            // Jadikan kombinasi keduanya sebagai primary key untuk mencegah duplikasi
            $table->primary(['scheduled_exam_id', 'user_id']);

            // Opsional: Tambahkan timestamps jika perlu tahu kapan user ditambahkan
            // $table->timestamps(); 
        });
    }
    public function down(): void {
        Schema::dropIfExists('scheduled_exam_user');
    }
};