<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'exam_category_id',
        'name',
        'abbreviation',
        'passing_grade',
    ];

    /**
     * Satu Mata Pelajaran dimiliki oleh satu Kategori Ujian.
     */
    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }

    /**
     * Satu Mata Pelajaran memiliki banyak Soal.
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}