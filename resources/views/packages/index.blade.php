{{-- (REVISI) Gunakan layout Blade Component --}}
<x-app-layout>

    {{-- (BARU) Panggil Header Anda (dari file home.blade.php) --}}
    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .category-active {
            background: #2563eb; /* bg-blue-600 */
            color: white;
            border-color: #2563eb;
        }
    </style>
    @endpush

    <section class="py-16 bg-gradient-to-br from-blue-50 to-indigo-100">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-4xl mx-auto">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">
                    Paket Belajar <span class="text-blue-600">Bimbel Excellent</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Bimbel Excellent merupakan bimbel belajar terpercaya untuk persiapan tes CPNS dan PPPK dengan metode pembelajaran modern dan mentor berpengalaman.
                </p>
            </div>
        </div>
    </section>

    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-6">
            
            <div class="mb-6">
                <form action="{{ route('packages.index.public') }}" method="GET" class="max-w-md mx-auto">
                    <div class="relative">
                        <input 
                            type="text" 
                            id="searchInput"
                            name="search" {{-- (BARU) Tambahkan name="search" --}}
                            placeholder="Cari paket belajar..." 
                            class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            value="{{ request('search') }}" {{-- (BARU) Tampilkan pencarian lama --}}
                        >
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        {{-- (BARU) Simpan filter kategori saat mencari --}}
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                    </div>
                </form>
            </div>

            <div class="flex flex-wrap justify-center gap-4">
                {{-- Tombol Semua Paket --}}
                <a href="{{ route('packages.index.public', ['search' => request('search')]) }}"
                   class="category-btn px-6 py-2 rounded-full border transition-colors font-medium
                          {{ !request('category') ? 'category-active' : 'border-gray-300 hover:bg-blue-600 hover:text-white' }}">
                    Semua Paket
                </a>
                
                {{-- Loop Kategori dari Controller --}}
                @foreach($categories as $category)
                    <a href="{{ route('packages.index.public', ['category' => $category->slug, 'search' => request('search')]) }}"
                       class="category-btn px-6 py-2 rounded-full border transition-colors font-medium
                              {{ request('category') == $category->slug ? 'category-active' : 'border-gray-300 hover:bg-blue-600 hover:text-white' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            
            <div id="packagesContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                @forelse($packages as $package)
                    <div class="package-card bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                        <a href="{{ route('packages.show', $package->slug) }}" class="block h-52 overflow-hidden">
                            {{-- Gunakan 'thumbnail' dari database --}}
                            <img src="{{ asset('storage/' . $package->thumbnail) }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
                        </a>
                        
                        <div class="p-6">
                            <div class="mb-4">
                                {{-- Tampilkan kategori --}}
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $package->category->name ?? 'Kategori' }}
                                </span>
                            </div>
                            
                            {{-- Judul --}}
                            <h3 class="text-xl font-bold text-gray-800 mb-2 truncate" title="{{ $package->title }}">
                                {{ $package->title }}
                            </h3>
                            {{-- Deskripsi Singkat --}}
                            <p class="text-gray-600 mb-4 h-16">{{ Str::limit($package->short_description, 100) }}</p>
                            
                            <div class="mb-4">
                                {{-- Harga --}}
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="text-lg text-gray-500 line-through">Rp {{ number_format($package->original_price, 0, ',', '.') }}</span>
                                    <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-sm font-semibold">{{ $package->discount_percentage }}% OFF</span>
                                </div>
                                <div class="text-2xl font-bold text-blue-600">Rp {{ number_format($package->sale_price, 0, ',', '.') }}</div>
                                {{-- Masa Berlaku --}}
                                @if($package->validity_days)
                                    <p class="text-gray-500">per {{ $package->validity_days }} hari</p>
                                @else
                                    <p class="text-gray-500">Akses Selamanya</p>
                                @endif
                            </div>
                            
                            {{-- Fitur (Daftar Ujian) --}}
                            <ul class="space-y-2 mb-6 text-sm">
                                @forelse($package->exams->take(3) as $exam) {{-- Batasi 3 ujian --}}
                                    <li class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span class="text-gray-700">{{ $exam->title }}</span>
                                    </li>
                                @empty
                                    <li class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span class="text-gray-700">Materi Belajar Lengkap</span>
                                    </li>
                                @endforelse
                                @if($package->exams->count() > 3)
                                    <li class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span class="text-gray-700">+ {{ $package->exams->count() - 3 }} ujian lainnya</span>
                                    </li>
                                @endif
                            </ul>
                            
                            {{-- Tombol Detail --}}
                            <a href="{{ route('packages.show', $package->slug) }}" class="w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold block">
                                Lihat Detail Paket
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Tampilan jika tidak ada hasil --}}
                    <div class="md:col-span-2 lg:col-span-3 text-center py-12">
                        <div class="text-gray-400 text-6xl mb-4">🔍</div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Paket tidak ditemukan</h3>
                        <p class="text-gray-500">Coba ubah kata kunci pencarian atau filter kategori</g>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $packages->links() }}
            </div>

        </div>
    </section>

    {{-- (BARU) Panggil Footer Anda (dari file home.blade.php) --}}
    @include('partials.home.footer')

</x-app-layout>