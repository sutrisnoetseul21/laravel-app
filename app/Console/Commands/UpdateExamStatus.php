<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ScheduledExam; // <-- (PENTING) Panggil model Anda
use Carbon\Carbon; // <-- (PENTING) Panggil Carbon untuk waktu

class UpdateExamStatus extends Command
{
    /**
     * Nama dan tanda tangan dari perintah konsol.
     *
     * @var string
     */
    protected $signature = 'exams:update-status'; // Ini nama perintah kita

    /**
     * Deskripsi dari perintah konsol.
     *
     * @var string
     */
    protected $description = 'Update status Ujian Serentak (pending -> ongoing -> completed) berdasarkan waktu';

    /**
     * Jalankan logika perintah.
     */
    public function handle()
    {
        $now = Carbon::now();
        $this->info('Mengecek status ujian pada: ' . $now);

        // 1. Ubah 'pending' -> 'ongoing'
        // Cari semua ujian yang 'pending' TAPI waktu mulainya sudah lewat DAN waktu selesainya belum lewat
        $startedExams = ScheduledExam::where('status', 'pending')
                                    ->where('start_time', '<=', $now)
                                    ->where('end_time', '>', $now)
                                    ->get();

        foreach ($startedExams as $exam) {
            $exam->status = 'ongoing';
            $exam->save();
            $this->info("Ujian '{$exam->title}' (ID: {$exam->id}) telah dimulai (ongoing).");
        }

        // 2. Ubah 'ongoing' -> 'completed'
        // Cari semua ujian yang 'ongoing' TAPI waktu selesainya sudah lewat
        $endedExams = ScheduledExam::where('status', 'ongoing')
                                  ->where('end_time', '<=', $now)
                                  ->get();

        foreach ($endedExams as $exam) {
            $exam->status = 'completed';
            $exam->save();
            $this->info("Ujian '{$exam->title}' (ID: {$exam->id}) telah selesai (completed).");
        }

        $this->info('Pengecekan status selesai.');
        return 0; // Selesai dengan sukses
    }
}