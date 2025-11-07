{{-- Modal Edit Kategori Paket --}}
<div id="edit-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="edit-modal-content" class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl transform transition-all duration-200 scale-95 opacity-0 relative z-10">
        
        <!-- Header dengan Gradient Icon -->
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-br from-amber-100 to-orange-200 rounded-xl p-3">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Edit Kategori Paket</h3>
            </div>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="edit-form" method="POST" onsubmit="submitEditForm(event)">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="edit_name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="edit_name" name="name" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                <div id="edit_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="mb-6">
                <label for="edit_description" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                    Deskripsi (Opsional)
                </label>
                <textarea id="edit_description" name="description" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"></textarea>
                <div id="edit_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-2.5 px-4 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all font-semibold transform hover:scale-105">
                    Batal
                </button>
                <button type="submit" id="edit-submit-btn" class="flex-1 bg-gradient-to-r from-amber-500 to-orange-600 text-white py-2.5 px-4 rounded-lg hover:from-amber-600 hover:to-orange-700 transition-all font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
async function openEditModal(id) {
    const editModal = document.getElementById('edit-modal');
    const editModalContent = document.getElementById('edit-modal-content');
    const editForm = document.getElementById('edit-form');
    
    // Bersihkan error
    document.getElementById('edit_name_error').textContent = '';
    document.getElementById('edit_description_error').textContent = '';
    
    try {
        // Fetch data kategori
        const response = await fetch(`/admin/package-categories/${id}/edit`, {
            headers: { 'Accept': 'application/json' }
        });
        const category = await response.json();
        
        // Isi form dengan data
        document.getElementById('edit_name').value = category.name || '';
        document.getElementById('edit_description').value = category.description || '';
        
        // Set action form
        editForm.action = `/admin/package-categories/${id}`;
        
        // Tampilkan modal
        editModal.classList.remove('hidden');
        setTimeout(() => {
            editModalContent.classList.remove('scale-95', 'opacity-0');
            editModalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    } catch (error) {
        console.error('Error:', error);
        alert('Gagal memuat data kategori');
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
    
    const editForm = document.getElementById('edit-form');
    const submitButton = document.getElementById('edit-submit-btn');
    submitButton.disabled = true;
    submitButton.textContent = 'Mengupdate...';
    
    try {
        const response = await fetch(editForm.action, {
            method: 'POST',
            body: new FormData(editForm),
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                'Accept': 'application/json' 
            }
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            // Error validasi
            if (data.errors) {
                if (data.errors.name) document.getElementById('edit_name_error').textContent = data.errors.name[0];
                if (data.errors.description) document.getElementById('edit_description_error').textContent = data.errors.description[0];
            }
        } else {
            // Sukses - reload halaman
            closeEditModal();
            location.reload();
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengupdate data');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Update';
    }
}

// Event listener untuk menutup modal saat klik di luar
window.addEventListener('click', function(event) {
    const editModal = document.getElementById('edit-modal');
    if (event.target === editModal) {
        closeEditModal();
    }
});
</script>
@endpush
