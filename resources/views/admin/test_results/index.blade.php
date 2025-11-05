@extends('layouts.admin')
@section('title', 'Hasil Tes & Peringkat')

@push('styles')
<style>
    /* ... (Style badge Anda dari sebelumnya) ... */
    .status-badge { display: inline-flex; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
    .status-badge-completed { background-color: #D1FAE5; color: #065F46; }
    .status-badge-started { background-color: #FEF3C7; color: #92400E; }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Laporan Hasil Tes & Peringkat</h1>
        <p class="text-gray-600">Cari hasil tes serentak menggunakan <strong>Kode Unik Arsip</strong>.</p>
    </div>

    {{-- Form Pencarian --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <form action="{{ route('admin.test-results.index') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-grow">
                    <label for="search_code" class="block text-sm font-medium text-gray-700 mb-1">Masukkan Kode Unik Ujian</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                           id="search_code" name="search_code" 
                           value="{{ $searchCode ?? '' }}" placeholder="Contoh: TES-SKD-BATCH-1-2025" required>
                </div>
                <div class="flex-shrink-0 pt-0 sm:pt-6">
                    <button class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium" type="submit">
                        Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- =================================== --}}
    {{-- == TAMPILKAN HASIL JIKA DITEMUKAN == --}}
    {{-- =================================== --}}
    @if($scheduledExam)
        
        {{-- (REVISI) Header Hasil + Tombol Ekspor --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-3">
            <h3 class="text-lg font-semibold text-gray-900">
                Hasil untuk: <span class="text-blue-600">{{ $scheduledExam->title }}</span>
            </h3>
            <div class="flex space-x-2">
                {{-- Tombol Ekspor Excel (mengirimkan search_code) --}}
                <a href="{{ route('admin.test-results.export.excel', ['search_code' => $scheduledExam->unique_code]) }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2 text-sm font-medium">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                   <span>Ekspor Excel</span>
                </a>
                 {{-- Tombol Cetak PDF (mengirimkan search_code) --}}
                <a href="{{ route('admin.test-results.export.pdf', ['search_code' => $scheduledExam->unique_code]) }}"
                   class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2 text-sm font-medium">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                   <span>Cetak PDF</span>
                </a>
            </div>
        </div>

        {{-- Card Info Ujian --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            {{-- ... (Isi card info ujian sama seperti sebelumnya) ... --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4 text-sm">
                <div> <span class="font-medium text-gray-500">Template Ujian</span> <p class="text-gray-900">{{ $scheduledExam->exam->title ?? 'N/A' }}</p> </div>
                <div> <span class="font-medium text-gray-500">Kode Unik Arsip</span> <p class="text-gray-900 font-mono">{{ $scheduledExam->unique_code }}</p> </div>
                <div> <span class="font-medium text-gray-500">Token Peserta</span> <p class="text-gray-900 font-mono font-bold">{{ $scheduledExam->token }}</p> </div>
            </div>
        </div>

        {{-- Tabel Hasil & Peringkat --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    {{-- ... (Isi tabel thead dan tbody sama seperti sebelumnya) ... --}}
                    <thead class="bg-gray-50"> <tr> ... </tr> </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($results as $index => $result)
                            <tr class="hover:bg-gray-50 text-sm">
                                <td class="px-6 py-4">#{{ $index + 1 }}</td>
                                <td class="px-6 py-4">{{ $result->user->name ?? 'User Dihapus' }}</td>
                                <td class="px-6 py-4 text-green-600 font-semibold">{{ number_format($result->score, 2) }}</td>
                                <td class="px-6 py-4">
                                    @if($result->status == 'completed') <span class="status-badge status-badge-completed">Selesai</span>
                                    @else <span class="status-badge status-badge-started">Mengerjakan</span> @endif
                                </td>
                                <td class="px-6 py-4">{{ $result->started_at ? \Carbon\Carbon::parse($result->started_at)->isoFormat('DD MMM YYYY, HH:mm') : '-' }}</td>
                                <td class="px-6 py-4">{{ $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM YYYY, HH:mm') : 'Belum Selesai' }}</td>
                            </tr>
                        @empty
                            <tr> <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada peserta.</td> </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    
</div>
@endsection