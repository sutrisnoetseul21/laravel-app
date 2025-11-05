@extends('layouts.admin')
@section('title', 'Semua Paket Belajar')

@push('styles')
<style>
    .modal-body-scrollable { max-height: 70vh; overflow-y: auto; }
    .modal.hidden { opacity: 0; pointer-events: none; }
    .modal { transition: opacity 0.3s ease-out; }
    .modal-content.scale-95 { transform: scale(0.95); }
    .modal-content { transition: transform 0.2s ease-out; }
    .package-description { max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    /* Warna Badge Kategori (Tambahkan sesuai kebutuhan) */
    .cat-badge-cpns { background-color: #DBEAFE; color: #1E40AF; } /* blue */
    .cat-badge-pppk { background-color: #D1FAE5; color: #065F46; } /* green */
    .cat-badge-kedinasan { background-color: #F3E8FF; color: #5B21B6; } /* purple */
    .cat-badge-tni-polri { background-color: #FEE2E2; color: #991B1B; } /* red */
    .cat-badge-bumn { background-color: #FEF3C7; color: #92400E; } /* yellow */
    .cat-badge-default { background-color: #F3F4F6; color: #4B5563; } /* gray */
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Semua Paket Belajar</h1>
            <p class="text-gray-600">Kelola semua paket soal yang tersedia.</p>
        </div>
         <a href="{{ route('admin.packages.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2 text-sm font-medium">
             <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span>Tambah Paket Baru</span>
        </a>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-xl">📦</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Total Paket</p><p id="total-packages" class="text-xl font-bold text-gray-900">0</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center"><span class="text-xl">✅</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Paket Published</p><p id="active-packages" class="text-xl font-bold text-green-600">0</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center"><span class="text-xl">⏳</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Draft</p><p id="draft-packages" class="text-xl font-bold text-yellow-600">0</p></div> </div> </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5"> <div class="flex items-center"> <div class="flex-shrink-0"><div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center"><span class="text-xl">🎯</span></div></div> <div class="ml-3"><p class="text-sm font-medium text-gray-500">Kategori</p><p id="total-categories" class="text-xl font-bold text-purple-600">0</p></div> </div> </div>
    </div>

     {{-- Notifikasi --}}
    @if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div> @endif
    @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert"><p>{{ session('error') }}</p></div> @endif

    {{-- Filter Section --}}
    <div id="filter-section" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div>
                <label for="filter-category" class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                <select id="filter-category" onchange="filterAndRefreshPackages()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua</option>
                    {{-- Opsi Kategori akan diisi JS --}}
                </select>
            </div>
            <div>
                <label for="filter-status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select id="filter-status" onchange="filterAndRefreshPackages()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                     <option value="">Semua</option>
                     <option value="Aktif">Aktif</option>
                     <option value="Draft">Draft</option>
                     <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div>
                <label for="search-package" class="block text-xs font-medium text-gray-500 mb-1">Cari Paket</label>
                <input type="text" id="search-package" onkeyup="filterAndRefreshPackages()" placeholder="Cari nama paket..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="pt-5">
                <button onclick="resetPackageFilters()" class="w-full bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 text-sm font-medium transition-colors"> Reset </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thumbnail</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Paket</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="package-table-body">
                {{-- Data dirender JS --}}
                <tr id="package-loading-row"><td colspan="7" class="text-center py-8 text-gray-500 italic">Memuat data paket...</td></tr>
                <tr id="package-empty-row" class="hidden"><td colspan="7" class="text-center py-8 text-gray-500">Tidak ada paket ditemukan.</td></tr>
            </tbody>
        </table>
         {{-- Pagination (jika ingin pakai server-side) --}}
         {{-- <div class="p-4 border-t bg-gray-50"> {{ $packages->links('pagination::tailwind') }} </div> --}}
    </div>

</div> {{-- End max-w-7xl --}}

{{-- Modal Hapus PAKET --}}
@include('admin.packages._modal-delete')

@endsection

@push('scripts')
<script>
    // === Data Awal ===
    const initialPackages = @json($allPackagesForJs); // Data semua paket dari controller
    const categoriesMap = @json($categories);      // Data kategori {id: name} dari controller
    let allPackages = initialPackages;             // Array JS untuk data paket
    let filteredPackages = [...allPackages];       // Array untuk data yang difilter

    // === Fungsi Helper ===
    // Format angka ke Rupiah
    function formatRupiah(number) {
        if (isNaN(number) || number === null) return '-'; // Handle null or non-numeric
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }
    // Dapatkan class badge status
    function getStatusBadgeClass(status) {
        const classes = {'Aktif': 'bg-green-100 text-green-800', 'Draft': 'bg-yellow-100 text-yellow-800', 'Nonaktif': 'bg-red-100 text-red-800'};
        return classes[status] || 'bg-gray-100 text-gray-800';
    }
     // Dapatkan nama kategori berdasarkan ID
     function getCategoryNameById(categoryId) {
         return categoriesMap[categoryId] || 'N/A'; // Ambil nama dari map
     }
     // Dapatkan class badge kategori
     function getCategoryBadgeClass(categoryName) {
        // Normalisasi nama kategori (jika perlu) untuk mencocokkan kunci
        const normalizedName = categoryName.toUpperCase().replace(/[^A-Z0-9]/g, ''); // Contoh: CPNS, PPPK, TNIPOLRI
        const classes = {
            'CPNS': 'bg-blue-100 text-blue-800',
            'PPPK': 'bg-green-100 text-green-800',
            'KEDINASAN': 'bg-purple-100 text-purple-800',
            'TNIPOLRI': 'bg-red-100 text-red-800', // Pastikan key sesuai normalisasi
            'BUMN': 'bg-yellow-100 text-yellow-800'
        };
        return classes[normalizedName] || 'bg-gray-100 text-gray-800'; // Default gray
     }

    // === Fungsi Update Statistik ===
    function updateStats() {
        // Akses elemen dengan aman
        const totalEl = document.getElementById('total-packages');
        const activeEl = document.getElementById('active-packages');
        const draftEl = document.getElementById('draft-packages');
        const catEl = document.getElementById('total-categories');

        if(totalEl) totalEl.textContent = allPackages.length;
        if(activeEl) activeEl.textContent = allPackages.filter(p => p.status === 'Aktif').length;
        if(draftEl) draftEl.textContent = allPackages.filter(p => p.status === 'Draft').length;
        if(catEl) catEl.textContent = Object.keys(categoriesMap).length;
    }

    // === Fungsi Populate Filter ===
    function populateCategoryFilter() {
        const select = document.getElementById('filter-category');
        if (!select) return;
        select.querySelectorAll('option:not([value=""])').forEach(opt => opt.remove()); // Hapus opsi lama
        // Tambah opsi baru dari categoriesMap
        for (const id in categoriesMap) {
            const option = document.createElement('option');
            option.value = id; // Value adalah ID
            option.textContent = categoriesMap[id]; // Text adalah Nama
            select.appendChild(option);
        }
    }

    // === Fungsi Filter & Render ===
    function filterAndRefreshPackages() {
        const categorySelect = document.getElementById('filter-category');
        const statusSelect = document.getElementById('filter-status');
        const searchInput = document.getElementById('search-package');

        // Dapatkan nilai filter dengan aman
        const categoryFilter = categorySelect ? categorySelect.value : '';
        const statusFilter = statusSelect ? statusSelect.value : '';
        const searchFilter = searchInput ? searchInput.value.toLowerCase() : '';

        filteredPackages = allPackages.filter(pkg => {
            const categoryMatch = !categoryFilter || pkg.package_category_id == categoryFilter;
            const statusMatch = !statusFilter || pkg.status === statusFilter;
            const searchMatch = !searchFilter || (pkg.title && pkg.title.toLowerCase().includes(searchFilter)); // Cek null title
            return categoryMatch && statusMatch && searchMatch;
        });
        renderPackageTable(); // Re-render tabel
    }

     function resetPackageFilters() {
        const categorySelect = document.getElementById('filter-category');
        const statusSelect = document.getElementById('filter-status');
        const searchInput = document.getElementById('search-package');

        if(categorySelect) categorySelect.value = '';
        if(statusSelect) statusSelect.value = '';
        if(searchInput) searchInput.value = '';

        filteredPackages = [...allPackages]; // Reset ke data asli
        renderPackageTable(); // Re-render tabel
    }

    function renderPackageTable() {
         // Cari elemen tabel di dalam fungsi
         const tbody = document.getElementById('package-table-body');
         const loadingRow = document.getElementById('package-loading-row');
         const emptyRow = document.getElementById('package-empty-row');

         // Hentikan jika elemen tabel tidak ditemukan
         if (!tbody || !loadingRow || !emptyRow) {
             console.error("Elemen tabel (tbody, loading, atau empty row) tidak ditemukan!");
             return;
         }

         tbody.innerHTML = ''; // Kosongkan isi tabel
         loadingRow.classList.add('hidden'); // Sembunyikan pesan loading

         if (filteredPackages.length === 0) {
             emptyRow.classList.remove('hidden'); // Tampilkan pesan kosong
             return;
         }
         emptyRow.classList.add('hidden'); // Sembunyikan pesan kosong jika ada data

         // Loop data paket yang sudah difilter
         filteredPackages.forEach((pkg, index) => {
            const categoryName = getCategoryNameById(pkg.package_category_id);
            const categoryBadgeClass = getCategoryBadgeClass(categoryName);
            const statusBadgeClass = getStatusBadgeClass(pkg.status);
            const thumbnailUrl = pkg.thumbnail ? `/storage/${pkg.thumbnail}` : 'https://placehold.co/60x40/EFEFEF/AAAAAA?text=No+Img';
            const editUrl = `{{ url('admin/packages') }}/${pkg.id}/edit`;
            // Escape title untuk onclick hapus
            const escapedTitle = (pkg.title || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
            // Pastikan data ada sebelum diakses
            const title = pkg.title || 'Tanpa Judul';
            const salePrice = pkg.sale_price;
            const status = pkg.status || 'N/A';


            const rowHtml = `
                <tr class="hover:bg-gray-50 text-sm" id="package-row-${pkg.id}">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">${index + 1}</td>
                    <td class="px-6 py-4"> <img src="${thumbnailUrl}" alt="${title}" class="w-16 h-10 object-cover rounded border"> </td>
                    <td class="px-6 py-4"> <div class="font-medium text-gray-900">${title}</div> </td>
                    <td class="px-6 py-4 whitespace-nowrap"> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${categoryBadgeClass}">${categoryName}</span> </td>
                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-green-600">${formatRupiah(salePrice)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center"> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusBadgeClass}">${status}</span> </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex space-x-2">
                             <a href="${editUrl}" class="action-btn bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition-colors" title="Edit"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg> </a>
                             <button onclick="openDeletePackageModal('${pkg.id}', '${escapedTitle}')" class="action-btn bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors" title="Hapus"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg> </button>
                        </div>
                    </td>
                </tr>`;
             tbody.insertAdjacentHTML('beforeend', rowHtml);
         });
    }

    // === Fungsi Modal Hapus PAKET ===
    function openDeletePackageModal(id, name) {
        const deleteModal = document.getElementById('delete-package-modal');
        const deleteForm = document.getElementById('delete-package-form');
        const deletePackageName = document.getElementById('delete-package-name');
        const content = document.getElementById('delete-package-modal-content'); // Asumsi ID konten

        if (deletePackageName) deletePackageName.textContent = name;
        if (deleteForm) {
            deleteForm.action = `{{ url('admin/packages') }}/${id}`; // Set action URL
        }
        if (deleteModal && content) {
             deleteModal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
             deleteModal.style.opacity = '1';
             setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 50);
        }
    }

    function closeDeletePackageModal() {
         const deleteModal = document.getElementById('delete-package-modal');
         const content = document.getElementById('delete-package-modal-content'); // Asumsi ID konten
         if (deleteModal && content) {
            deleteModal.style.opacity = '0';
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { deleteModal.classList.add('hidden', 'pointer-events-none'); }, 300);
         }
    }
    // Form Hapus submit biasa, tidak perlu JS submit

    // === Inisialisasi & Event Listener ===
     document.addEventListener('DOMContentLoaded', function() {
            populateCategoryFilter(); // Isi dropdown filter
            updateStats();          // Hitung statistik
            renderPackageTable();   // Render tabel paket awal
        });

     window.addEventListener('click', function(event) {
        const deleteModalEl = document.getElementById('delete-package-modal');
        if (event.target === deleteModalEl) closeDeletePackageModal();
        // Tambahkan listener untuk modal Excel jika Anda membuatnya
    });
</script>
@endpush