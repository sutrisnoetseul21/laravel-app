<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exam_id',
        'scheduled_exam_id',
        'started_at',
        'finished_at',
        'last_activity_at', // ✅ BARU
        'score',
        'score_breakdown',
        'status',
        'answers',
    ];

    /**
     * Hasil tes ini milik User mana.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hasil tes ini menggunakan template Ujian (Exam) mana.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * (Opsional) Hasil tes ini bagian dari Sesi Ujian Serentak mana.
     */
    public function scheduledExam()
    {
        return $this->belongsTo(ScheduledExam::class);
    }

            // (BARU) Tambahkan casts agar Laravel otomatis baca sebagai array
        protected function casts(): array
    {
        return [
            'answers' => 'array',
            'score_breakdown' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'last_activity_at' => 'datetime', // ✅ BARU
        ];
    }
}