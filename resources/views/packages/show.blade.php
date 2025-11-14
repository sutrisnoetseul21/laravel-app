<x-app-layout>

    @include('partials.home.header')

    <div class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            {{-- Breadcrumb Navigation --}}
            <div class="flex items-center space-x-3 mb-8">
                <a href="{{ route('packages.index.public') }}" class="inline-flex items-center text-gray-600 hover:text-indigo-600 transition-colors duration-200 group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span class="font-medium">Kembali ke Paket</span>
                </a>
                <span class="text-gray-400">/</span>
                <h1 class="text-lg font-semibold text-gray-800 truncate">{{ $package->title }}</h1>
            </div>

            {{-- Main Content Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Left Column: Image & Details --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- Package Image --}}
                    <div class="relative group">
                        <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-gray-200 to-gray-300 border-4 border-white">
                            <img src="{{ asset('storage/'. $package->thumbnail) }}" alt="{{ $package->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        @if($package->discount_percentage > 0)
                        <div class="absolute top-6 left-6 animate-bounce">
                            <div class="bg-gradient-to-r from-pink-500 to-red-500 text-white px-6 py-3 rounded-2xl font-bold text-lg shadow-2xl flex items-center gap-2">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                </svg>
                                Hemat {{ $package->discount_percentage }}%
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Package Title & Info --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h1 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-4">
                            {{ $package->title }}
                        </h1>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">{{ $package->short_description }}</p>
                        
                        {{-- Stats --}}
                        <div class="flex flex-wrap items-center gap-6 mb-6">
                            <div class="flex items-center gap-2">
                                <div class="flex">
                                    @for($i = 0; $i < 5; $i++)
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-sm font-semibold text-gray-700">(4.9)</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span class="text-sm font-medium">1,234 siswa</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm font-medium">
                                    @if($package->validity_days)
                                        Akses {{ $package->validity_days }} Hari
                                    @else
                                        Akses Selamanya
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Deskripsi Detail Paket</h2>
                        </div>
                        <div class="prose max-w-none text-gray-700 leading-relaxed">
                            <p class="whitespace-pre-line">{!! nl2br(e($package->long_description)) !!}</p>
                        </div>
                    </div>

                    {{-- Materi Ujian (Mobile) --}}
                    <div class="lg:hidden bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Materi Ujian</h2>
                        </div>
                        @include('packages.partials.exam-list', ['exams' => $package->exams])
                    </div>
                </div>

                {{-- Right Column: Pricing & Actions --}}
                <div class="lg:col-span-1 space-y-6">
                    
                    {{-- Pricing Card --}}
                    <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8 sticky top-24">
                        <div class="mb-6">
                            <p class="text-sm text-gray-500 mb-2">Harga Normal</p>
                            <p class="text-2xl text-gray-400 line-through font-semibold">
                                Rp {{ number_format($package->original_price, 0, ',', '.') }}
                            </p>
                        </div>
                        
                        <div class="mb-6">
                            <p class="text-sm font-semibold text-indigo-600 mb-2">Harga Promo Hari Ini</p>
                            <p class="text-5xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                Rp {{ number_format($package->sale_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-4 mb-6 border border-green-200">
                            <div class="flex items-center gap-2">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-bold text-green-800">
                                        Hemat Rp {{ number_format($package->original_price - $package->sale_price, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-green-600">Diskon {{ $package->discount_percentage }}%</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            @if($ownershipStatus == 'active')
                                {{-- KASUS 1: Dimiliki dan MASIH AKTIF --}}
                                <a href="{{ route('user.dashboard') }}" 
                                   class="block w-full text-center bg-gradient-to-r from-green-500 to-emerald-500 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-lg hover:from-green-600 hover:to-emerald-600 transition-all duration-300 hover:shadow-xl transform hover:scale-105">
                                    <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Sudah Dimiliki - Buka Paket
                                </a>

                            @elseif($ownershipStatus == 'expired')
                                {{-- KASUS 2: Dimiliki tapi SUDAH EXPIRED --}}
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="package_id" value="{{ $package->id }}">
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 hover:shadow-xl transform hover:scale-105">
                                        <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        Beli Lagi (Paket Expired)
                                    </button>
                                </form>

                            @elseif($isInCart)
                                {{-- KASUS 3: BELUM DIMILIKI, TAPI ADA DI KERANJANG --}}
                                <a href="{{ route('cart.index') }}" 
                                   class="block w-full text-center bg-gradient-to-r from-pink-500 to-rose-500 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-lg hover:from-pink-600 hover:to-rose-600 transition-all duration-300 hover:shadow-xl transform hover:scale-105">
                                    <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Lihat Keranjang
                                </a>
                            
                            @else
                                {{-- KASUS 4: BELUM DIMILIKI & BELUM DI KERANJANG --}}
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="package_id" value="{{ $package->id }}">
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 hover:shadow-xl transform hover:scale-105">
                                        <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        Masukkan ke Keranjang
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-xs text-gray-500 text-center flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Pembayaran aman & terpercaya
                            </p>
                        </div>
                    </div>

                    {{-- Materi Ujian (Desktop) --}}
                    <div class="hidden lg:block bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Materi Ujian</h2>
                        </div>
                        @include('packages.partials.exam-list', ['exams' => $package->exams])
                    </div>
                </div>
            </div>

            {{-- Recommended Packages --}}
            <div class="mt-12">
                <div class="flex items-center justify-center mb-8">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">Paket Lainnya</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($recommendedPackages as $rec)
                        <a href="{{ route('packages.show', $rec->slug) }}" class="group block bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-gray-100">
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ asset('storage/' . $rec->thumbnail) }}" alt="{{ $rec->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                    {{ $rec->title }}
                                </h3>
                                <div class="flex items-center justify-between">
                                    <div>
                                        @if($rec->original_price > $rec->sale_price)
                                            <p class="text-sm text-gray-400 line-through">Rp {{ number_format($rec->original_price, 0, ',', '.') }}</p>
                                        @endif
                                        <p class="text-2xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                            Rp {{ number_format($rec->sale_price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>