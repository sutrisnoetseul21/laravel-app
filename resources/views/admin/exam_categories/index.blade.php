@extends('layouts.admin')

@section('title', 'Kategori Ujian')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Kategori Ujian (SKD, PPPK, dll)</h1>
            <p class="text-gray-600">Kelola kategori ujian untuk mengorganisir bank soal</p>
        </div>
        {{-- Tombol 'Tambah' memanggil modal --}}
        <button onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
            <span>➕</span>
            <span>Tambah Kategori</span>
        </button>
    </div>

    {{-- Notifikasi Sukses/Error dari Controller (untuk Hapus/Edit) --}}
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Ujian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                @forelse ($categories as $index => $category)
                    <tr class="table-row">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $category->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $category->description ?? '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- Tombol Edit memanggil modal --}}
                                <button onclick="openEditModal({{ $category->id }})" 
                                        class="bg-blue-100 text-blue-600 px-3 py-1 rounded text-xs hover:bg-blue-200">
                                    Edit
                                </button>
                                {{-- Tombol Hapus memanggil modal --}}
                                <button onclick="openDeleteModal('{{ $category->id }}', '{{ $category->name }}')" 
                                        class="bg-red-100 text-red-600 px-3 py-1 rounded text-xs hover:bg-red-200">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                            Tidak ada data kategori ujian.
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

{{-- Modal Delete (Menggunakan file terpisah) --}}
@include('admin.exam_categories._modal-delete')

{{-- Modal Tambah (HTML ada di sini) --}}
<div id="add-modal" 
     class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="add-modal-content" 
         class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform transition-all duration-200 scale-95 opacity-0">
        <div class="flex items-center justify-between mb-4">
            <h3 id="modal-title" class="text-xl font-bold text-gray-800">Tambah Kategori Ujian</h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>

        <form id="add-form" action="{{ route('admin.exam-categories.store') }}" method="POST" onsubmit="submitAddForm(event)">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori Ujian <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Masukkan nama kategori soal">
                <div id="name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi Kategori
                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Masukkan deskripsi kategori soal"></textarea>
                <div id="description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="closeAddModal()" 
                        class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" id="submit-btn" 
                        class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit (HTML ada di sini) --}}
