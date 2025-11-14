<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('group_scheduled_exam', function (Blueprint $table) {
            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade');
            $table->foreignId('scheduled_exam_id')->constrained('scheduled_exams')->onDelete('cascade');
            $table->primary(['group_id', 'scheduled_exam_id']); // Composite primary key
        });
    }
    public function down(): void {
        Schema::dropIfExists('group_scheduled_exam');
    }
};