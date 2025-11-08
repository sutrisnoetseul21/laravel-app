<x-app-layout>
    @include('partials.home.header')

    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Article Content Styling */
        .article-content {
            line-height: 1.8;
            color: #1f2937;
        }

        .article-content h1,
        .article-content h2,
        .article-content h3,
        .article-content h4 {
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #111827;
        }

        .article-content h1 { font-size: 2.25rem; }
        .article-content h2 { font-size: 1.875rem; }
        .article-content h3 { font-size: 1.5rem; }
        .article-content h4 { font-size: 1.25rem; }

        .article-content p {
            margin-bottom: 1.25rem;
            text-align: justify;
        }

        .article-content ul,
        .article-content ol {
            margin-left: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .article-content ul li {
            list-style-type: disc;
            margin-bottom: 0.5rem;
        }

        .article-content ol li {
            list-style-type: decimal;
            margin-bottom: 0.5rem;
        }

        .article-content a {
            color: #4f46e5;
            text-decoration: underline;
        }

        .article-content a:hover {
            color: #6366f1;
        }

        .article-content blockquote {
            border-left: 4px solid #6366f1;
            padding-left: 1.5rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #4b5563;
            background: #f3f4f6;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
        }

        .article-content img {
            border-radius: 1rem;
            margin: 2rem auto;
            max-width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .article-content code {
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            color: #be185d;
        }

        .article-content pre {
            background: #1f2937;
            color: #f3f4f6;
            padding: 1.5rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 1.5rem 0;
        }

        .article-content pre code {
            background: transparent;
            color: #f3f4f6;
            padding: 0;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }

        .article-content table th,
        .article-content table td {
            border: 1px solid #e5e7eb;
            padding: 0.75rem;
            text-align: left;
        }

        .article-content table th {
            background: #f9fafb;
            font-weight: 600;
        }

        /* Reading Progress Bar */
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(to right, #6366f1, #8b5cf6, #ec4899);
            z-index: 9999;
            transition: width 0.1s ease-out;
        }

        /* Share buttons animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>
    @endpush

    <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen" 
         x-data="{
             scrollProgress: 0,
             showShareMenu: false,
             copied: false,
             init() {
                 this.$nextTick(() => {
                     window.addEventListener('scroll', () => {
                         const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                         const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                         this.scrollProgress = (winScroll / height) * 100;
                     });
                 });
             },
             copyLink() {
                 navigator.clipboard.writeText(window.location.href);
                 this.copied = true;
                 setTimeout(() => this.copied = false, 2000);
             },
             shareWhatsApp() {
                 window.open('https://wa.me/?text=' + encodeURIComponent('{{ $article->title }} - ' + window.location.href), '_blank');
             },
             shareFacebook() {
                 window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank');
             },
             shareTwitter() {
                 window.open('https://twitter.com/intent/tweet?text=' + encodeURIComponent('{{ $article->title }}') + '&url=' + encodeURIComponent(window.location.href), '_blank');
             }
         }">
        
        <!-- Reading Progress Bar -->
        <div class="reading-progress" :style="'width: ' + scrollProgress + '%'"></div>

        <!-- Main Container -->
        <div class="container mx-auto px-4 py-8 max-w-5xl">
            
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('home') }}#artikel" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 group">
                    <svg class="w-5 h-5 text-indigo-600 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span class="font-semibold text-gray-700 group-hover:text-indigo-600 transition-colors">Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Article Card -->
            <article class="bg-white rounded-3xl shadow-2xl shadow-indigo-100 overflow-hidden border border-indigo-100">
                
                <!-- Featured Image -->
                @if($article->thumbnail)
                    <div class="relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent z-10"></div>
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" 
                             alt="{{ $article->title }}" 
                             class="w-full h-96 object-cover hover:scale-105 transition-transform duration-700">
                        
                        <!-- Floating Category Badge -->
                        <div class="absolute top-6 left-6 z-20">
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/90 backdrop-blur-sm rounded-full text-sm font-bold text-indigo-600 shadow-lg">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                </svg>
                                Artikel & Tips
                            </span>
                        </div>
                    </div>
                @else
                    <!-- Gradient Fallback -->
                    <div class="relative h-96 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="w-32 h-32 text-white/30 relative z-10" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                        </svg>
                    </div>
                @endif

                <!-- Article Content -->
                <div class="p-8 lg:p-12">
                    
                    <!-- Article Header -->
                    <div class="mb-8">
                        <!-- Title -->
                        <h1 class="text-4xl lg:text-5xl font-black text-gray-900 mb-6 leading-tight">
                            {{ $article->title }}
                        </h1>

                        <!-- Meta Information -->
                        <div class="flex flex-wrap items-center gap-6 text-gray-600">
                            <!-- Author -->
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    {{ strtoupper(substr($article->user->name ?? 'Admin', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $article->user->name ?? 'Admin' }}</p>
                                    <p class="text-xs text-gray-500">Penulis</p>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-12 bg-gray-300"></div>

                            <!-- Publish Date -->
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $article->created_at->format('d F Y') }}</p>
                                    <p class="text-xs text-gray-500">Dipublikasikan</p>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-12 bg-gray-300"></div>

                            <!-- Views Count -->
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ number_format($article->views) }}</p>
                                    <p class="text-xs text-gray-500">Views</p>
                                </div>
                            </div>
                        </div>

                        <!-- Excerpt (if available) -->
                        @if($article->excerpt)
                            <div class="mt-6 p-6 bg-gradient-to-r from-indigo-50 to-purple-50 border-l-4 border-indigo-500 rounded-xl">
                                <p class="text-lg text-gray-700 italic leading-relaxed">{{ $article->excerpt }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Divider -->
                    <div class="border-t-2 border-gray-200 my-8"></div>

                    <!-- Article Body -->
                    <div class="article-content text-lg">
                        {!! $article->content !!}
                    </div>

                    <!-- Divider -->
                    <div class="border-t-2 border-gray-200 my-10"></div>

                    <!-- Share Section -->
                    <div class="bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 rounded-2xl p-8">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Bagikan Artikel Ini</h3>
                            <p class="text-gray-600">Bantu teman Anda mendapatkan informasi bermanfaat</p>
                        </div>

                        <div class="flex flex-wrap justify-center gap-4">
                            <!-- WhatsApp -->
                            <button @click="shareWhatsApp()" 
                                    class="flex items-center gap-3 px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"></path>
                                </svg>
                                WhatsApp
                            </button>

                            <!-- Facebook -->
                            <button @click="shareFacebook()" 
                                    class="flex items-center gap-3 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path>
                                </svg>
                                Facebook
                            </button>

                            <!-- Twitter -->
                            <button @click="shareTwitter()" 
                                    class="flex items-center gap-3 px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"></path>
                                </svg>
                                Twitter
                            </button>

                            <!-- Copy Link -->
                            <button @click="copyLink()" 
                                    class="flex items-center gap-3 px-6 py-3 bg-gray-700 hover:bg-gray-800 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Related Articles / CTA -->
            <div class="mt-12 text-center">
                <a href="{{ route('home') }}#artikel" 
                   class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-indigo-300 hover:shadow-indigo-400 transform hover:scale-105 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Baca Artikel Lainnya
                </a>
            </div>

        </div>
    </div>

    @include('partials.home.footer')
</x-app-layout>