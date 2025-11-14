<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'name',
        'description',
        'abbreviation',
        'passing_grade',
        'priority',
    ];

    /**
     * Satu Mata Pelajaran memiliki banyak Soal.
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}