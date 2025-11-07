
{{-- Modal Hapus Paket --}}
<div id="delete-package-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div id="delete-package-modal-content" class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4 scale-95 opacity-0 transition-all duration-200">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Hapus Paket</h3>
            <p class="text-sm text-gray-600 text-center mb-4">
                Apakah Anda yakin ingin menghapus paket "<span id="delete-package-name" class="font-semibold"></span>"?
            </p>
            <p class="text-xs text-gray-500 text-center mb-6">
                Tindakan ini tidak dapat dibatalkan.
            </p>
            
            <form id="delete-package-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeletePackageModal()" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors font-medium">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>