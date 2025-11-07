{{-- Modal Delete Kategori Paket --}}
<div x-show="showDeleteModal" 
     x-cloak
     @keydown.escape.window="showDeleteModal = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div @click.away="showDeleteModal = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl relative z-10">
        
        <div class="text-center">
            <!-- Icon Container -->
            <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Hapus</h3>
            <p class="text-gray-600 mb-6">
                Apakah Anda yakin ingin menghapus kategori 
                <strong class="font-semibold text-gray-900" x-text="deleteName"></strong>?
                <br>
                <span class="text-sm text-red-500 mt-2 block">Tindakan ini tidak dapat dibatalkan.</span>
            </p>
            
            <div class="flex space-x-3">
                <button @click="showDeleteModal = false" class="flex-1 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-2.5 px-4 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all font-semibold transform hover:scale-105">
                    Batal
                </button>
                <button @click="deleteCategory()" id="delete-submit-btn" class="flex-1 bg-gradient-to-r from-red-500 to-rose-600 text-white py-2.5 px-4 rounded-lg hover:from-red-600 hover:to-rose-700 transition-all font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
async function deleteCategory() {
    const deleteId = document.querySelector('[x-data]').__x.$data.deleteId;
    const submitButton = document.getElementById('delete-submit-btn');
    
    submitButton.disabled = true;
    submitButton.textContent = 'Menghapus...';
    
    try {
        const response = await fetch(`/admin/package-categories/${deleteId}`, {
            method: 'DELETE',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Sukses - reload halaman
            location.reload();
        } else {
            alert(data.message || 'Gagal menghapus kategori');
            submitButton.disabled = false;
            submitButton.textContent = 'Ya, Hapus';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menghapus data');
        submitButton.disabled = false;
        submitButton.textContent = 'Ya, Hapus';
    }
}
</script>
@endpush
