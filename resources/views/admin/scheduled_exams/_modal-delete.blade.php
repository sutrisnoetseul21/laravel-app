<div id="delete-exam-modal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform scale-95 opacity-0 modal-content" id="delete-exam-modal-content">
        <form id="delete-exam-form" action="" method="POST"> {{-- Action diisi JS --}}
            @csrf
            @method('DELETE')
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-red-600 text-2xl">⚠️</span></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus jadwal tes "<strong id="delete-exam-name" class="font-semibold"></strong>"?</p>
                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeleteExamModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700">Ya, Hapus</button>
                </div>
            </div>
        </form>
   </div>
</div>