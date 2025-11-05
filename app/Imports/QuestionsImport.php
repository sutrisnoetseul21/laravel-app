<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Subject;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    private $errors = [];
    private $successCount = 0;
    
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        $rowNumber = 1; // Mulai dari baris 1 (setelah header)
        
        foreach ($rows as $row) 
        {
            $rowNumber++;
            
            try {
                // Validasi kolom yang wajib ada
                $requiredColumns = [
                    'singkatan_mapel', 'pertanyaan',
                    'opsi_a', 'skor_a', 'opsi_b', 'skor_b',
                    'opsi_c', 'skor_c', 'opsi_d', 'skor_d',
                    'opsi_e', 'skor_e'
                ];
                
                foreach ($requiredColumns as $col) {
                    if (!isset($row[$col]) || $row[$col] === null || $row[$col] === '') {
                        throw new \Exception("Kolom '{$col}' kosong atau tidak ditemukan");
                    }
                }
                
                // Cari subject berdasarkan singkatan (abbreviation) dari Excel
                $abbreviation = strtoupper(trim($row['singkatan_mapel'])); // Normalisasi ke huruf besar
                $subject = Subject::where('abbreviation', $abbreviation)->first();
                
                if (!$subject) {
                    throw new \Exception("Mata pelajaran dengan singkatan '{$abbreviation}' tidak ditemukan. Gunakan: TIU, TWK, TKP, atau TEKNIS");
                }

                // Gunakan database transaction untuk memastikan semua data tersimpan dengan benar
                DB::transaction(function () use ($row, $subject) {
                    // 1. Buat soal utama
                    $question = Question::create([
                        'subject_id' => $subject->id,
                        'tag'        => isset($row['tag']) && $row['tag'] !== '' ? $row['tag'] : null,
                        'content'    => $row['pertanyaan'],
                    ]);

                    // 2. Buat opsi jawaban
                    $question->options()->create(['content' => $row['opsi_a'], 'score' => (int)$row['skor_a']]);
                    $question->options()->create(['content' => $row['opsi_b'], 'score' => (int)$row['skor_b']]);
                    $question->options()->create(['content' => $row['opsi_c'], 'score' => (int)$row['skor_c']]);
                    $question->options()->create(['content' => $row['opsi_d'], 'score' => (int)$row['skor_d']]);
                    $question->options()->create(['content' => $row['opsi_e'], 'score' => (int)$row['skor_e']]);

                    // 3. Buat pembahasan
                    $pembahasan = isset($row['pembahasan']) && $row['pembahasan'] !== '' ? $row['pembahasan'] : '-';
                    $question->explanation()->create(['content' => $pembahasan]);
                });
                
                $this->successCount++;
                
            } catch (\Exception $e) {
                $this->errors[] = "Baris {$rowNumber}: " . $e->getMessage();
                Log::error("Import Excel Error - Baris {$rowNumber}: " . $e->getMessage());
                continue; // Skip baris yang error, lanjutkan ke baris berikutnya
            }
        }
        
        // Log hasil import
        Log::info("Import Excel selesai: {$this->successCount} soal berhasil diimport, " . count($this->errors) . " error");
        
        // Jika ada error, throw exception dengan detail
        if (count($this->errors) > 0) {
            $errorMessage = "Import selesai dengan warning: {$this->successCount} soal berhasil, " . count($this->errors) . " gagal.\n";
            $errorMessage .= "Detail error:\n" . implode("\n", array_slice($this->errors, 0, 5)); // Tampilkan 5 error pertama
            if (count($this->errors) > 5) {
                $errorMessage .= "\n... dan " . (count($this->errors) - 5) . " error lainnya.";
            }
            throw new \Exception($errorMessage);
        }
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
    
    public function getSuccessCount()
    {
        return $this->successCount;
    }
}