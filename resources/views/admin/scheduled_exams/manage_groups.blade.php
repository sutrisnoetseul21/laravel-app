@extends('layouts.admin')
@section('title', 'Kelola Grup Peserta: ' . $scheduledExam->title)

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola Grup Peserta</h1>
            <p class="text-gray-600">Ujian: <span class="font-medium text-blue-600">{{ $scheduledExam->title }}</span></p>
        </div>
        <a href="{{ route('admin.scheduled-exams.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium whitespace-nowrap">
            &larr; Kembali ke Jadwal
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('error') }}</p></div> @endif

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        {{-- Kolom Kiri: Assign Grup --}}
        <div class="md:col-span-5">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Assign Grup Baru</h3>
                </div>
                
                {{-- Form Pencarian Grup (GET) --}}
                <form method="GET" action="{{ route('admin.scheduled-exams.groups', $scheduledExam->id) }}" class="p-6 border-b border-gray-200">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Grup</label>
                    <div class="flex space-x-2">
                        <input type="text" name="search" id="search" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Ketik nama grup..." value="{{ request('search') }}">
                        <button class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 text-sm" type="submit">Cari</button>
                    </div>
                     @if(request()->filled('search'))
                        <a href="{{ route('admin.scheduled-exams.groups', $scheduledExam->id) }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Hapus pencarian</a>
                     @endif
                </form>

                {{-- Form Assign Grup (POST) --}}
                <div class="p-6">
                    @if(request()->filled('search') && $availableGroups->isEmpty())
                         <p class="text-sm text-gray-500 italic">Grup tidak ditemukan atau sudah di-assign.</p>
                    @elseif($availableGroups->isEmpty())
                         <p class="text-sm text-gray-500 italic">Semua grup sudah di-assign.</p>
                    @else
                        <form action="{{ route('admin.scheduled-exams.assignGroup', $scheduledExam->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="group_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ request()->filled('search') ? 'Hasil Pencarian Grup' : 'Pilih Grup untuk Ditugaskan' }}
                                </label>
                                <select name="group_id" id="group_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                                    <option value="">-- Pilih Grup --</option>
                                    @foreach($availableGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->users_count ?? $group->users->count() }} anggota)</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center space-x-2 text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                <span>Assign Grup Ini</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Daftar Grup Ter-assign --}}
        <div class="md:col-span-7">
             <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                     <h3 class="text-lg font-semibold text-gray-900">Grup yang Ditugaskan ({{ $assignedGroups->total() }})</h3>
                </div>
                
                @if($assignedGroups->isEmpty())
                    <p class="p-6 text-gray-500 italic">Belum ada grup yang ditugaskan ke sesi ini.</p>
                @else
                    {{-- Daftar List --}}
                    <div class="divide-y divide-gray-200">
                        @foreach($assignedGroups as $group)
                            <div class="p-4 flex justify-between items-center hover:bg-gray-50">
                                <div>
                                    <strong class="text-gray-900">{{ $group->name }}</strong> 
                                    <small class="text-gray-500 ml-2">({{ $group->users_count ?? $group->users()->count() }} anggota)</small>
                                </div>
                                 {{-- Form Hapus Penugasan Grup --}}
                                <form action="{{ route('admin.scheduled-exams.removeGroup', [$scheduledExam->id, $group->id]) }}" method="POST" onsubmit="return confirm('Yakin hapus penugasan grup ini dari sesi ujian?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 transition-colors text-xs font-medium" title="Hapus penugasan grup">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </ul>
                @endif
                 
                 {{-- Pagination --}}
                 @if($assignedGroups->hasPages())
                 <div class="px-6 py-4 bg-gray-50 border-t">
                    {{ $assignedGroups->appends(['search' => request('search')])->links('pagination::tailwind') }} 
                 </div>
                 @endif
            </div>
        </div>
    </div>
</div>
@endsection