<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        .material-card {
            transition: all 0.3s ease;
        }
        .material-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        /* Tombol Biru/Ungu (Primary) */
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-success-gradient {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        }
        /* Tombol Abu-abu (Grayed out) */
        .btn-secondary-gradient {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }

        /* =============================================== */
        /* !! (BARU) Tambahkan style ini untuk tombol pink !! */
        /* =============================================== */
        .btn-pink-gradient {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            transition: all 0.3s ease;
        }
        .btn-pink-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(240, 147, 251, 0.4);
        }
        /* =============================================== */

        .discount-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    </style>
    @endpush

    <div class="bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 py-8">
            
            <div class="flex items-center space-x-3 mb-6">
                <a href="{{ route('packages.index.public') }}" class="text-gray-600 hover:text-blue-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="text-xl font-semibold truncate text-gray-800">{{ $package->title }}</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="relative">
                        <div class="aspect-video rounded-2xl overflow-hidden shadow-lg bg-gray-200">
                            <img id="main-image" src="{{ asset('storage/'. $package->thumbnail) }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
                        </div>
                        @if($package->discount_percentage > 0)
                        <div class="absolute top-4 left-4">
                            <div class="discount-badge text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">
                                🔥 Hemat {{ $package->discount_percentage }}%
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $package->title }}</h1>
                        <p class="text-lg text-gray-600 mb-6">{{ $package->short_description }}</p>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mb-6">
                            <div class="flex items-center space-x-1"><span class="text-yellow-400">⭐⭐⭐⭐⭐</span> <span class="text-sm text-gray-600">(4.9)</span></div>
                            <div class="text-sm text-gray-500">👥 1,234 siswa terdaftar</div>
                            <div class="text-sm text-gray-500">
                                @if($package->validity_days)
                                    🕒 Akses {{ $package->validity_days }} Hari
                                @else
                                    🕒 Akses Selamanya
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-gray-600">Harga Normal</p>
                                <p class="text-lg text-gray-500 line-through opacity-70">Rp {{ number_format($package->original_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">Harga Promo</p>
                                <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($package->sale_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-700 font-medium">💰 Hemat Rp {{ number_format($package->original_price - $package->sale_price, 0, ',', '.') }} ({{ $package->discount_percentage }}%)</p>
                        </div>
                    </div>

                    <div class="space-y-3">

                        @if($ownershipStatus == 'active')
                            {{-- KASUS 1: Dimiliki dan MASIH AKTIF --}}
                            <a href="{{ route('user.dashboard') }}" 
                               class="w-full py-4 px-6 rounded-xl font-semibold text-lg shadow-lg block text-center"
                               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; color: white !important;"
                               onmouseover="this.style.background='linear-gradient(135deg, #5568d3 0%, #6a4291 100%)'"
                               onmouseout="this.style.background='linear-gradient(135deg, #667eea 0%, #764ba2 100%)'">
                                ✅ Sudah Dimiliki (Buka Paket)
                            </a>

                        @elseif($ownershipStatus == 'expired')
                            {{-- KASUS 2: Dimiliki tapi SUDAH EXPIRED --}}
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="package_id" value="{{ $package->id }}">
                                <button type="submit" 
                                        class="w-full text-white py-4 px-6 rounded-xl font-semibold text-lg shadow-lg 
                                            bg-blue-600 hover:bg-blue-700"> {{-- <-- GANTI DENGAN KELAS INI --}}
                                    🔄 Beli Lagi (Paket Expired)
                                </button>
                            </form>

                        @elseif($isInCart)
                            {{-- KASUS 3: BELUM DIMILIKI, TAPI ADA DI KERANJANG --}}
                            <a href="{{ route('cart.index') }}" 
                               class="block w-full text-center text-white py-4 px-6 rounded-xl font-semibold text-lg shadow-lg 
                                      bg-pink-600 hover:bg-pink-700">
                                🛒 Lihat Keranjang
                            </a>
                        
                        @else
                            {{-- KASUS 4: BELUM DIMILIKI & BELUM DI KERANJANG --}}
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="package_id" value="{{ $package->id }}">
                                <button type="submit" 
                                        class="w-full text-white py-4 px-6 rounded-xl font-semibold text-lg shadow-lg 
                                               bg-blue-600 hover:bg-blue-700">
                                    🛒 Masukkan ke Keranjang
                                </button>
                            </form>
                        @endif

                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">✨ Yang Anda Dapatkan:</h3>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3"><span class="text-green-500">✓</span><span class="text-gray-700">Akses materi ujian premium</span></div>
                            <div class="flex items-center space-x-3"><span class="text-green-500">✓</span><span class="text-gray-700">Tryout online sesuai paket</span></div>
                            <div class="flex items-center space-x-3"><span class="text-green-500">✓</span><span class="text-gray-700">Grup diskusi eksklusif</span></div>
                            <div class="flex items-center space-x-3"><span class="text-green-500">✓</span><span class="text-gray-700">Statistik hasil tryout</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">📋 Deskripsi Detail Paket</h2>
                        <div class="prose max-w-none text-gray-700 leading-relaxed">
                            <p>{!! nl2br(e($package->long_description)) !!}</p>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 sticky top-28">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Materi Ujian</h2>
                            <div class="space-y-4">
                                @forelse($package->exams as $exam)
                                    <div class="material-card bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                                        <div class="flex items-center space-x-3 mb-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                                {{ $loop->iteration }}
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="font-semibold text-gray-800">{{ $exam->title }}</h3>
                                                <p class="text-sm text-gray-500">
                                                    {{ $exam->questions_count ?? $exam->questions->count() }} Soal • {{ $exam->duration }} Menit
                                                </p>
                                            </div>
                                        </div>
                                        
                                        {{-- Breakdown Soal per Mata Pelajaran --}}
                                        @php
                                            $subjectBreakdown = $exam->questions
                                                ->filter(function($question) {
                                                    return $question->subject !== null; // Filter hanya question yang punya subject
                                                })
                                                ->groupBy('subject_id')
                                                ->map(function($questions) {
                                                    return [
                                                        'subject' => $questions->first()->subject,
                                                        'count' => $questions->count()
                                                    ];
                                                });
                                        @endphp
                                        
                                        @if($subjectBreakdown->isNotEmpty())
                                            <div class="pl-15 space-y-1">
                                                @foreach($subjectBreakdown as $data)
                                                    @php
                                                        $subject = $data['subject'];
                                                        $count = $data['count'];
                                                        
                                                        // Tentukan warna badge berdasarkan nama/singkatan
                                                        $badgeClass = 'bg-gray-100 text-gray-800';
                                                        
                                                        // Null check untuk subject properties
                                                        $subjectName = $subject->name ?? '';
                                                        $subjectAbbr = $subject->abbreviation ?? '';
                                                        
                                                        if (stripos($subjectName, 'TIU') !== false || stripos($subjectAbbr, 'TIU') !== false) {
                                                            $badgeClass = 'bg-blue-100 text-blue-800';
                                                        } elseif (stripos($subjectName, 'TWK') !== false || stripos($subjectAbbr, 'TWK') !== false) {
                                                            $badgeClass = 'bg-green-100 text-green-800';
                                                        } elseif (stripos($subjectName, 'TKP') !== false || stripos($subjectAbbr, 'TKP') !== false) {
                                                            $badgeClass = 'bg-yellow-100 text-yellow-800';
                                                        } elseif (stripos($subjectName, 'TEKNIS') !== false || stripos($subjectAbbr, 'TEKNIS') !== false) {
                                                            $badgeClass = 'bg-purple-100 text-purple-800';
                                                        }
                                                    @endphp
                                                    @endphp
                                                    <div class="flex items-center justify-between text-xs">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full font-medium {{ $badgeClass }}">
                                                            {{ $subject->abbreviation ?? $subject->name }}
                                                        </span>
                                                        <span class="text-gray-600">{{ $count }} soal</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Belum ada materi ujian yang ditambahkan ke paket ini.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">🚀 Paket Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($recommendedPackages as $rec)
                        <div class="package-card bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <a href="{{ route('packages.show', $rec->slug) }}" class="block h-40 overflow-hidden">
                                <img src="{{ asset('storage/' . $rec->thumbnail) }}" alt="{{ $rec->title }}" class="w-full h-full object-cover">
                            </a>
                            <div class="p-4">
                                <h3 class="text-md font-bold text-gray-800 mb-2 truncate" title="{{ $rec->title }}">
                                    {{ $rec->title }}
                                </h3>
                                <div class="text-lg font-bold text-blue-600">Rp {{ number_format($rec->sale_price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>