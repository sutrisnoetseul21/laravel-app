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
            {{-- (FIX 1) Tambahkan table-fixed --}}
            <table class="w-full table-fixed">
                <thead class="bg-gray-50">
                    <tr>
                        {{-- (FIX 2) Tentukan lebar setiap kolom header --}}
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Nama Ujian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Nama Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Kategori Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Kategori Soal</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Jumlah Soal</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($exams as $index => $exam)
                    <tr class="hover:bg-gray-50 text-sm">
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $exams->firstItem() + $index }}</td>
                        {{-- (FIX 3) Tambahkan 'truncate' pada kolom teks panjang --}}
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 truncate"><div class="font-medium" title="{{ $exam->title }}">{{ $exam->title }}</div></td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 truncate" title="{{ $exam->package->title ?? 'N/A' }}">{{ $exam->package->title ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $exam->package->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 truncate" title="{{ $exam->questions->pluck('subject.name')->unique()->implode(', ') }}">
                             {{ $exam->questions->pluck('subject.name')->unique()->implode(', ') ?: '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 text-center font-semibold">{{ $exam->questions_count ?? $exam->questions->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 text-center">{{ $exam->duration ? $exam->duration . ' m' : '-' }}</td>
                        <td class="px-6 py-2 whitespace-nowrap text-sm font-medium">
                            <div class="flex flex-wrap gap-1">
                                <a href="{{ route('admin.exams.show', $exam->id) }}" class="action-btn bg-green-100 text-green-600 px-2 py-1 rounded text-xs hover:bg-green-200" title="Lihat Hasil">📊 Hasil</a>
                                <a href="{{ route('admin.exams.manageQuestions', $exam->id) }}" class="action-btn bg-purple-100 text-purple-600 px-2 py-1 rounded text-xs hover:bg-purple-200" title="Kelola Soal">➕ Soal</a>
                                <a href="{{ route('admin.exams.edit', $exam->id) }}" class="action-btn bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs hover:bg-yellow-200" title="Edit Ujian">✏️ Edit</a>
                                <button onclick="openDeleteExamModal('{{ $exam->id }}', '{{ $exam->title }}')" class="action-btn bg-red-100 text-red-600 px-2 py-1 rounded text-xs hover:bg-red-200" title="Hapus">🗑️ Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500"> {{-- Update colspan jadi 8 --}}
                             <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                                <p>Belum ada ujian yang dibuat.</p>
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