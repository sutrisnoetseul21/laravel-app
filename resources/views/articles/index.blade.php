<x-app-layout>
    @include('partials.home.header')

    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Fade in animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .article-item {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .article-item:nth-child(1) { animation-delay: 0.1s; }
        .article-item:nth-child(2) { animation-delay: 0.2s; }
        .article-item:nth-child(3) { animation-delay: 0.3s; }
        .article-item:nth-child(4) { animation-delay: 0.4s; }
        .article-item:nth-child(5) { animation-delay: 0.5s; }
        .article-item:nth-child(6) { animation-delay: 0.6s; }
        .article-item:nth-child(7) { animation-delay: 0.7s; }
        .article-item:nth-child(8) { animation-delay: 0.8s; }
        .article-item:nth-child(9) { animation-delay: 0.9s; }
    </style>
    @endpush

    <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-6xl">
            
            <!-- Page Header -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">Semua Artikel</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Temukan informasi terbaru seputar dunia ASN, tips belajar, dan strategi sukses CPNS</p>
            </div>

            <!-- Articles List -->
            <div class="space-y-6">
                @forelse($articles as $article)
                    <article class="article-item bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                        <div class="flex flex-col lg:flex-row">
                            
                            <!-- Article Image -->
                            <div class="lg:w-80 flex-shrink-0 overflow-hidden">
                                <a href="{{ route('articles.show', $article->slug) }}">
                                    @if($article->thumbnail)
                                        <img src="{{ asset('storage/' . $article->thumbnail) }}" 
                                             alt="{{ $article->title }}" 
                                             class="w-full h-64 lg:h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-64 lg:h-full bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                                            <svg class="w-20 h-20 text-white/50" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </a>
                            </div>

                            <!-- Article Content -->
                            <div class="flex-1 p-6 lg:p-8 flex flex-col justify-between">
                                <!-- Header -->
                                <div>
                                    <!-- Meta Info -->
                                    <div class="flex flex-wrap items-center gap-4 mb-4 text-sm text-gray-600">
                                        <!-- Author -->
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xs">
                                                {{ strtoupper(substr($article->user->name ?? 'A', 0, 1)) }}
                                            </div>
                                            <span class="font-semibold text-gray-800">{{ $article->user->name ?? 'Admin' }}</span>
                                        </div>

                                        <span class="text-gray-400">•</span>

                                        <!-- Date -->
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ $article->created_at->format('d F Y') }}</span>
                                        </div>

                                        <span class="text-gray-400">•</span>

                                        <!-- Views -->
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>{{ number_format($article->views) }} views</span>
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors leading-tight">
                                        <a href="{{ route('articles.show', $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h2>

                                    <!-- Excerpt -->
                                    <p class="text-gray-600 leading-relaxed line-clamp-3">
                                        {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 200) }}
                                    </p>
                                </div>

                                <!-- Footer -->
                                <div class="mt-6 flex items-center justify-between">
                                    <a href="{{ route('articles.show', $article->slug) }}" 
                                       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl font-semibold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                                        <span>Baca Selengkapnya</span>
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </a>

                                    <!-- Category Badge -->
                                    <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-lg">
                                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                        </svg>
                                        <span class="text-sm font-semibold text-indigo-700">Artikel & Tips</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Artikel</h3>
                                <p class="text-gray-600">Artikel akan segera ditambahkan. Silakan kembali lagi nanti.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($articles->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $articles->links() }}
                </div>
            @endif

            <!-- Back to Home Button -->
            <div class="mt-12 text-center">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-2 px-8 py-4 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group border-2 border-gray-100 hover:border-indigo-200">
                    <svg class="w-6 h-6 text-indigo-600 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span class="text-lg font-bold text-gray-700 group-hover:text-indigo-600 transition-colors">Kembali ke Beranda</span>
                </a>
            </div>

        </div>
    </div>

    @include('partials.home.footer')
</x-app-layout>