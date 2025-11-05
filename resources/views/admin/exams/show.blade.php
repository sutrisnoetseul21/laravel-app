@extends('layouts.admin')
@section('title', 'Detail Ujian: ' . $exam->title)

@push('styles')
{{-- Style khusus dari versi36 --}}
<style>
    .info-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
    }
    .action-button {
        transition: all 0.3s ease;
    }
    .action-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .primary-button {
        background: linear-gradient(135deg, #60A5FA 0%, #3B82F6 100%); /* Gradien Kelola Soal */
    }
    .secondary-button {
        background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%); /* Gradien Edit Ujian */
    }
    .back-button:hover {
        background-color: #f3f4f6;
    }
    .empty-state {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    }
</style>
@endpush

@section('content')
<div class="max-w-6xl mx-auto py-8">
    
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Detail Ujian: <span class="text-blue-600">{{ $exam->title }}</span></h1>
            
            {{-- (REVISI) Link kembali sekarang ke 'admin.exams.index' --}}
            <a href="{{ route('admin.exams.index') }}" class="back-button flex items-center space-x-2 text-gray-600 hover:text-gray-800 transition-colors px-3 py-2 rounded-lg -ml-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                <span>Kembali ke Daftar Ujian</span>
            </a>
        </div>
        {{-- Status Badge (Anda bisa buat dinamis nanti) --}}
        <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg font-semibold text-sm">
            📝 Draft
        </div>
    </div>

    {{-- Exam Info Card --}}
    <div class="info-card rounded-lg p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-600 mb-2">📦 Paket:</h3>
                <p class="text-lg font-semibold text-gray-900">{{ $exam->package->title ?? 'N/A' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600 mb-2">📝 Judul:</h3>
                <p class="text-lg font-semibold text-gray-900">{{ $exam->title }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600 mb-2">⏱️ Durasi:</h3>
                <p class="text-lg font-semibold text-gray-900">{{ $exam->duration ? $exam->duration . ' menit' : '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600 mb-2">📊 Jumlah Soal:</h3>
                <p class="text-lg font-semibold {{ $exam->questions->count() == 0 ? 'text-red-600' : 'text-gray-900' }}">
                    {{ $exam->questions->count() }}
                </p>
            </div>
        </div>
        {{-- Instructions --}}
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-medium text-gray-600 mb-2">📋 Instruksi:</h3>
            <div class="text-gray-800 bg-white p-4 rounded-lg border whitespace-pre-wrap">
                {{ $exam->instructions ?? 'Tidak ada instruksi khusus.' }}
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-col sm:flex-row gap-4 mb-8">
        <a href="{{ route('admin.exams.manageQuestions', $exam->id) }}" class="action-button primary-button text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span>Kelola Soal</span>
        </a>
        <a href="{{ route('admin.exams.edit', $exam->id) }}" class="action-button secondary-button text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            <span>Edit Ujian Ini</span>
        </a>
    </div>

    {{-- Report Section --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">📊 Laporan Hasil Pengerjaan Paket Mandiri</h2>
            <p class="text-blue-100 text-sm mt-1">Daftar ini HANYA menampilkan user yang mengerjakan dari paket beli (mandiri), bukan dari Tes Serentak.</p>
        </div>
        
        @if($results->isEmpty())
            {{-- Empty State (dari versi36) --}}
            <div class="empty-state p-12 text-center">
                <div class="max-w-md mx-auto">
                    <svg class="w-16 h-16 text-yellow-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Belum Ada Peserta</h3>
                    <p class="text-yellow-700">Belum ada user yang mengerjakan ujian ini dari paket mandiri.</p>
                    @if($exam->questions->count() == 0)
                        <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <p class="text-sm text-yellow-800">💡 <strong>Tips:</strong> Ujian ini belum memiliki soal. Silakan tambahkan soal melalui menu "Kelola Soal".</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
            {{-- Tabel Hasil --}}
            <div class="overflow-x-auto">
                 <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Peringkat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/5">Nama Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/5">Skor Akhir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/5">Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($results as $index => $result)
                        <tr class="hover:bg-gray-50 text-sm">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-medium">#{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 truncate" title="{{ $result->user->name ?? 'User Dihapus' }}">{{ $result->user->name ?? 'User Dihapus' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold">{{ $result->score ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM YYYY, HH:mm') : 'Belum Selesai' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                 </table>
            </div>
        @endif
    </div>

    {{-- Quick Stats (dari versi36, diisi data dinamis) --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ $results->count() }}</div>
            <div class="text-sm text-gray-600">Total Peserta</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-green-600">{{ $results->whereNotNull('finished_at')->count() }}</div>
            <div class="text-sm text-gray-600">Selesai</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ $results->whereNull('finished_at')->count() }}</div>
            <div class="text-sm text-gray-600">Sedang Mengerjakan</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-gray-600">{{ $results->avg('score') ? number_format($results->avg('score'), 1) : '-' }}</div>
            <div class="text-sm text-gray-600">Rata-rata Skor</div>
        </div>
    </div>

    {{-- Warning Alert jika soal kosong (dari versi36) --}}
    @if($exam->questions->count() == 0)
    <div class="mt-8 bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <div>
                <h3 class="font-medium text-red-900 mb-1">⚠️ Ujian Belum Siap</h3>
                <p class="text-red-800 text-sm">Ujian ini belum memiliki soal. Silakan tambahkan soal terlebih dahulu melalui menu "Kelola Soal" agar peserta dapat mengerjakan ujian.</p>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection