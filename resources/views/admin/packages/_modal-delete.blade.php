{{-- Modal Delete --}}

<div x-data="{ {{-- Modal Hapus Paket --}}

    showDeleteModal: false, <div id="delete-package-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 flex items-center justify-center">

    deleteId: null,    <div id="delete-package-modal-content" class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4 scale-95 opacity-0 transition-all duration-200">

    deleteName: '',        <div class="p-6">

    async handleDelete() {            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">

        const btn = this.$refs.deleteBtn;                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

        btn.disabled = true;                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>

        btn.textContent = 'Menghapus...';                </svg>

                    </div>

        try {            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Hapus Paket</h3>

            const response = await fetch(`/admin/packages/${this.deleteId}`, {            <p class="text-sm text-gray-600 text-center mb-4">

                method: 'DELETE',                Apakah Anda yakin ingin menghapus paket "<span id="delete-package-name" class="font-semibold"></span>"?

                headers: {            </p>

                    'X-CSRF-TOKEN': '{{ csrf_token() }}',            <p class="text-xs text-gray-500 text-center mb-6">

                    'Accept': 'application/json',                Tindakan ini tidak dapat dibatalkan.

                    'Content-Type': 'application/json'            </p>

                }            

            });            <form id="delete-package-form" method="POST" action="">

                            @csrf

            const data = await response.json();                @method('DELETE')

                            <div class="flex space-x-3">

            if (data.success) {                    <button type="button" onclick="closeDeletePackageModal()" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium">

                window.location.reload();                        Batal

            } else {                    </button>

                alert(data.message || 'Gagal menghapus paket');                    <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors font-medium">

                btn.disabled = false;                        Hapus

                btn.textContent = 'Ya, Hapus';                    </button>

            }                </div>

        } catch (error) {            </form>

            console.error('Error:', error);        </div>

            alert('Terjadi kesalahan saat menghapus paket');    </div>

            btn.disabled = false;</div>
            btn.textContent = 'Ya, Hapus';
        }
    }
}" 
x-cloak>

    {{-- Modal Backdrop & Content --}}
    <div x-show="showDeleteModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        {{-- Backdrop with blur --}}
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showDeleteModal = false"></div>
        
        {{-- Modal Content --}}
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="showDeleteModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @click.away="showDeleteModal = false"
                 class="relative bg-white rounded-2xl shadow-2xl border-2 border-red-200 max-w-md w-full overflow-hidden">
                
                {{-- Header with gradient --}}
                <div class="bg-gradient-to-r from-red-500 to-rose-600 p-6 text-white">
                    <div class="flex items-center gap-4">
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Konfirmasi Hapus</h3>
                            <p class="text-red-100 text-sm mt-1">Tindakan ini tidak dapat dibatalkan</p>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-6">
                    <div class="bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 rounded-xl p-4 mb-4">
                        <p class="text-gray-700 text-center">
                            Apakah Anda yakin ingin menghapus paket:
                        </p>
                        <p class="text-lg font-bold text-red-600 text-center mt-2" x-text="deleteName"></p>
                    </div>
                    <p class="text-sm text-gray-500 text-center">
                        Semua data terkait paket ini akan terhapus secara permanen.
                    </p>
                </div>

                {{-- Footer --}}
                <div class="bg-gradient-to-r from-gray-50 to-white border-t-2 border-gray-200 p-6 flex gap-3">
                    <button @click="showDeleteModal = false" 
                            type="button"
                            class="flex-1 bg-white text-gray-700 px-6 py-3 rounded-xl border-2 border-gray-300 hover:bg-gray-50 transition-all font-semibold">
                        Batal
                    </button>
                    <button @click="handleDelete()" 
                            x-ref="deleteBtn"
                            type="button"
                            class="flex-1 bg-gradient-to-r from-red-500 to-rose-600 text-white px-6 py-3 rounded-xl hover:from-red-600 hover:to-rose-700 transition-all font-semibold shadow-lg hover:shadow-xl">
                        Ya, Hapus
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
function openDeleteModal(id, name) {
    const alpineData = document.querySelector('[x-data]').__x.$data;
    alpineData.deleteId = id;
    alpineData.deleteName = name;
    alpineData.showDeleteModal = true;
}
</script>
