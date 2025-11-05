@extends('admin.layouts.admin')
@section('title', 'Tambah Artikel Baru')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header Halaman & Tombol Kembali --}}
    <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-1">Tambah Artikel Baru</h1>
            <p class="text-gray-600">Buat postingan baru untuk blog</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
            ← Kembali ke Daftar
        </a>
    </div>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
            <strong class="font-bold">Oops! Ada kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Utama - PENTING: enctype wajib ada! --}}
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" id="articleForm">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KOLOM KIRI (LEBAR): KONTEN ARTIKEL --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="p-6 space-y-4">
                        {{-- Judul --}}
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Artikel <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title" 
                                value="{{ old('title') }}" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror" 
                                required
                                placeholder="Masukkan judul artikel"
                            >
                            @error('title') 
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                            @enderror
                        </div>

                        {{-- Cuplikan/Excerpt --}}
                        <div>
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
                                Cuplikan Singkat (Opsional)
                            </label>
                            <textarea 
                                name="excerpt" 
                                id="excerpt" 
                                rows="3" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Ringkasan singkat artikel..."
                            >{{ old('excerpt') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Ringkasan singkat artikel (max 500 karakter).</p>
                        </div>

                        {{-- Isi Konten --}}
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                                Isi Artikel <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                name="content" 
                                id="content" 
                                rows="15" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content') border-red-500 @enderror font-mono text-sm" 
                                required
                                placeholder="Tulis konten artikel di sini..."
                            >{{ old('content') }}</textarea>
                            @error('content') 
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (SEMPIT): PENGATURAN --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Pengaturan</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        {{-- Status --}}
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select 
                                name="status" 
                                id="status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                required
                            >
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>

                        {{-- Thumbnail Upload --}}
                        <div>
                            <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">
                                Gambar Thumbnail
                            </label>
                            <input 
                                type="file" 
                                name="thumbnail" 
                                id="thumbnail" 
                                accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml"
                                class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100
                                    cursor-pointer"
                            >
                            <p class="text-xs text-gray-500 mt-1">Max 2MB. Format: JPG, PNG, GIF, SVG.</p>
                            @error('thumbnail') 
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                            @enderror
                        </div>

                        {{-- Preview Thumbnail --}}
                        <div id="thumbnail-preview" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Preview:</label>
                            <img id="preview-image" src="" alt="Preview" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                            <button type="button" id="remove-image" class="mt-2 text-xs text-red-600 hover:text-red-800">
                                ✕ Hapus gambar
                            </button>
                        </div>
                    </div>
                    
                    {{-- Tombol Simpan --}}
                    <div class="bg-gray-50 p-4 rounded-b-xl">
                        <button 
                            type="submit" 
                            class="w-full bg-blue-600 text-white py-2.5 px-6 rounded-lg hover:bg-blue-700 transition-colors font-medium shadow-sm hover:shadow-md"
                        >
                            💾 Simpan Artikel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
    // Preview gambar saat dipilih
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validasi ukuran file (2MB = 2048KB)
            if (file.size > 2048 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB.');
                this.value = '';
                return;
            }

            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'];
            if (!validTypes.includes(file.type)) {
                alert('Format file tidak valid! Gunakan JPG, PNG, GIF, atau SVG.');
                this.value = '';
                return;
            }

            // Tampilkan preview
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('thumbnail-preview').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // Hapus gambar
    document.getElementById('remove-image').addEventListener('click', function() {
        document.getElementById('thumbnail').value = '';
        document.getElementById('thumbnail-preview').classList.add('hidden');
    });

    // Debug form submission
    document.getElementById('articleForm').addEventListener('submit', function(e) {
        console.log('Form submitted!');
        console.log('Form enctype:', this.enctype);
        console.log('Has file:', document.getElementById('thumbnail').files.length > 0);
    });
</script>
@endpush
@endsection