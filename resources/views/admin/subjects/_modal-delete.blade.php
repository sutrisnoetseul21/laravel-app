<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50">
   <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <form id="delete-form" action="" method="POST">
            @csrf
            @method('DELETE')

            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-red-600 text-2xl">⚠️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Hapus</h3>
                {{-- ID "delete-subject-name" harus unik --}}
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus mata pelajaran "<span id="delete-subject-name" class="font-semibold"></span>"?</p>
                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
                        Hapus
                    </button>
                </div>
            </div>
        </form>
   </div>
</div>