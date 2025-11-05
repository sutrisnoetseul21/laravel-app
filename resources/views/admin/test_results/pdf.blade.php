<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Ujian - {{ $scheduledExam->title }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        .header-info { margin-bottom: 20px; }
        .header-info h1 { font-size: 18px; margin: 0; }
        .header-info p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { font-weight: bold; }
        .score { color: #059669; /* green */ }
    </style>
</head>
<body>

    <div class="header-info">
        <h1>Laporan Hasil Tes: {{ $scheduledExam->title }}</h1>
        <p><strong>Kode Unik:</strong> {{ $scheduledExam->unique_code }}</p>
        <p><strong>Template Ujian:</strong> {{ $scheduledExam->exam->title ?? 'N/A' }}</p>
        <p><strong>Token:</strong> {{ $scheduledExam->token }}</p>
        <p><strong>Dicetak pada:</strong> {{ now()->isoFormat('DD MMMM YYYY, HH:mm') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Skor Akhir</th>
                <th>Status</th>
                <th>Waktu Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $index => $result)
                <tr>
                    <td><strong>#{{ $index + 1 }}</strong></td>
                    <td>{{ $result->user->name ?? 'User Dihapus' }}</td>
                    <td>{{ $result->user->email ?? 'N/A' }}</td>
                    <td class="badge score">{{ number_format($result->score, 2) }}</td>
                    <td>{{ ucfirst($result->status ?? 'N/A') }}</td>
                    <td>{{ $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM YYYY, HH:mm') : 'Belum Selesai' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada peserta yang mengerjakan ujian ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>