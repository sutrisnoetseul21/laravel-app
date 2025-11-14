<?php

namespace App; // atau App\Models, sesuaikan dengan file Anda
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamCategory extends Model
{
    use HasFactory;

    // (MODIFIKASI) Tambahkan 'description' di sini
    protected $fillable = ['name', 'slug', 'description'];

    /**
     * Satu Kategori Ujian memiliki banyak Mata Pelajaran.
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}