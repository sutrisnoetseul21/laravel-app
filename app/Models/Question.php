<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    /**
     * Atribut yang boleh diisi secara massal.
     * (REVISI: Ganti 'question_category_id' menjadi 'subject_id')
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject_id', // <-- REVISI DI SINI
        'content',
        'image',
    ];

    /**
     * (DIHAPUS) Mendapatkan kategori dari soal ini.
     * (Fungsi 'category()' lama dihapus)
     */
    // public function category() { ... }

    /**
     * (BARU) Mendapatkan mata pelajaran (subject) dari soal ini.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Mendapatkan semua pilihan jawaban dari soal ini.
     * (Tidak berubah)
     */
    public function options()
    {
        return $this->hasMany(QuestionOption::class); //
    }

    /**
     * Mendapatkan pembahasan dari soal ini.
     * (Tidak berubah)
     */
    public function explanation()
    {
        return $this->hasOne(QuestionExplanation::class); //
    }
    
    /**
     * Mendefinisikan relasi banyak-ke-banyak antara soal dan ujian.
     * (Tidak berubah)
     */
    public function exams()
    {
        return $this->belongsToMany(Exam::class); //
    }
}