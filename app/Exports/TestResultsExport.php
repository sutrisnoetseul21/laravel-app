<?php

namespace App\Exports;

use App\Models\TestResult;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TestResultsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $results;
    protected $scheduledExam;

    // Terima data hasil tes dan info ujian saat class dibuat
    public function __construct(Collection $results, $scheduledExam)
    {
        $this->results = $results;
        $this->scheduledExam = $scheduledExam;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Kirim data hasil tes yang sudah di-query
        return $this->results;
    }

    /**
     * @var TestResult $result
     */
    public function map($result): array
    {
        // Petakan data ke kolom yang sesuai
        static $index = 0; // Buat nomor peringkat
        $index++;

        return [
            $index, // Peringkat
            $result->user->name ?? 'User Dihapus',
            $result->user->email ?? 'N/A',
            number_format($result->score, 2),
            ucfirst($result->status ?? 'N/A'),
            $result->started_at ? \Carbon\Carbon::parse($result->started_at)->isoFormat('DD MMM YYYY, HH:mm') : '-',
            $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM YYYY, HH:mm') : 'Belum Selesai',
        ];
    }

    public function headings(): array
    {
        // Definisikan judul kolom di file Excel
        return [
            'Peringkat',
            'Nama Peserta',
            'Email',
            'Skor Akhir',
            'Status',
            'Mulai Mengerjakan',
            'Selesai Mengerjakan',
        ];
    }
}