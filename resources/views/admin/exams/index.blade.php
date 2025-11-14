@extends('layouts.admin')
@section('title', 'Manajemen Ujian')

@push('styles')
<style>
    /* Style untuk modal (jika ada, seperti hapus) */
    .modal.hidden { opacity: 0; pointer-events: none; }
    .modal { transition: opacity 0.3s ease-out; }
    .modal-content.scale-95 { transform: scale(0.95); }
    .modal-content { transition: transform 0.2s ease-out; }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Manajemen Ujian</h1>
            <p class="text-gray-600">Kelola semua ujian dan monitoring hasil ujian.</p>
        </div>
        <a href="{{ route('admin.exams.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2 text-sm font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span>Tambah Ujian Baru</span>
        </a>
    </div>

    {{-- Statistics Cards (Statik dari versi27) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-xl">📝</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Total Ujian</p><p id="total-exams" class="text-xl font-bold text-gray-900">{{ $exams->total() }}</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center"><span class="text-xl">✅</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Ujian Aktif</p><p id="active-exams" class="text-xl font-bold text-green-600">0</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center"><span class="text-xl">👥</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Total Peserta</p><p id="total-participants" class="text-xl font-bold text-purple-600">0</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center"><span class="text-xl">🏆</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Ujian Selesai</p><p id="completed-exams" class="text-xl font-bold text-yellow-600">0</p></div> </div> </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('error') }}</p></div> @endif
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Ujian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Komposisi Soal</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total Soal</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($exams as $index => $exam)
                    @php
                        // Hitung komposisi soal per mata pelajaran
                        $subjectComposition = $exam->questions->groupBy('subject_id')->map(function($questions) {
                            return [
                                'name' => $questions->first()->subject->name ?? 'N/A',
                                'abbreviation' => $questions->first()->subject->abbreviation ?? 'N/A',
                                'count' => $questions->count()
                            ];
                        })->sortByDesc('count');
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                            {{ $exams->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="font-semibold text-gray-900">{{ $exam->title }}</div>
                            @if($exam->description)
                                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($exam->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($subjectComposition->count() > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($subjectComposition as $subject)
                                        <div class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium
                                            {{ $subject['abbreviation'] == 'TIU' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $subject['abbreviation'] == 'TWK' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $subject['abbreviation'] == 'TKP' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $subject['abbreviation'] == 'TEKNIS' ? 'bg-purple-100 text-purple-800' : '' }}
                                            {{ !in_array($subject['abbreviation'], ['TIU', 'TWK', 'TKP', 'TEKNIS']) ? 'bg-gray-100 text-gray-800' : '' }}
                                        ">
                                            <span class="font-semibold">{{ $subject['abbreviation'] }}</span>
                                            <span class="mx-1">:</span>
                                            <span>{{ $subject['count'] }} soal</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">Belum ada soal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-lg font-bold text-gray-900">{{ $exam->questions_count ?? $exam->questions->count() }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                            @if($exam->duration)
                                <div class="flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium">{{ $exam->duration }} menit</span>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex flex-wrap gap-1.5">
                                <a href="{{ route('admin.exams.show', $exam->id) }}" 
                                   class="inline-flex items-center px-2.5 py-1.5 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition-colors text-xs font-medium" 
                                   title="Lihat Hasil Ujian">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    Hasil
                                </a>
                                <a href="{{ route('admin.exams.manageQuestions', $exam->id) }}" 
                                   class="inline-flex items-center px-2.5 py-1.5 bg-purple-100 text-purple-700 rounded-md hover:bg-purple-200 transition-colors text-xs font-medium" 
                                   title="Kelola Soal Ujian">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Soal
                                </a>
                                <a href="{{ route('admin.exams.edit', $exam->id) }}" 
                                   class="inline-flex items-center px-2.5 py-1.5 bg-yellow-100 text-yellow-700 rounded-md hover:bg-yellow-200 transition-colors text-xs font-medium" 
                                   title="Edit Ujian">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <button onclick="openDeleteExamModal('{{ $exam->id }}', '{{ $exam->title }}')" 
                                        class="inline-flex items-center px-2.5 py-1.5 bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition-colors text-xs font-medium" 
                                        title="Hapus Ujian">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                             <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-lg font-medium text-gray-900 mb-1">Belum ada ujian yang dibuat</p>
                                <p class="text-sm text-gray-500">Klik tombol "Tambah Ujian Baru" untuk membuat ujian pertama Anda</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
         {{-- Link Pagination --}}
        <div class="p-4 border-t bg-gray-50">
            {{ $exams->links('pagination::tailwind') }}
        </div>
    </div>
</div>

{{-- Modal Hapus UJIAN (Panggil file terpisah) --}}
@include('admin.exams._modal-delete')

@endsection

@push('scripts')
{{-- === SCRIPT MODAL HAPUS UJIAN === --}}
<script>
    function openDeleteExamModal(id, name) {
        const deleteModal = document.getElementById('delete-exam-modal');
        const deleteForm = document.getElementById('delete-exam-form');
        const deleteExamName = document.getElementById('delete-exam-name');
        const content = document.getElementById('delete-exam-modal-content');

        if (deleteExamName) deleteExamName.textContent = name;
        if (deleteForm) {
            let url = "{{ route('admin.exams.destroy', ':id') }}";
            url = url.replace(':id', id);
            deleteForm.action = url;
        }
        if (deleteModal && content) {
             deleteModal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
             deleteModal.style.opacity = '1';
             setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 50);
        }
    }
    function closeDeleteExamModal() {
         const deleteModal = document.getElementById('delete-exam-modal');
         const content = document.getElementById('delete-exam-modal-content');
         if (deleteModal && content) {
            deleteModal.style.opacity = '0';
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { deleteModal.classList.add('hidden', 'pointer-events-none'); }, 300);
         }
    }
     window.addEventListener('click', function(event) {
        const deleteModalEl = document.getElementById('delete-exam-modal');
        if (event.target === deleteModalEl) closeDeleteExamModal();
    });
</script>
@endpush