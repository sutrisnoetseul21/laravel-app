<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledExam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'title',
        'unique_code',
        'token',
        'start_time',
        'end_time',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Sesi ujian ini menggunakan template soal dari Ujian (Exam) mana.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Satu sesi ujian bisa memiliki banyak hasil tes (dari banyak user).
     */
    public function testResults()
    {
        return $this->hasMany(TestResult::class);
    }

    /**
 * (BARU) User-user yang diizinkan mengikuti sesi ujian ini.
 */
    public function allowedUsers() {
    return $this->belongsToMany(User::class); //
    }

    /**
     * (BARU) Grup yang di-assign untuk mengikuti sesi ujian ini.
     */
    public function assignedGroups() {
        return $this->belongsToMany(Group::class);
    }
}