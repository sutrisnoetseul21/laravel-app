@extends('layouts.app')

@section('title', 'Semua Artikel')

@section('content')
<div class="container py-5">
    <div class="section-title">
        <h2>Semua Artikel</h2>
        <p class="text-muted">Temukan berita dan pengetahuan terbaru dari kami.</p>
    </div>

    <div class="row">
        @forelse ($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    @if ($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" class="card-img-top" alt="{{ $article->title }}">
                    @else
                        <img src="https://placehold.co/400x250/EFEFEF/AAAAAA?text=No+Image" class="card-img-top" alt="No Image">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ route('articles.show', $article->slug) }}" class="text-dark text-decoration-none">
                                {{ $article->title }}
                            </a>
                        </h5>
                        <p class="card-text text-muted small mb-3">
                            Oleh {{ $article->user->name ?? 'Admin Excellent' }} | {{ $article->created_at->format('d F Y') }}
                        </p>

                        <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-primary mt-auto">
                            Baca Selengkapnya <i class="bi bi-arrow-right-short"></i>
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">Belum ada artikel untuk ditampilkan.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection