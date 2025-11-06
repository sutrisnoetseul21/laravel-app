@extends('layouts.admin')

@section('title', 'Daftar Soal')

@push('styles')
<style> /* Style opsional untuk scroll modal */
    .modal-body-scrollable { max-height: 70vh; overflow-y: auto; }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Daftar Soal</h1>
            <p class="text-gray-600">Kelola bank soal berdasarkan kategori dan mata pelajaran</p>
        </div>
        <div class="flex space-x-3">
            {{-- Tombol Modal Import Excel --}}
            <button onclick="openExcelModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                <span>Import Excel</span>
            </button>
            {{-- Link ke Halaman Tambah --}}
            <a href="{{ route('admin.questions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                <span>➕</span>
                <span>Tambah Soal Manual</span>
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p>{{ session('error') }}</p></div> @endif

    {{-- Filter Section --}}
        {{-- Filter Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
         <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-48">
                <label for="filter-subject" class="block text-sm font-medium text-gray-700 mb-2">Filter Mata Pelajaran</label>
                <select id="filter-subject" onchange="filterQuestions()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Mata Pelajaran</option>
                     @foreach($subjects as $subject) <option value="{{ $subject->name }}">{{ $subject->name }}</option> @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label for="filter-tag" class="block text-sm font-medium text-gray-700 mb-2">Filter Tag</label>
                <input type="text" id="filter-tag" oninput="filterQuestions()" placeholder="Ketik tag soal..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
             <div class="flex items-end"> <button onclick="resetFilters()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300"> Reset Filter </button> </div>
         </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tag</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                @forelse ($questions as $index => $question)
                    <tr class="table-row" data-subject="{{ $question->subject->name ?? '' }}" data-tag="{{ $question->tag ?? '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $questions->firstItem() + $index }}</td>
                        <td class="px-6 py-4"><div class="text-sm text-gray-900 overflow-hidden text-ellipsis whitespace-nowrap max-w-xs" title="{{ strip_tags($question->content) }}">{!! Str::limit(strip_tags($question->content), 60) !!}</div></td>
                        <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $question->subject->name ?? '-' }}</span></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($question->tag)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $question->tag }}</span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- Link Lihat --}}
                                <a href="{{ route('admin.questions.show', $question->id) }}" class="action-btn bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-200 transition-colors" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                {{-- Link Edit --}}
                                <a href="{{ route('admin.questions.edit', $question->id) }}" class="action-btn bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition-colors" title="Edit">
                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                {{-- Tombol Hapus (Modal) --}}
                                <button onclick="openDeleteModal('{{ $question->id }}', 'Soal #{{ $question->id }}')" class="action-btn bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors" title="Hapus">
                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                   <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500"><div class="flex flex-col items-center"><svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg><p>Tidak ada soal.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination Links --}}
     <div class="mt-4"> {{ $questions->links() }} </div>
</div>

{{-- Modal Import Excel --}}
<div id="excel-modal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50">
   <div class="bg-white rounded-xl p-6 max-w-2xl w-full mx-4">
        <div class="flex items-center justify-between mb-4">
             <h3 class="text-xl font-bold text-gray-800">Import Soal dari Excel</h3>
             <button onclick="closeExcelModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>
        
        {{-- Informasi Format --}}
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-blue-800 mb-2">Format Template Terbaru:</p>
                    <ul class="text-xs text-blue-700 space-y-1">
                        <li>✅ <strong>Gunakan NAMA MATA PELAJARAN lengkap</strong> (seperti saat input manual)</li>
                        <li>✅ <strong>Kolom TAG</strong> untuk mengelompokkan soal (misal: Paket1, Paket2)</li>
                        <li>✅ <strong>SEMUA kolom opsi (A-E) dan skor (A-E) WAJIB diisi</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Peringatan Penting --}}
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-xs font-semibold text-yellow-800 mb-1">⚠️ WAJIB Download Template Baru!</p>
                    <p class="text-xs text-yellow-700">Template sudah diupdate. Pastikan semua opsi dan skor terisi lengkap (tidak boleh ada yang kosong).</p>
                </div>
            </div>
        </div>

        {{-- Daftar Nama Mata Pelajaran --}}
        <div class="bg-gray-50 rounded-lg p-3 mb-4">
            <p class="text-xs font-semibold text-gray-700 mb-2">Nama Mata Pelajaran yang Bisa Digunakan:</p>
            <div class="grid grid-cols-1 gap-2 text-xs">
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded font-semibold mr-2 w-32">TIU</span>
                    <span class="text-gray-600">TES INTELEGENSI UMUM</span>
                </div>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded font-semibold mr-2 w-32">TWK</span>
                    <span class="text-gray-600">TES WAWASAN KEBANGSAAN</span>
                </div>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-semibold mr-2 w-32">TKP</span>
                    <span class="text-gray-600">TES KARAKTERISTIK PRIBADI</span>
                </div>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded font-semibold mr-2 w-32">TEKNIS</span>
                    <span class="text-gray-600">Kompetensi Teknis</span>
                </div>
                <div class="mt-2 text-xs text-gray-500 italic">
                    💡 Gunakan nama lengkap atau singkatan, sistem akan otomatis mencocokkan
                </div>
            </div>
        </div>

        <form id="excel-form" action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data">
             @csrf
             <div class="mb-4">
                <label for="excel_file" class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel</label>
                <input type="file" id="excel_file" name="excel_file" accept=".xlsx,.xls" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Format: .xlsx, .xls</p>
             </div>
             <div class="mb-6">
              <a href="{{ asset('templates/template_soal.xlsx') }}" class="inline-flex items-center text-sm text-blue-600 hover:underline font-medium" download>
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Download Template Format Excel
              </a>
             </div>
             <div class="flex space-x-3">
                <button type="button" onclick="closeExcelModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">Import</button>
             </div>
        </form>
   </div>
