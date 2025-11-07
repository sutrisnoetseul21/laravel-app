@extends('layouts.admin')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ showDeleteModal: false, deleteId: null, deleteName: '' }">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Mata Pelajaran</h1>
            <p class="text-gray-600">Kelola mata pelajaran untuk mengorganisir soal (TWK, TIU, TKP, dll)</p>
        </div>
        {{-- Tombol 'Tambah' memanggil modal --}}
        <button onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
            <span>➕</span>
            <span>Tambah Mata Pelajaran</span>
        </button>
    </div>

    {{-- Notifikasi Sukses/Error --}}
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-4 rounded-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-4 rounded-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Wrapper dengan horizontal scroll --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-max">{
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-1">
                            <span>#</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <span>Mata Pelajaran</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            <span>Deskripsi</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            <span>Singkatan</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>
                            <span>Prioritas</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                            <span>Passing Grade</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            <span>Aksi</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100" id="table-body">
                @forelse ($subjects as $index => $subject)
                    <tr class="table-row hover:bg-indigo-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-sm font-bold shadow-md">
                                {{ $index + 1 }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-lg flex items-center justify-center text-white font-bold shadow-md">
                                    {{ substr($subject->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900">{{ $subject->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600 max-w-xs truncate">
                                {{ $subject->description ?? '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-md">
                                {{ $subject->abbreviation ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $priorityColor = match(true) {
                                    $subject->priority <= 3 => 'from-green-500 to-emerald-600',
                                    $subject->priority <= 6 => 'from-blue-500 to-cyan-600',
                                    default => 'from-gray-400 to-gray-500'
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r {{ $priorityColor }} text-white shadow-md">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 9a1 1 0 012 0v4a1 1 0 11-2 0V9zm1-4a1 1 0 100 2 1 1 0 000-2z"></path></svg>
                                {{ $subject->priority ?? 999 }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($subject->passing_grade)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-md">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    {{ $subject->passing_grade }}
                                </span>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- Tombol Edit --}}
                                <button onclick="openEditModal({{ $subject->id }})" class="action-btn bg-gradient-to-r from-blue-500 to-blue-600 text-white p-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-110 shadow-md" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                {{-- Tombol Hapus --}}
                                <button @click="deleteId = {{ $subject->id }}; deleteName = '{{ $subject->name }}'; showDeleteModal = true" class="action-btn bg-gradient-to-r from-red-500 to-red-600 text-white p-2 rounded-lg hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-110 shadow-md" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-20 h-20 flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                                <p class="text-gray-500 font-semibold mb-1">Tidak ada data mata pelajaran.</p>
                                <p class="text-gray-400 text-sm">Klik tombol "Tambah Mata Pelajaran" untuk memulai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

{{-- =================================== --}}
{{-- === SEMUA MODAL DITARUH DI SINI === --}}
{{-- =================================== --}}

{{-- Modal Delete --}}
@include('admin.subjects._modal-delete')

{{-- Modal Tambah --}}
<div id="add-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
    <div id="add-modal-content" class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl transform transition-all duration-200 scale-95 opacity-0 relative z-10">
        <!-- Header dengan Gradient Icon -->
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-br from-blue-100 to-indigo-200 rounded-xl p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Tambah Mata Pelajaran</h3>
            </div>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="add-form" action="{{ route('admin.subjects.store') }}" method="POST" onsubmit="submitAddForm(event)">
            @csrf
            <div class="mb-4">
                <label for="add_name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Nama Mata Pelajaran <span class="text-red-500">*</span>
                </label>
                <input type="text" id="add_name" name="name" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Mis: Tes Wawasan Kebangsaan">
                <div id="add_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_description" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                    Deskripsi (Opsional)
                </label>
                <textarea id="add_description" name="description" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Deskripsi singkat tentang mata pelajaran ini"></textarea>
                <div id="add_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_abbreviation" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    Singkatan (Opsional)
                </label>
                <input type="text" id="add_abbreviation" name="abbreviation" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Mis: TWK">
                <div id="add_abbreviation_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="add_priority" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    Prioritas Urutan
                </label>
                <input type="number" id="add_priority" name="priority" value="999" min="1" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Mis: 1">
                <small class="text-gray-500 text-xs">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
                <div id="add_priority_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-6">
                <label for="add_passing_grade" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Passing Grade (Opsional)
                </label>
                <input type="number" id="add_passing_grade" name="passing_grade" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Mis: 65">
                <div id="add_passing_grade_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeAddModal()" class="flex-1 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-2.5 px-4 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all font-semibold transform hover:scale-105">
                    Batal
                </button>
                <button type="submit" id="add-submit-btn" class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-2.5 px-4 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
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
                <h3 class="text-xl font-bold bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">Edit Mata Pelajaran</h3>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Nama Mata Pelajaran <span class="text-red-500">*</span>
                </label>
                <input type="text" id="edit_name" name="name" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                <div id="edit_name_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_description" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                    Deskripsi (Opsional)
                </label>
                <textarea id="edit_description" name="description" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"></textarea>
                <div id="edit_description_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_abbreviation" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    Singkatan (Opsional)
                </label>
                <input type="text" id="edit_abbreviation" name="abbreviation" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                <div id="edit_abbreviation_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-4">
                <label for="edit_priority" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    Prioritas Urutan
                </label>
                <input type="number" id="edit_priority" name="priority" min="1" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                <small class="text-gray-500 text-xs">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
                <div id="edit_priority_error" class="text-red-500 text-sm mt-1"></div>
            </div>
            <div class="mb-6">
                <label for="edit_passing_grade" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Passing Grade (Opsional)
                </label>
                <input type="number" id="edit_passing_grade" name="passing_grade" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                <div id="edit_passing_grade_error" class="text-red-500 text-sm mt-1"></div>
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

<style>
    [x-cloak] { display: none !important; }
</style>

</div>
@endsection

@push('scripts')
{{-- =================================== --}}
{{-- === SEMUA JAVASCRIPT DI SINI === --}}
{{-- =================================== --}}

{{-- === SCRIPT MODAL TAMBAH (ADD) === --}}
<script>
    function openAddModal() {
        const addModal = document.getElementById('add-modal');
        const addForm = document.getElementById('add-form');
        // Bersihkan error
        document.getElementById('add_name_error').textContent = '';
        document.getElementById('add_description_error').textContent = '';
        document.getElementById('add_abbreviation_error').textContent = '';
        document.getElementById('add_priority_error').textContent = '';
        document.getElementById('add_passing_grade_error').textContent = '';

        addForm.reset();
        addModal.classList.remove('hidden');
        // Animasi
        const content = document.getElementById('add-modal-content');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeAddModal() {
        const addModal = document.getElementById('add-modal');
        const content = document.getElementById('add-modal-content');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { addModal.classList.add('hidden'); }, 150);
    }

    async function submitAddForm(event) {
        event.preventDefault();
        // Bersihkan error
        document.getElementById('add_name_error').textContent = '';
        document.getElementById('add_description_error').textContent = '';
        document.getElementById('add_abbreviation_error').textContent = '';
        document.getElementById('add_priority_error').textContent = '';
        document.getElementById('add_passing_grade_error').textContent = '';

        const addForm = document.getElementById('add-form');
        const submitButton = document.getElementById('add-submit-btn');
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(addForm.action, {
                method: 'POST',
                body: new FormData(addForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) { // Error 422 Validasi
                if (data.errors) {
                    if (data.errors.name) document.getElementById('add_name_error').textContent = data.errors.name[0];
                    if (data.errors.description) document.getElementById('add_description_error').textContent = data.errors.description[0];
                    if (data.errors.abbreviation) document.getElementById('add_abbreviation_error').textContent = data.errors.abbreviation[0];
                    if (data.errors.priority) document.getElementById('add_priority_error').textContent = data.errors.priority[0];
                    if (data.errors.passing_grade) document.getElementById('add_passing_grade_error').textContent = data.errors.passing_grade[0];
                }
            } else { // Sukses 200
                closeAddModal();
                location.reload();
            }
        } catch (error) { console.error('Error:', error); } 
        finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Simpan';
        }
    }
</script>

{{-- === SCRIPT MODAL EDIT === --}}
<script>
    async function openEditModal(id) {
        // Ambil elemen
        const editModal = document.getElementById('edit-modal');
        const editForm = document.getElementById('edit-form');
        const editModalContent = document.getElementById('edit-modal-content');
        // Bersihkan error
        document.getElementById('edit_name_error').textContent = '';
        document.getElementById('edit_description_error').textContent = '';
        document.getElementById('edit_abbreviation_error').textContent = '';
        document.getElementById('edit_priority_error').textContent = '';
        document.getElementById('edit_passing_grade_error').textContent = '';
        editForm.reset();

        try {
            // 1. Ambil data dari server
            const editUrl = `{{ url('admin/subjects') }}/${id}/edit`;
            const response = await fetch(editUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Data tidak ditemukan.');
            
            const subject = await response.json();

            // 2. Isi form dengan data
            document.getElementById('edit_name').value = subject.name;
            document.getElementById('edit_description').value = subject.description || '';
            document.getElementById('edit_abbreviation').value = subject.abbreviation || '';
            document.getElementById('edit_priority').value = subject.priority || 999;
            document.getElementById('edit_passing_grade').value = subject.passing_grade || '';

            // 3. Set action form untuk update
            const updateUrl = `{{ url('admin/subjects') }}/${id}`;
            editForm.action = updateUrl;

            // 4. Tampilkan modal
            editModal.classList.remove('hidden');
            setTimeout(() => {
                editModalContent.classList.remove('scale-95', 'opacity-0');
                editModalContent.classList.add('scale-100', 'opacity-100');
            }, 10);

        } catch (error) {
            console.error('Gagal memuat data:', error);
            alert('Gagal memuat data. Silakan coba lagi.');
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
        document.getElementById('edit_abbreviation_error').textContent = '';
        document.getElementById('edit_priority_error').textContent = '';
        document.getElementById('edit_passing_grade_error').textContent = '';
        
        const editForm = document.getElementById('edit-form');
        const editSubmitBtn = document.getElementById('edit-submit-btn');
        editSubmitBtn.disabled = true;
        editSubmitBtn.textContent = 'Menyimpan...';

        try {
            const response = await fetch(editForm.action, {
                method: 'POST', 
                body: new FormData(editForm),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) { // Error 422 Validasi
                if (data.errors) {
                    if (data.errors.name) document.getElementById('edit_name_error').textContent = data.errors.name[0];
                    if (data.errors.description) document.getElementById('edit_description_error').textContent = data.errors.description[0];
                    if (data.errors.abbreviation) document.getElementById('edit_abbreviation_error').textContent = data.errors.abbreviation[0];
                    if (data.errors.priority) document.getElementById('edit_priority_error').textContent = data.errors.priority[0];
                    if (data.errors.passing_grade) document.getElementById('edit_passing_grade_error').textContent = data.errors.passing_grade[0];
                }
            } else { // Sukses 200
                closeEditModal();
                location.reload();
            }
        } catch (error) { console.error('Error:', error); } 
        finally {
            editSubmitBtn.disabled = false;
            editSubmitBtn.textContent = 'Update';
        }
    }
</script>

{{-- === EVENT LISTENER PENUTUP (UNTUK 2 MODAL: ADD & EDIT) === --}}
<script>
    window.addEventListener('click', function(event) {
        const addModalEl = document.getElementById('add-modal');
        const editModalEl = document.getElementById('edit-modal');

        if (event.target === addModalEl) closeAddModal();
        if (event.target === editModalEl) closeEditModal();
    });
</script>
@endpush