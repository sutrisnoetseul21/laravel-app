@extends('layouts.admin')
@section('title', 'Edit Paket Belajar')

@push('styles')
<style>
    /* Style untuk preview gambar */
    .image-preview img { max-height: 100px; }
    .existing-image img { max-height: 80px; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Edit Paket: {{ $package->title }}</h1>
        <a href="{{ route('admin.packages.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali</a>
    </div>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert">
            <p class="font-bold">Terjadi Kesalahan:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

     <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-6">
                {{-- Informasi Dasar (Blue Box) --}}
                 <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                      <h4 class="text-lg font-semibold text-blue-800 mb-3">📋 Informasi Dasar</h4>
                      
                      {{-- Grid Judul & Kategori --}}
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                           <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Paket <span class="text-red-500">*</span></label>
                                <input type="text" id="title" name="title" value="{{ old('title', $package->title) }}" required 
                                       class="w-full px-3 py-2 border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                           </div>
                           <div>
                                <label for="package_category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                                <select id="package_category_id" name="package_category_id" required 
                                        class="w-full px-3 py-2 border {{ $errors->has('package_category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $cat) 
                                        <option value="{{ $cat->id }}" {{ old('package_category_id', $package->package_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('package_category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                           </div>
                      </div>

                      {{-- Template Ujian --}}
                       {{-- TAMBAHKAN BLOK INI --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Pilih Ujian (Boleh lebih dari satu)
                        </label>
                        <div class="max-h-60 overflow-y-auto rounded-xl border border-gray-300 p-4 space-y-3 bg-white">
                            @forelse($exams as $exam)
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="checkbox" name="exams[]" value="{{ $exam->id }}"
                                        class="form-checkbox h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                        
                                        {{-- (BENAR) Ini adalah baris yang TEPAT untuk edit.blade.php --}}
                                        {{ in_array($exam->id, old('exams', $attachedExamIds ?? [])) ? 'checked' : '' }}
                                    >
                                    <span class="text-sm text-gray-800">{{ $exam->title }} ({{ $exam->questions_count ?? $exam->questions->count() }} Soal)</span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada template ujian. Silakan buat di Manajemen Ujian.</p>
                            @endforelse
                        </div>
                    </div>

                      {{-- Deskripsi Singkat --}}
                      <div class="mb-4">
                           <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                           <textarea id="short_description" name="short_description" rows="2" class="w-full px-3 py-2 border {{ $errors->has('short_description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ...">{{ old('short_description', $package->short_description) }}</textarea>
                           @error('short_description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                      </div>
                      
                      {{-- Deskripsi Panjang --}}
                      <div class="mb-4">
                           <label for="long_description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Panjang</label>
                           <textarea id="long_description" name="long_description" rows="4" class="w-full px-3 py-2 border {{ $errors->has('long_description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ...">{{ old('long_description', $package->long_description) }}</textarea>
                           @error('long_description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                      </div>

                      {{-- Status & Validity --}}
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                           <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                <select id="status" name="status" required class="w-full px-3 py-2 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ...">
                                    <option value="Draft" {{ old('status', $package->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Published" {{ old('status', $package->status) == 'Published' ? 'selected' : '' }}>Published</option>
                                </select>
                                @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                           </div>
                           <div>
                                <label for="validity_days" class="block text-sm font-medium text-gray-700 mb-1">Masa Berlaku (Hari)</label>
                                <input type="number" id="validity_days" name="validity_days" value="{{ old('validity_days', $package->validity_days) }}" min="1" class="w-full px-3 py-2 border {{ $errors->has('validity_days') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ..." placeholder="Kosongkan jika selamanya">
                                @error('validity_days')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                           </div>
                      </div>
                 </div>

                {{-- Informasi Harga (Green Box) --}}
                <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                     <h4 class="text-lg font-semibold text-green-800 mb-3">💰 Informasi Harga</h4>
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                          <div>
                               <label for="original_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Asli (Rp) <span class="text-red-500">*</span></label>
                               <input type="number" id="original_price" name="original_price" value="{{ old('original_price', $package->original_price) }}" min="0" required class="w-full px-3 py-2 border {{ $errors->has('original_price') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ...">
                               @error('original_price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                          </div>
                          <div>
                               <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                               <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', $package->sale_price) }}" min="0" required class="w-full px-3 py-2 border {{ $errors->has('sale_price') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm ...">
                               @error('sale_price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                          </div>
                     </div>
                </div>

                {{-- Gambar Paket (Purple Box) --}}
                <div class="p-4 bg-purple-50 rounded-lg border border-purple-200">
                    <h4 class="text-lg font-semibold text-purple-800 mb-3">🖼️ Gambar Paket (Thumbnail)</h4>
                    <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar</label>
                     @if ($package->thumbnail)
                        <div id="existing_thumbnail" class="mt-1 mb-2 flex items-center space-x-4 existing-image">
                            <div class="flex-shrink-0">
                                <p class="mb-1 text-xs text-gray-500">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $package->thumbnail) }}" alt="Thumbnail" class="border border-gray-300 p-1 rounded max-w-[80px] h-auto">
                            </div>
                            <div class="flex items-center">
                                <input class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" type="checkbox" name="remove_thumbnail" id="remove_thumbnail" value="1">
                                <label class="ml-2 text-sm text-red-600" for="remove_thumbnail">Hapus gambar ini</label>
                            </div>
                        </div>
                     @endif
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewImage(this, 'thumbnail_preview')" 
                           class="w-full px-3 py-2 border {{ $errors->has('thumbnail') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    <small class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maks 2MB. Kosongkan jika tidak ingin mengubah.</small>
                    @error('thumbnail')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="thumbnail_preview" class="mt-2 hidden image-preview"><img class="max-w-[100px] h-auto rounded border" alt="Preview Baru"></div>
                </div>
            </div> {{-- end p-6 --}}
            
            {{-- Tombol Aksi --}}
            <div class="px-6 py-4 bg-gray-50 border-t flex items-center space-x-3">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"> Update Paket </button>
                <a href="{{ route('admin.packages.index') }}" class="bg-gray-200 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium"> Batal </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script Preview Gambar untuk halaman edit --}}
<script>
    function previewImage(input, previewId) {
        const previewContainer = document.getElementById(previewId);
        const previewImg = previewContainer ? previewContainer.querySelector('img') : null;
        if (!previewContainer || !previewImg) return;
        const existingImageEl = document.getElementById('existing_thumbnail'); // ID spesifik untuk gambar lama

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
                if(existingImageEl) existingImageEl.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            previewImg.src = '';
            previewContainer.classList.add('hidden');
            if(existingImageEl) existingImageEl.style.display = '';
        }
    }

    // Listener ke checkbox hapus
    const removeCheckbox = document.getElementById('remove_thumbnail');
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function() {
            const existingImageEl = document.getElementById('existing_thumbnail');
            const fileInput = document.getElementById('thumbnail');
            const previewContainer = document.getElementById('thumbnail_preview');

            if (existingImageEl) {
                existingImageEl.style.display = this.checked ? 'none' : '';
            }
             if(this.checked) {
                 if(fileInput) fileInput.value = '';
                 if(previewContainer) {
                     previewContainer.classList.add('hidden');
                     const previewImg = previewContainer.querySelector('img');
                     if(previewImg) previewImg.src = '';
                 }
             }
        });
    }
</script>
@endpush