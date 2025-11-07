@extends('layouts.admin')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Mata Pelajaran</h1>
            <p class="text-gray-600">Kelola mata pelajaran untuk mengorganisir soal (TWK, TIU, TKP, dll)</p>
        </div>
        {{-- Tombol 'Tambah' memanggil modal --}}
        <button onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
            <span>➕</span>
            <span>Tambah Mata Pelajaran</span>
        </button>
    </div>

    {{-- Notifikasi Sukses/Error --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Singkatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioritas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Passing Grade</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                @forelse ($subjects as $index => $subject)
                    <tr class="table-row">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $subject->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600 max-w-xs truncate">{{ $subject->description ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $subject->abbreviation ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $subject->priority ?? 999 }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $subject->passing_grade ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- Tombol Edit --}}
                                <button onclick="openEditModal({{ $subject->id }})" class="action-btn bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                {{-- Tombol Hapus --}}
                                <button onclick="openDeleteModal('{{ $subject->id }}', '{{ $subject->name }}')" class="action-btn bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tidak ada data mata pelajaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- =================================== --}}
{{-- === SEMUA MODAL DITARUH DI SINI === --}}
{{-- =================================== --}}

{{-- Modal Delete --}}
@include('admin.subjects._modal-delete')

{{-- Modal Tambah --}}
<div id="add-modal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="add-modal-content" class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform transition-all duration-200 scale-95 opacity-0">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">Tambah Mata Pelajaran</h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>

        <form id="add-form" action="{{ route('admin.subjects.store') }}" method="POST" onsubmit="submitAddForm(event)">
            @csrf
            <div class="mb-4">
                <label for="add_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                <input type="text" id="add_name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mis: Tes Wawasan Kebangsaan">
                <div id="add_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea id="add_description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Deskripsi singkat tentang mata pelajaran ini"></textarea>
                <div id="add_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_abbreviation" class="block text-sm font-medium text-gray-700 mb-2">Singkatan (Opsional)</label>
                <input type="text" id="add_abbreviation" name="abbreviation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mis: TWK">
                <div id="add_abbreviation_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_priority" class="block text-sm font-medium text-gray-700 mb-2">Prioritas Urutan</label>
                <input type="number" id="add_priority" name="priority" value="999" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mis: 1">
                <small class="text-gray-500 text-xs">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
                <div id="add_priority_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-6">
                <label for="add_passing_grade" class="block text-sm font-medium text-gray-700 mb-2">Passing Grade (Opsional)</label>
                <input type="number" id="add_passing_grade" name="passing_grade" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mis: 65">
                <div id="add_passing_grade_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeAddModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" id="add-submit-btn" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="edit-modal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="edit-modal-content" class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform transition-all duration-200 scale-95 opacity-0">
        <div class="flex items-center justify-between mb-4">
             <h3 class="text-xl font-bold text-gray-800">Edit Mata Pelajaran</h3>
             <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>
        <form id="edit-form" method="POST" onsubmit="submitEditForm(event)">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                <input type="text" id="edit_name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div id="edit_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea id="edit_description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                <div id="edit_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_abbreviation" class="block text-sm font-medium text-gray-700 mb-2">Singkatan (Opsional)</label>
                <input type="text" id="edit_abbreviation" name="abbreviation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div id="edit_abbreviation_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_priority" class="block text-sm font-medium text-gray-700 mb-2">Prioritas Urutan</label>
                <input type="number" id="edit_priority" name="priority" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <small class="text-gray-500 text-xs">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
                <div id="edit_priority_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-6">
                <label for="edit_passing_grade" class="block text-sm font-medium text-gray-700 mb-2">Passing Grade (Opsional)</label>
                <input type="number" id="edit_passing_grade" name="passing_grade" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div id="edit_passing_grade_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">Batal</button>
                <button type="submit" id="edit-submit-btn" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- =================================== --}}
{{-- === SEMUA JAVASCRIPT DI SINI === --}}
{{-- =================================== --}}

{{-- === SCRIPT MODAL TAMBAH (ADD) === --}}
<script>
    function openAddModal() {
        const addModal = document.getElementById('add-modal');
        const addForm = document.getElementById('add-form');
        // Bersihkan error
        document.getElementById('add_name_error').textContent = '';
        document.getElementById('add_description_error').textContent = '';
        document.getElementById('add_abbreviation_error').textContent = '';
        document.getElementById('add_priority_error').textContent = '';
        document.getElementById('add_passing_grade_error').textContent = '';

        addForm.reset();
        addModal.classList.remove('hidden');
        // Animasi
        const content = document.getElementById('add-modal-content');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeAddModal() {
        const addModal = document.getElementById('add-modal');
        const content = document.getElementById('add-modal-content');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { addModal.classList.add('hidden'); }, 150);
    }

    async function submitAddForm(event) {
        event.preventDefault();
        // Bersihkan error
        document.getElementById('add_name_error').textContent = '';
        document.getElementById('add_description_error').textContent = '';
        document.getElementById('add_abbreviation_error').textContent = '';
        document.getElementById('add_priority_error').textContent = '';
        document.getElementById('add_passing_grade_error').textContent = '';

        const addForm = document.getElementById('add-form');
        const submitButton = document.getElementById('add-submit-btn');
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(addForm.action, {
                method: 'POST',
                body: new FormData(addForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) { // Error 422 Validasi
                if (data.errors) {
                    if (data.errors.name) document.getElementById('add_name_error').textContent = data.errors.name[0];
                    if (data.errors.description) document.getElementById('add_description_error').textContent = data.errors.description[0];
                    if (data.errors.abbreviation) document.getElementById('add_abbreviation_error').textContent = data.errors.abbreviation[0];
                    if (data.errors.priority) document.getElementById('add_priority_error').textContent = data.errors.priority[0];
                    if (data.errors.passing_grade) document.getElementById('add_passing_grade_error').textContent = data.errors.passing_grade[0];
                }
            } else { // Sukses 200
                closeAddModal();
                location.reload();
            }
        } catch (error) { console.error('Error:', error); } 
        finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Simpan';
        }
    }
