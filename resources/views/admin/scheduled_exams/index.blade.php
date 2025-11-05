@extends('layouts.admin')
@section('title', 'Jadwal Tes & Token')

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
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Jadwal Tes & Token</h1>
            <p class="text-gray-600">Kelola semua sesi ujian yang akan datang, sedang berlangsung, atau telah selesai.</p>
        </div>
        <a href="{{ route('admin.scheduled-exams.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2 text-sm font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span>Buat Jadwal Tes Baru</span>
        </a>
    </div>

    {{-- Statistics Cards --}}
    @php
        $totalExams = $scheduledExams->count();
        $activeExams = $scheduledExams->where('status', 'ongoing')->count();
        $pendingExams = $scheduledExams->where('status', 'pending')->count();
        $completedExams = $scheduledExams->where('status', 'completed')->count();
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-xl">📝</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Total Sesi</p><p class="text-xl font-bold text-gray-900">{{ $totalExams }}</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center"><span class="text-xl">✅</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Sedang Berlangsung</p><p class="text-xl font-bold text-green-600">{{ $activeExams }}</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center"><span class="text-xl">⏳</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Menunggu Jadwal</p><p class="text-xl font-bold text-yellow-600">{{ $pendingExams }}</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center"><span class="text-xl">🏆</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Selesai</p><p class="text-xl font-bold text-gray-600">{{ $completedExams }}</p></div> </div> </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('error') }}</p></div> @endif
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Sesi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template Ujian</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Token (User)</th>
                        
                        {{-- (BARU) Kolom Kode Unik --}}
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Unik (Arsip)</th>
                        
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Selesai</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($scheduledExams as $exam)
                    <tr class="hover:bg-gray-50 text-sm">
                        <td class="px-6 py-4 whitespace-nowrap"><div class="font-medium text-gray-900" title="{{ $exam->title }}">{{ Str::limit($exam->title, 30) }}</div></td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700" title="{{ $exam->exam->title ?? 'N/A' }}">{{ Str::limit($exam->exam->title ?? 'N/A', 30) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 text-center font-mono font-bold tracking-wider">{{ $exam->token }}</td>
                        
                        {{-- (BARU) Data Kode Unik --}}
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 font-mono text-xs">{{ $exam->unique_code }}</td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($exam->start_time)->isoFormat('DD MMM YYYY, HH:mm') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($exam->end_time)->isoFormat('DD MMM YYYY, HH:mm') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($exam->status == 'pending') <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Pending</span>
                            @elseif($exam->status == 'ongoing') <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Ongoing</span>
                            @else <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Completed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex flex-wrap gap-1">
                                <a href="{{ route('admin.scheduled-exams.groups', $exam->id) }}" class="action-btn bg-purple-100 text-purple-600 px-2 py-1 rounded text-xs hover:bg-purple-200" title="Kelola Grup Peserta">👥 Grup</a>
                                <a href="{{ route('admin.scheduled-exams.edit', $exam->id) }}" class="action-btn bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs hover:bg-yellow-200" title="Edit Ujian">✏️ Edit</a>
                                <button onclick="openDeleteExamModal('{{ $exam->id }}', '{{ $exam->title }}')" class="action-btn bg-red-100 text-red-600 px-2 py-1 rounded text-xs hover:bg-red-200" title="Hapus">🗑️ Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        {{-- (REVISI) Ganti colspan ke 9 --}}
                        <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                             <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                                <p>Belum ada jadwal ujian serentak.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
         {{-- Link Pagination (jika ada) --}}
         {{-- <div class="p-4 border-t bg-gray-50"> {{ $scheduledExams->links('pagination::tailwind') }} </div> --}}
    </div>
</div>

{{-- Modal Hapus UJIAN --}}
@include('admin.scheduled_exams._modal-delete')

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
            let url = "{{ route('admin.scheduled-exams.destroy', ':id') }}";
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