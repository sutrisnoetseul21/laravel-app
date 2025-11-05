@extends('admin.layouts.admin')
@section('title', 'Riwayat Tes: ' . $user->name)

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-4 md:p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Halaman & Tombol Kembali --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Riwayat Tes Pengguna</h1>
                <p class="text-gray-600">Menampilkan riwayat untuk: <span class="font-medium text-blue-600">{{ $user->name }}</span></p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar Pengguna
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KOLOM KIRI (LEBAR): RIWAYAT TES --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Daftar Hasil Tes</h3>
                    </div>
                    
                    {{-- Daftar Hasil Tes --}}
                    <ul class="divide-y divide-gray-200">
                        @forelse($results as $result)
                            @php
                                // Asumsi: Skor 0-100, Lulus >= 70.
                                // Anda bisa ganti logika ini sesuai kebutuhan.
                                $score = $result->score ?? 0;
                                $isPassed = $score >= 70; 
                                $scoreColor = $isPassed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                                
                                // Asumsi: status
                                $status = $result->status ?? 'completed'; // default 'completed'
                                $statusColor = $status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800';
                            @endphp

                            <li class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50 transition-colors">
                                {{-- Info Ujian --}}
                                <div class="mb-3 sm:mb-0">
                                    <p class="text-base font-semibold text-gray-900">
                                        {{-- Ambil nama ujian dari relasi 'exam' --}}
                                        {{ $result->exam->title ?? 'Ujian Tidak Ditemukan' }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Tanggal: {{ $result->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                
                                {{-- Skor & Status --}}
                                <div class="flex items-center space-x-3 flex-shrink-0">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full capitalize {{ $statusColor }}">
                                        {{ str_replace('_', ' ', $status) }}
                                    </span>
                                    <span class="px-4 py-1 inline-flex text-lg font-bold rounded-lg {{ $scoreColor }}">
                                        {{ $score }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            {{-- Tampilan jika tidak ada riwayat --}}
                            <li class="p-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="font-medium text-gray-700">Tidak Ditemukan Riwayat Tes</p>
                                    <p class="text-sm text-gray-500">Pengguna ini belum pernah menyelesaikan tes apapun.</p>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- KOLOM KANAN (SEMPIT): DETAIL PENGGUNA --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Detail Pengguna</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        @php
                            $roleColor = $user->role == 'admin' 
                                ? 'bg-blue-100 text-blue-800' 
                                : 'bg-gray-100 text-gray-800';
                        @endphp
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Nama</label>
                            <div class="text-gray-900 font-semibold">{{ $user->name }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                            <div class="text-gray-900 font-semibold">{{ $user->email }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Role</label>
                            <div>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full status-badge {{ $roleColor }} capitalize">
                                    {{ $user->role }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Bergabung</label>
                            <div class="text-gray-900 font-semibold">{{ $user->created_at->format('d M Y') }}</div>
                        </div>

                        <hr class="pt-2">

                        <h4 class="text-base font-semibold text-gray-800">Grup Pengguna:</h4>
                        <div class="flex flex-wrap gap-2">
                            @forelse($user->groups as $group) 
                                <span class="px-3 py-1 text-sm font-medium rounded-full bg-gray-200 text-gray-700">{{ $group->name }}</span>
                            @empty
                                <span class="text-gray-500 text-sm italic">- Tidak ada grup -</span>
                            @endforelse
                        </div>

                        {{-- Tombol Edit --}}
                        <div class="pt-4">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="w-full text-center bg-yellow-100 text-yellow-700 px-3 py-2 rounded-lg hover:bg-yellow-200 transition-colors flex items-center justify-center space-x-1 text-sm font-medium">
                                <span>Edit Pengguna & Grup</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection