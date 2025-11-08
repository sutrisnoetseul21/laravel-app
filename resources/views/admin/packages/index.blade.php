@extends('layouts.admin')
@section('title', 'Paket Belajar')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ deleteModal: false, deleteId: null, deleteTitle: '' }">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">📦 Paket Belajar</h1>
            <p class="text-gray-600">Kelola paket soal dan template ujian</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span>Tambah Paket</span>
        </a>
    </div>

    <!-- Modern Statistics Cards with Emoji Icons -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Packages -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">📦</span>
                    </div>
                    <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Paket</p>
                <p class="text-3xl font-bold text-gray-900">{{ $packages->total() }}</p>
            </div>
        </div>

        <!-- Published Packages -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500 to-green-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">✅</span>
                    </div>
                    <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Published</p>
                <p class="text-3xl font-bold text-green-600">{{ $packages->where('status', 'published')->count() }}</p>
            </div>
        </div>

        <!-- Draft Packages -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-yellow-500 to-yellow-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">⏳</span>
                    </div>
                    <svg class="w-6 h-6 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Draft</p>
                <p class="text-3xl font-bold text-orange-600">{{ $packages->where('status', 'draft')->count() }}</p>
            </div>
        </div>

        <!-- Categories -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 overflow-hidden relative hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500 to-purple-600 opacity-10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">🎯</span>
                    </div>
                    <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500 mb-1">Kategori</p>
                <p class="text-3xl font-bold text-purple-600">{{ \App\Models\PackageCategory::count() }}</p>
            </div>
        </div>
    </div>

    <!-- Success Notification -->
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Error Notification -->
    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-max">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">#</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Thumbnail</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Judul Paket</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Template Ujian</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">Masa Berlaku</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($packages as $package)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ ($packages->currentPage() - 1) * $packages->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="w-20 h-14 rounded-lg overflow-hidden border border-gray-200 transition-transform hover:scale-105">
                                    <img src="{{ $package->thumbnail ? asset('storage/' . $package->thumbnail) : 'https://placehold.co/80x56/EFEFEF/AAAAAA?text=No+Image' }}" 
                                        alt="{{ $package->title }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $package->title }}</div>
                                <div class="text-xs text-gray-500">#{{ $package->id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($package->category)
                                    <span class="px-3 py-1 text-xs font-medium bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800 rounded-full">
                                        {{ $package->category->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="max-w-xs">
                                    @if($package->exams && $package->exams->count() > 0)
                                        <ul class="text-xs text-gray-700 space-y-1">
                                            @foreach($package->exams->take(2) as $exam)
                                                <li class="truncate">• {{ $exam->title }}</li>
                                            @endforeach
                                            @if($package->exams->count() > 2)
                                                <li class="text-indigo-600 italic">+{{ $package->exams->count() - 2 }} lainnya</li>
                                            @endif
                                        </ul>
                                    @else
                                        <span class="text-xs text-gray-400">Belum ada ujian</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-green-600">
                                    Rp{{ number_format($package->sale_price, 0, ',', '.') }}
                                </div>
                                @if($package->original_price != $package->sale_price)
                                    <div class="text-xs text-gray-400 line-through">
                                        Rp{{ number_format($package->original_price, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($package->validity_days)
                                    <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded">
                                        {{ $package->validity_days }} hari
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium bg-purple-100 text-purple-700 rounded">
                                        Selamanya
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if(strtolower($package->status) == 'published')
                                    <span class="px-2 py-1 text-xs font-bold bg-green-100 text-green-800 rounded">
                                        Published
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-800 rounded">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.packages.results', $package->id) }}" 
                                       class="text-blue-600 hover:text-blue-800 transition-colors"
                                       title="Lihat Hasil Peserta">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.packages.edit', $package->id) }}" 
                                       class="text-amber-600 hover:text-amber-800 transition-colors"
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button @click="deleteModal = true; deleteId = {{ $package->id }}; deleteTitle = '{{ addslashes($package->title) }}'"
                                            class="text-red-600 hover:text-red-800 transition-colors" 
                                            title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <p class="font-medium mb-1">Belum ada paket</p>
                                <p class="text-sm">Klik tombol "Tambah Paket" untuk memulai</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($packages->hasPages())
            <div class="bg-gray-50 border-t border-gray-200 px-6 py-4">
                {{ $packages->links() }}
            </div>
        @endif
    </div>

    <!-- Alpine.js Delete Modal -->
    <div x-show="deleteModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         @click.self="deleteModal = false"
         @keydown.escape.window="deleteModal = false"
         x-cloak
         style="display: none;">
        
        <!-- Backdrop dengan blur -->
        <div class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="deleteModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-90"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-90"
                 class="inline-block align-bottom bg-white rounded-2xl shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full relative z-50"
                 @click.stop>
                
                <!-- Gradient Header -->
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-red-500 via-pink-500 to-red-500"></div>
                
                <div class="p-8">
                    <!-- Icon -->
                    <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gradient-to-br from-red-100 to-red-200 rounded-2xl mb-5 shadow-lg">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    
                    <!-- Content -->
                    <h3 class="text-2xl font-bold text-gray-900 text-center mb-3">Hapus Paket?</h3>
                    <p class="text-sm text-gray-600 text-center mb-2">
                        Anda akan menghapus paket:
                    </p>
                    <p class="text-center mb-6">
                        <span x-text="deleteTitle" class="font-bold text-gray-900 bg-gray-100 px-4 py-2 rounded-lg inline-block"></span>
                    </p>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs text-red-800 font-medium">Tindakan ini tidak dapat dibatalkan. Semua data terkait akan dihapus permanen.</p>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <form :action="'/admin/packages/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button type="button" 
                                    @click="deleteModal = false" 
                                    class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-300 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection