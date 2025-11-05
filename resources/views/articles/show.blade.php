@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="mb-3 fw-bold">{{ $article->title }}</h1>
            
            <p class="text-muted">
                Oleh {{ $article->user->name ?? 'Admin' }} | Dipublikasikan pada {{ $article->created_at->format('d F Y') }}
            </p>
            
            @if ($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="img-fluid rounded mb-4" alt="{{ $article->title }}">
            @endif

            <article class="fs-5 lh-lg">
                {!! $article->body !!}
            </article>
        </div>
    </div>
</div>
@endsection
