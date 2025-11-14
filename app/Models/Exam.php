<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    /**
     * (REVISI) Hapus 'package_id'
     */
    protected $fillable = [
        'title',
        'duration',
        'instructions',
    ];

    /**
     * (DIHAPUS) Relasi 'package()' dihapus
     */
    // public function package() { ... }

    /**
     * Relasi ke Soal (Tetap)
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class)
                    ->withPivot('order')
                    ->orderBy('exam_question.order', 'asc')
                    ->orderBy('exam_question.question_id', 'asc');
    }

    /**
     * (BARU) Ujian ini dipakai oleh BANYAK Paket
     */
    public function packages()
    {
        //return $this->hasMany(Package::class);
        return $this->belongsToMany(Package::class, 'exam_package');
    }

    /**
     * Relasi ke Tes Serentak (Tetap)
     */
    public function scheduledExams()
    {
        return $this->hasMany(ScheduledExam::class);
    }

    /**
     * Relasi ke Hasil Tes (Tetap)
     */
    public function testResults()
    {
        return $this->hasMany(TestResult::class);
    }
}