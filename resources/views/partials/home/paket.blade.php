<section id="paket" class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Paket Belajar</h2>
            <p class="text-xl text-gray-600">Pilih paket yang sesuai dengan kebutuhan belajar Anda</p>
        </div>
        
        <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-8 mb-12">

            {{-- Loop 3 paket dari HomeController --}}
            @forelse ($packages as $package)
            <div class="package-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48">
                    {{-- (REVISI) Logika gambar dari file lama Anda --}}
                    @if ($package->thumbnail)
                        <img src="{{ asset('storage/' . $package->thumbnail) }}" 
                             alt="{{ $package->title }}" 
                             class="w-full h-full object-cover">
                    @else
                        {{-- Fallback (placeholder gradient biru) --}}
                        <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <span class="text-white text-3xl opacity-50">📚</span>
                        </div>
                    @endif
                    
                    {{-- Badge (Contoh: "Populer") --}}
                    {{-- Anda bisa ganti 'is_popular' dgn nama kolom di DB Anda --}}
                    @if($package->is_popular ?? false)
                    <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Populer
                    </div>
                    @endif
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $package->title }}</h3>
                    
                    <p class="text-gray-600 text-sm mb-4">
                        {{ $package->short_description ?? 'Deskripsi paket belum tersedia.' }}
                    </p>

                    <div class="mb-4">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($package->sale_price, 0, ',', '.') }}</span>
                            @if($package->original_price > $package->sale_price)
                            <span class="text-lg text-gray-500 line-through">Rp {{ number_format($package->original_price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        
                        @if($package->discount_percentage > 0)
                        <div class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold inline-block">
                            Diskon {{ $package->discount_percentage }}% • Hemat Rp {{ number_format($package->original_price - $package->sale_price, 0, ',', '.') }}
                        </div>
                        @endif
                    </div>

                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-800 mb-3">Materi yang Didapat:</h4>
                        <div class="space-y-2 text-sm">
                            @if(is_array($package->features ?? null))
                                @foreach (array_slice($package->features, 0, 5) as $feature) {{-- Batasi 5 fitur --}}
                                <div class="flex items-center space-x-2">
                                    <span class="text-green-600">✓</span>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </div>
                                @endforeach
                            @else
                                <div class="flex items-center space-x-2">
                                    <span class="text-gray-500">✓</span>
                                    <span class="text-gray-500 italic">Fitur utama paket</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('packages.show', $package->slug) }}" class="w-full block text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        Pilih Paket
                    </a>
                </div>
            </div>
            @empty
            <div class="lg:col-span-3 md:col-span-2 text-center py-12">
                <p class="text-gray-500 text-xl">Belum ada paket belajar yang tersedia saat ini.</p>
            </div>
            @endforelse
            
        </div>
        
        <div class="text-center">
            <a href="{{ route('packages.index.public') }}" class="bg-gray-800 text-white px-8 py-3 rounded-lg hover:bg-gray-900 transition-colors font-semibold">
                Lihat Semua Paket →
            </a>
        </div>
    </div>
</section>