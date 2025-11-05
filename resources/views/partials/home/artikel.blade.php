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
                    
                    {{-- Menggunakan 'excerpt' jika ada, atau potong 'body' --}}
                    <p class="text-gray-600 mb-4">
                        {{ $article->excerpt ?? Str::limit(strip_tags($article->body), 100) }}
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
    </div>
</section>