<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Subject;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            // Cari subject berdasarkan singkatan (abbreviation) dari Excel
            // Jika tidak ditemukan, skip baris ini
            $subject = Subject::where('abbreviation', $row['singkatan_mapel'])->first();
            if (!$subject) {
                continue; // Skip jika mata pelajaran tidak ditemukan
            }

            // Gunakan database transaction untuk memastikan semua data tersimpan dengan benar
            DB::transaction(function () use ($row, $subject) {
                // 1. Buat soal utama
                $question = Question::create([
                    'subject_id' => $subject->id,
                    'tag'        => $row['tag'] ?? null, // Tag opsional
                    'content'    => $row['pertanyaan'],
                ]);

                // 2. Buat opsi jawaban
                $question->options()->create(['content' => $row['opsi_a'], 'score' => $row['skor_a']]);
                $question->options()->create(['content' => $row['opsi_b'], 'score' => $row['skor_b']]);
                $question->options()->create(['content' => $row['opsi_c'], 'score' => $row['skor_c']]);
                $question->options()->create(['content' => $row['opsi_d'], 'score' => $row['skor_d']]);
                $question->options()->create(['content' => $row['opsi_e'], 'score' => $row['skor_e']]);

                // 3. Buat pembahasan
                $question->explanation()->create(['content' => $row['pembahasan'] ?? '-']);
            });
        }
    }
}