<div id="edit-modal" 
     class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="edit-modal-content" 
         class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform transition-all duration-200 scale-95 opacity-0">
        
        <div class="flex items-center justify-between mb-4">
             <h3 class="text-xl font-bold text-gray-800">Edit Kategori Ujian</h3>
             <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
        </div>

        <form id="edit-form" method="POST" onsubmit="submitEditForm(event)">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="edit-name" class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori Ujian <span class="text-red-500">*</span>
                </label>
                <input type="text" id="edit-name" name="name"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <div id="edit_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="mb-6">
                <label for="edit-description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi Kategori
                </label>
                <textarea id="edit-description" name="description" rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                <div id="edit_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="closeEditModal()" 
                        class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit" id="edit-submit-btn" 
                        class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                    Update
                </button>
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
        // Ambil elemen dari DOM
        const addModal = document.getElementById('add-modal');
        const addForm = document.getElementById('add-form');
        const nameError = document.getElementById('name_error');
        const descriptionError = document.getElementById('description_error');

        // Reset form dan error
        if(addForm) addForm.reset();
        if(nameError) nameError.textContent = '';
        if(descriptionError) descriptionError.textContent = '';
        if(addModal) addModal.classList.remove('hidden');

        // Animasi
        const content = document.getElementById('add-modal-content');
        if(content) {
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
    }

    function closeAddModal() {
        const addModal = document.getElementById('add-modal');
        const content = document.getElementById('add-modal-content');
        
        if(content) {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
        }
        if(addModal) {
            setTimeout(() => { addModal.classList.add('hidden'); }, 150);
        }
    }

    async function submitAddForm(event) {
        event.preventDefault();

        // Ambil elemen dari DOM
        const addForm = document.getElementById('add-form');
        const nameError = document.getElementById('name_error');
        const descriptionError = document.getElementById('description_error');
        const submitButton = document.getElementById('submit-btn');

        nameError.textContent = '';
        descriptionError.textContent = '';
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(addForm.action, {
                method: 'POST',
                body: new FormData(addForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) {
                if (data.errors) {
                    if (data.errors.name) nameError.textContent = data.errors.name[0];
                    if (data.errors.description) descriptionError.textContent = data.errors.description[0];
                }
            } else {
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
        // Ambil elemen dari DOM
        const editModal = document.getElementById('edit-modal');
        const editForm = document.getElementById('edit-form');
        const editName = document.getElementById('edit-name');
        const editDescription = document.getElementById('edit-description');
        const editNameError = document.getElementById('edit_name_error');
        const editDescriptionError = document.getElementById('edit_description_error');
        const editModalContent = document.getElementById('edit-modal-content');

        // 1. Bersihkan error lama
        if(editNameError) editNameError.textContent = '';
        if(editDescriptionError) editDescriptionError.textContent = '';
        if(editForm) editForm.reset();

        // 2. Ambil data dari server
        try {
           // const showUrl = `{{ url('admin/exam-categories') }}/${id}`;
           const showUrl = `{{ url('admin/exam-categories') }}/${id}/edit`; 
           const response = await fetch(showUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Data tidak ditemukan.');
            
            const category = await response.json();

            // 3. Isi form dengan data
            if(editName) editName.value = category.name;
            if(editDescription) editDescription.value = category.description || '';

            // 4. Set action form untuk update
            const updateUrl = `{{ url('admin/exam-categories') }}/${id}`;
            if(editForm) editForm.action = updateUrl;

            // 5. Tampilkan modal
            if(editModal) editModal.classList.remove('hidden');
            if(editModalContent) {
                setTimeout(() => {
                    editModalContent.classList.remove('scale-95', 'opacity-0');
                    editModalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }

        } catch (error) {
            console.error('Gagal memuat data:', error);
            alert('Gagal memuat data. Silakan coba lagi.');
        }
    }

    function closeEditModal() {
        const editModal = document.getElementById('edit-modal');
        const editModalContent = document.getElementById('edit-modal-content');

        if(editModalContent) {
            editModalContent.classList.remove('scale-100', 'opacity-100');
            editModalContent.classList.add('scale-95', 'opacity-0');
        }
        if(editModal) {
            setTimeout(() => { editModal.classList.add('hidden'); }, 150);
        }
    }

    async function submitEditForm(event) {
        event.preventDefault();

        // Ambil elemen dari DOM
        const editForm = document.getElementById('edit-form');
        const editNameError = document.getElementById('edit_name_error');
        const editDescriptionError = document.getElementById('edit_description_error');
        const editSubmitBtn = document.getElementById('edit-submit-btn');

        if(editNameError) editNameError.textContent = '';
        if(editDescriptionError) editDescriptionError.textContent = '';
        if(editSubmitBtn) {
            editSubmitBtn.disabled = true;
            editSubmitBtn.textContent = 'Menyimpan...';
        }

        try {
            const response = await fetch(editForm.action, {
                method: 'POST', 
                body: new FormData(editForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) { // Error 422 Validasi
                if (data.errors) {
                    if (data.errors.name) editNameError.textContent = data.errors.name[0];
                    if (data.errors.description) editDescriptionError.textContent = data.errors.description[0];
                }
            } else { // Sukses 200
                closeEditModal();
                location.reload();
            }
        } catch (error) { console.error('Error:', error); } 
        finally {
            if(editSubmitBtn) {
                editSubmitBtn.disabled = false;
                editSubmitBtn.textContent = 'Update';
            }
        }
    }
</script>

{{-- === SCRIPT MODAL HAPUS (DELETE) === --}}
<script>
    function openDeleteModal(id, name) {
        // Ambil elemen dari DOM
        const deleteModal = document.getElementById('delete-modal');
        const deleteForm = document.getElementById('delete-form');
        const deleteCategoryName = document.getElementById('delete-category-name');

        if (deleteCategoryName) deleteCategoryName.textContent = name;
        if (deleteForm) {
            let url = "{{ route('admin.exam-categories.destroy', ':id') }}";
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