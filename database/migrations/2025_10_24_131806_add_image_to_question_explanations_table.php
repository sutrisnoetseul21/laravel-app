<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToQuestionExplanationsTable extends Migration
{
    public function up()
    {
        Schema::table('question_explanations', function (Blueprint $table) {
            // Tambahkan kolom ini
            $table->string('image')->nullable()->after('content');
        });
    }

    public function down()
    {
        Schema::table('question_explanations', function (Blueprint $table) {
            // Untuk rollback
            $table->dropColumn('image');
        });
    }
}