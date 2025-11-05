@extends('layouts.admin') {{-- Pastikan nama layout Anda benar --}}

@section('title', 'Kategori Paket Belajar')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Kategori Paket Belajar</h1>
            <p class="text-gray-600">Kelola kategori untuk paket belajar Anda (Mis: SKD, PPPK Guru).</p>
        </div>
        {{-- Link ke Halaman Tambah --}}
        <a href="{{ route('admin.package-categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
            <span>➕</span>
            <span>Tambah Kategori</span>
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p>{{ session('error') }}</p></div> @endif

    {{-- Tabel Kategori Paket --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="category-table-body">
                @forelse ($packageCategories as $index => $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600 max-w-md overflow-hidden text-ellipsis whitespace-nowrap" title="{{ $category->description }}">
                                {{ Str::limit($category->description, 100) ?? '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- Link ke Halaman Edit --}}
                                <a href="{{ route('admin.package-categories.edit', $category->id) }}"
                                   class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition-colors" title="Edit">
                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                {{-- Form Hapus dengan Konfirmasi JS --}}
                                <button onclick="openDeleteCategoryModal('{{ $category->id }}', '{{ $category->name }}')"
                                        class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                             <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                                <p>Belum ada kategori paket.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination (jika Anda menambahkannya di controller) --}}
    {{-- <div class="mt-4"> {{ $packageCategories->links() }} </div> --}}

</div>

{{-- (BARU) Modal Delete Confirmation --}}
<div id="delete-category-modal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
   <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-lg transform transition-all duration-200 scale-95 opacity-0" id="delete-category-modal-content">
        {{-- Form ini action-nya diatur oleh JS --}}
        <form id="delete-category-form" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-red-600 text-2xl">⚠️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus kategori "<strong id="delete-category-name" class="font-semibold"></strong>"?</p>
                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeleteCategoryModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </form>
   </div>
</div>
@endsection

{{-- Hapus @push('scripts') jika tidak ada JS khusus untuk halaman ini --}}
@push('scripts')
{{-- === SCRIPT MODAL HAPUS KATEGORI === --}}
<script>
    function openDeleteCategoryModal(id, name) {
        // Cari elemen di dalam fungsi
        const deleteModal = document.getElementById('delete-category-modal');
        const deleteModalContent = document.getElementById('delete-category-modal-content');
        const deleteForm = document.getElementById('delete-category-form');
        const deleteCategoryName = document.getElementById('delete-category-name'); // Pastikan ID ini unik jika ada modal hapus lain

        if (deleteCategoryName) deleteCategoryName.textContent = name; // Tampilkan nama kategori
        if (deleteForm) {
            // Set action form ke route destroy yang benar
            let url = "{{ route('admin.package-categories.destroy', ':id') }}";
            url = url.replace(':id', id);
            deleteForm.action = url;
        }
        if (deleteModal && deleteModalContent) {
             deleteModal.classList.remove('hidden');
             // Animasi pop-up
             setTimeout(() => {
                deleteModalContent.classList.remove('scale-95', 'opacity-0');
                deleteModalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
    }

    function closeDeleteCategoryModal() {
        // Cari elemen di dalam fungsi
        const deleteModal = document.getElementById('delete-category-modal');
        const deleteModalContent = document.getElementById('delete-category-modal-content');

        if (deleteModal && deleteModalContent) {
            // Animasi pop-out
            deleteModalContent.classList.remove('scale-100', 'opacity-100');
            deleteModalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { deleteModal.classList.add('hidden'); }, 150); // Tunggu animasi selesai
        }
    }

    // Event listener untuk menutup modal saat klik di luar
    window.addEventListener('click', function(event) {
        const deleteModalEl = document.getElementById('delete-category-modal');
        if (event.target === deleteModalEl) {
            closeDeleteCategoryModal();
        }
    });
</script>
@endpush