</div>

{{-- Modal Delete --}}
@include('admin.questions._modal-delete')

@endsection

@push('scripts')
{{-- Hanya JS untuk Modal Hapus, Excel, dan Filter --}}

{{-- === SCRIPT MODAL HAPUS (DELETE) === --}}
<script>
    function openDeleteModal(id, name) {
        const deleteModal = document.getElementById('delete-modal');
        const deleteForm = document.getElementById('delete-form');
        const deleteQuestionName = document.getElementById('delete-question-name');
        if (deleteQuestionName) deleteQuestionName.textContent = name;
        if (deleteForm) {
            let url = "{{ route('admin.questions.destroy', ':id') }}";
            url = url.replace(':id', id);
            deleteForm.action = url;
        }
        if (deleteModal) deleteModal.classList.remove('hidden');
    }
    function closeDeleteModal() {
        const deleteModal = document.getElementById('delete-modal');
        if (deleteModal) deleteModal.classList.add('hidden');
    }
</script>

{{-- === SCRIPT MODAL EXCEL === --}}
<script>
    function openExcelModal() {
        const excelModal = document.getElementById('excel-modal');
        if(excelModal) excelModal.classList.remove('hidden');
    }
    function closeExcelModal() {
        const excelModal = document.getElementById('excel-modal');
        const excelForm = document.getElementById('excel-form');
        if(excelModal) excelModal.classList.add('hidden');
        if(excelForm) excelForm.reset();
    }
</script>

{{-- === SCRIPT FILTER CLIENT-SIDE === --}}
<script>
    function filterQuestions() {
        const subjectFilter = document.getElementById('filter-subject').value;
        const tagFilter = document.getElementById('filter-tag').value.toLowerCase();
        const tableRows = document.querySelectorAll('#table-body .table-row');
        let found = false;
        tableRows.forEach(row => {
            const subjectMatch = !subjectFilter || row.dataset.subject === subjectFilter;
            const tagMatch = !tagFilter || row.dataset.tag.toLowerCase().includes(tagFilter);
            if (subjectMatch && tagMatch) { row.style.display = ''; found = true; }
            else { row.style.display = 'none'; }
        });
        // Handle pesan "Tidak ditemukan"
        const tbody = document.getElementById('table-body');
        let noDataRow = tbody.querySelector('.no-data-row');
        if (!found && !noDataRow) { const row = document.createElement('tr'); row.className = 'no-data-row'; row.innerHTML = `<td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada soal cocok dengan filter.</td>`; tbody.appendChild(row); }
        else if (found && noDataRow) { tbody.removeChild(noDataRow); }
    }
    function resetFilters() {
        document.getElementById('filter-subject').value = '';
        document.getElementById('filter-tag').value = '';
        filterQuestions(); // Panggil filter lagi
    }
</script>

{{-- === EVENT LISTENER PENUTUP === --}}
<script>
    window.addEventListener('click', function(event) {
        const deleteModalEl = document.getElementById('delete-modal');
        const excelModalEl = document.getElementById('excel-modal');
        if (event.target === deleteModalEl) closeDeleteModal();
        if (event.target === excelModalEl) closeExcelModal();
    });
</script>
@endpush