</script>

{{-- === SCRIPT MODAL EDIT === --}}
<script>
    async function openEditModal(id) {
        // Ambil elemen
        const editModal = document.getElementById('edit-modal');
        const editForm = document.getElementById('edit-form');
        const editModalContent = document.getElementById('edit-modal-content');
        // Bersihkan error
        document.getElementById('edit_name_error').textContent = '';
        document.getElementById('edit_description_error').textContent = '';
        document.getElementById('edit_abbreviation_error').textContent = '';
        document.getElementById('edit_priority_error').textContent = '';
        document.getElementById('edit_passing_grade_error').textContent = '';
        editForm.reset();

        try {
            // 1. Ambil data dari server
            const editUrl = `{{ url('admin/subjects') }}/${id}/edit`;
            const response = await fetch(editUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Data tidak ditemukan.');
            
            const subject = await response.json();

            // 2. Isi form dengan data
            document.getElementById('edit_name').value = subject.name;
            document.getElementById('edit_description').value = subject.description || '';
            document.getElementById('edit_abbreviation').value = subject.abbreviation || '';
            document.getElementById('edit_priority').value = subject.priority || 999;
            document.getElementById('edit_passing_grade').value = subject.passing_grade || '';

            // 3. Set action form untuk update
            const updateUrl = `{{ url('admin/subjects') }}/${id}`;
            editForm.action = updateUrl;

            // 4. Tampilkan modal
            editModal.classList.remove('hidden');
            setTimeout(() => {
                editModalContent.classList.remove('scale-95', 'opacity-0');
                editModalContent.classList.add('scale-100', 'opacity-100');
            }, 10);

        } catch (error) {
            console.error('Gagal memuat data:', error);
            alert('Gagal memuat data. Silakan coba lagi.');
        }
    }

    function closeEditModal() {
        const editModal = document.getElementById('edit-modal');
        const editModalContent = document.getElementById('edit-modal-content');
        editModalContent.classList.remove('scale-100', 'opacity-100');
        editModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { editModal.classList.add('hidden'); }, 150);
    }

    async function submitEditForm(event) {
        event.preventDefault();
        // Bersihkan error
        document.getElementById('edit_name_error').textContent = '';
        document.getElementById('edit_description_error').textContent = '';
        document.getElementById('edit_abbreviation_error').textContent = '';
        document.getElementById('edit_priority_error').textContent = '';
        document.getElementById('edit_passing_grade_error').textContent = '';
        
        const editForm = document.getElementById('edit-form');
        const editSubmitBtn = document.getElementById('edit-submit-btn');
        editSubmitBtn.disabled = true;
        editSubmitBtn.textContent = 'Menyimpan...';

        try {
            const response = await fetch(editForm.action, {
                method: 'POST', 
                body: new FormData(editForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) { // Error 422 Validasi
                if (data.errors) {
                    if (data.errors.name) document.getElementById('edit_name_error').textContent = data.errors.name[0];
                    if (data.errors.description) document.getElementById('edit_description_error').textContent = data.errors.description[0];
                    if (data.errors.abbreviation) document.getElementById('edit_abbreviation_error').textContent = data.errors.abbreviation[0];
                    if (data.errors.priority) document.getElementById('edit_priority_error').textContent = data.errors.priority[0];
                    if (data.errors.passing_grade) document.getElementById('edit_passing_grade_error').textContent = data.errors.passing_grade[0];
                }
            } else { // Sukses 200
                closeEditModal();
                location.reload();
            }
        } catch (error) { console.error('Error:', error); } 
        finally {
            editSubmitBtn.disabled = false;
            editSubmitBtn.textContent = 'Update';
        }
    }
</script>

{{-- === SCRIPT MODAL HAPUS (DELETE) === --}}
<script>
    function openDeleteModal(id, name) {
        const deleteModal = document.getElementById('delete-modal');
        const deleteForm = document.getElementById('delete-form');
        const deleteSubjectName = document.getElementById('delete-subject-name'); // Pastikan ID ini unik

        if (deleteSubjectName) deleteSubjectName.textContent = name;
        if (deleteForm) {
            let url = "{{ route('admin.subjects.destroy', ':id') }}";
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

{{-- === EVENT LISTENER PENUTUP (UNTUK 3 MODAL) === --}}
<script>
    window.addEventListener('click', function(event) {
        const addModalEl = document.getElementById('add-modal');
        const deleteModalEl = document.getElementById('delete-modal');
        const editModalEl = document.getElementById('edit-modal');

        if (event.target === addModalEl) closeAddModal();
        if (event.target === deleteModalEl) closeDeleteModal();
        if (event.target === editModalEl) closeEditModal();
    });
</script>
@endpush