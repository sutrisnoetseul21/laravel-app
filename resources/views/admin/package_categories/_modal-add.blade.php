{{-- Modal Tambah Kategori Paket --}}
<div x-show="showAddModal" 
     x-cloak
     @keydown.escape.window="showAddModal = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div @click.away="showAddModal = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl relative z-10">
        
        <!-- Header dengan Gradient Icon -->
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-br from-blue-100 to-indigo-200 rounded-xl p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Tambah Kategori Paket</h3>
            </div>
            <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="add-form" action="{{ route('admin.package-categories.store') }}" method="POST" onsubmit="submitAddForm(event)">
            @csrf
            <div class="mb-4">
                <label for="add_name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="add_name" name="name" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Mis: SKD, PPPK Guru">
                <div id="add_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="mb-6">
                <label for="add_description" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                    Deskripsi (Opsional)
                </label>
                <textarea id="add_description" name="description" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Deskripsi kategori paket belajar"></textarea>
                <div id="add_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" @click="showAddModal = false" class="flex-1 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-2.5 px-4 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all font-semibold transform hover:scale-105">
                    Batal
                </button>
                <button type="submit" id="add-submit-btn" class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-2.5 px-4 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
async function submitAddForm(event) {
    event.preventDefault();
    
    // Bersihkan error
    document.getElementById('add_name_error').textContent = '';
    document.getElementById('add_description_error').textContent = '';

    const addForm = document.getElementById('add-form');
    const submitButton = document.getElementById('add-submit-btn');
    submitButton.disabled = true;
    submitButton.textContent = 'Menyimpan...';

    try {
        const response = await fetch(addForm.action, {
            method: 'POST',
            body: new FormData(addForm),
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                'Accept': 'application/json' 
            }
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            // Error validasi
            if (data.errors) {
                if (data.errors.name) document.getElementById('add_name_error').textContent = data.errors.name[0];
                if (data.errors.description) document.getElementById('add_description_error').textContent = data.errors.description[0];
            }
        } else {
            // Sukses - reload halaman
            location.reload();
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan data');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Simpan';
    }
}
</script>
@endpush
