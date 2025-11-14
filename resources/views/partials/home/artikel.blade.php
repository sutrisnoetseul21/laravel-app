<section id="artikel" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Artikel & Tips</h2>
            <p class="text-xl text-gray-600">Informasi terbaru seputar dunia ASN</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            
            {{-- Loop 3 artikel dari HomeController --}}
            @forelse ($articles as $article)
            <article class="bg-gray-50 rounded-xl overflow-hidden card-hover">
                <a href="{{ route('articles.show', $article->slug) }}">
                    {{-- (REVISI) Logika gambar dari file lama Anda --}}
                    @if ($article->thumbnail)
                        <img class="h-48 w-full object-cover" 
                             src="{{ asset('storage/' . $article->thumbnail) }}" 
                             alt="{{ $article->title }}">
                    @else
                        {{-- Fallback jika tdk ada gambar (style dari versi1.html) --}}
                        <div class="h-48 w-full bg-gradient-to-br from-purple-400 to-purple-600"></div>
                    @endif
                </a>
                
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">
                        <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                    </h3>
                    
                    {{-- Menggunakan 'excerpt' jika ada, atau potong 'content' --}}
                    <p class="text-gray-600 mb-4">
                        {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}
                    </p>
                    
                    <a href="{{ route('articles.show', $article->slug) }}" 
                       class="text-blue-600 font-semibold hover:text-blue-700">
                       Baca Selengkapnya →
                    </a>
                </div>
            </article>
            
            @empty
            <div class="md:col-span-3 text-center py-12">
                <p class="text-gray-500 text-xl">Belum ada artikel yang dipublikasikan.</p>
            </div>
            @endforelse

        </div>

        {{-- Link Lihat Semua Artikel --}}
        @if($articles->count() > 0)
        <div class="text-center mt-12">
            <a href="{{ route('articles.index') }}" 
               class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 hover:shadow-2xl hover:shadow-indigo-300 transform hover:scale-105 transition-all duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Lihat Semua Artikel
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        @endif
    </div>
</section>