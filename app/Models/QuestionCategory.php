<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionCategory extends Model
{
    use HasFactory;

    // (REVISI DI SINI) Tambahkan 'slug' ke dalam array
    protected $fillable = ['name', 'slug'];

    /**
     * Mendapatkan semua soal untuk kategori ini.
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}