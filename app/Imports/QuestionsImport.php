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
        
        // Debug: Log header pertama untuk cek format
        if ($rows->isNotEmpty()) {
            $firstRow = $rows->first();
            Log::info("Excel Headers detected: " . json_encode(array_keys($firstRow->toArray())));
        }
        
        foreach ($rows as $row) 
        {
            $rowNumber++;
            
            try {
                // Normalisasi keys - WithHeadingRow mungkin mengubah format
                // Ubah semua key menjadi array dengan berbagai kemungkinan format
                $rowArray = $row->toArray();
                
                // Fungsi helper untuk mencari key dengan berbagai format
                $getValue = function($key) use ($rowArray) {
                    // Coba berbagai format key
                    $possibleKeys = [
                        $key,                          // singkatan_mapel
                        str_replace('_', '', $key),    // singkatanmapel
                        str_replace('_', ' ', $key),   // singkatan mapel
                        ucfirst($key),                 // Singkatan_mapel
                        strtoupper($key),              // SINGKATAN_MAPEL
                    ];
                    
                    foreach ($possibleKeys as $possibleKey) {
                        if (isset($rowArray[$possibleKey])) {
                            return $rowArray[$possibleKey];
                        }
                    }
                    return null;
                };
                
                // Ambil nilai dengan fungsi helper
                $singkatanMapel = $getValue('singkatan_mapel');
                $mataPelajaran = $getValue('mata_pelajaran'); // Tambahan: bisa pakai nama lengkap
                $tag = $getValue('tag');
                $pertanyaan = $getValue('pertanyaan');
                $opsiA = $getValue('opsi_a');
                $skorA = $getValue('skor_a');
                $opsiB = $getValue('opsi_b');
                $skorB = $getValue('skor_b');
                $opsiC = $getValue('opsi_c');
                $skorC = $getValue('skor_c');
                $opsiD = $getValue('opsi_d');
                $skorD = $getValue('skor_d');
                $opsiE = $getValue('opsi_e');
                $skorE = $getValue('skor_e');
                $pembahasan = $getValue('pembahasan');
                
                // Validasi: harus ada singkatan_mapel ATAU mata_pelajaran
                if ((!$singkatanMapel || $singkatanMapel === '') && (!$mataPelajaran || $mataPelajaran === '')) {
                    throw new \Exception("Kolom 'singkatan_mapel' atau 'mata_pelajaran' harus diisi. Keys yang ada: " . implode(', ', array_keys($rowArray)));
                }
                
                if (!$pertanyaan || $pertanyaan === '') {
                    throw new \Exception("Kolom 'pertanyaan' kosong");
                }
                
                // Validasi detail untuk opsi dan skor
                $missingFields = [];
                if (!$opsiA || $opsiA === '') $missingFields[] = 'opsi_a';
                if ($skorA === null || $skorA === '') $missingFields[] = 'skor_a';
                if (!$opsiB || $opsiB === '') $missingFields[] = 'opsi_b';
                if ($skorB === null || $skorB === '') $missingFields[] = 'skor_b';
                if (!$opsiC || $opsiC === '') $missingFields[] = 'opsi_c';
                if ($skorC === null || $skorC === '') $missingFields[] = 'skor_c';
                if (!$opsiD || $opsiD === '') $missingFields[] = 'opsi_d';
                if ($skorD === null || $skorD === '') $missingFields[] = 'skor_d';
                if (!$opsiE || $opsiE === '') $missingFields[] = 'opsi_e';
                if ($skorE === null || $skorE === '') $missingFields[] = 'skor_e';
                
                if (count($missingFields) > 0) {
                    throw new \Exception("Kolom tidak lengkap atau kosong: " . implode(', ', $missingFields));
                }
                
                // Cari subject berdasarkan singkatan ATAU nama lengkap
                $subject = null;
                
                if ($singkatanMapel && $singkatanMapel !== '') {
                    // Coba cari berdasarkan singkatan (abbreviation) - case insensitive
                    $abbreviation = trim($singkatanMapel);
                    $subject = Subject::whereRaw('LOWER(abbreviation) = ?', [strtolower($abbreviation)])->first();
                }
                
                if (!$subject && $mataPelajaran && $mataPelajaran !== '') {
                    // Jika tidak ketemu, coba cari berdasarkan nama lengkap
                    $subject = Subject::where('name', 'LIKE', '%' . trim($mataPelajaran) . '%')->first();
                }
                
                if (!$subject) {
                    $searchTerm = $singkatanMapel ?: $mataPelajaran;
                    // Tampilkan daftar abbreviation yang valid
                    $validAbbr = Subject::pluck('abbreviation')->implode(', ');
                    throw new \Exception("Mata pelajaran '{$searchTerm}' tidak ditemukan. Singkatan yang valid: {$validAbbr}");
                }

                // Gunakan database transaction untuk memastikan semua data tersimpan dengan benar
                DB::transaction(function () use ($singkatanMapel, $tag, $pertanyaan, $opsiA, $skorA, $opsiB, $skorB, $opsiC, $skorC, $opsiD, $skorD, $opsiE, $skorE, $pembahasan, $subject) {
                    // 1. Buat soal utama
                    $question = Question::create([
                        'subject_id' => $subject->id,
                        'tag'        => $tag && $tag !== '' ? $tag : null,
                        'content'    => $pertanyaan,
                    ]);

                    // 2. Buat opsi jawaban
                    $question->options()->create(['content' => $opsiA, 'score' => (int)$skorA]);
                    $question->options()->create(['content' => $opsiB, 'score' => (int)$skorB]);
                    $question->options()->create(['content' => $opsiC, 'score' => (int)$skorC]);
                    $question->options()->create(['content' => $opsiD, 'score' => (int)$skorD]);
                    $question->options()->create(['content' => $opsiE, 'score' => (int)$skorE]);

                    // 3. Buat pembahasan
                    $pembahasanContent = $pembahasan && $pembahasan !== '' ? $pembahasan : '-';
                    $question->explanation()->create(['content' => $pembahasanContent]);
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