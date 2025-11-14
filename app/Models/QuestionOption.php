<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    protected $fillable = ['question_id', 'content', 'score','image'];

    // (PENTING) Relasi kembali ke Soal: Satu pilihan jawaban hanya dimiliki oleh SATU soal
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}