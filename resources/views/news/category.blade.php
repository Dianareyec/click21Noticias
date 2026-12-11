@extends('news.layout')

@section('title', $category->name.' | Click 21 Noticias')
@section('meta_description', $category->description ?: 'Noticias e historias de '.$category->name.' en Click 21 Noticias.')

@section('content')
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación"><a href="{{ route('home') }}">Inicio</a><span aria-hidden="true">/</span><span aria-current="page">{{ $category->name }}</span></nav>
        <span class="eyebrow">SECCIÓN LOCAL</span>
        <h1>{{ $category->name }}<span>.</span></h1>
        <p>{{ $category->description ?: 'Historias, noticias y perspectivas de '.$category->name.'.' }}</p>
        <span class="category-count">{{ $articles->total() }} {{ $articles->total() === 1 ? 'historia' : 'historias' }}</span>
    </section>
    <section class="latest-section site-wrap">
        <div class="story-grid story-grid-three">
            @forelse($articles as $card)
                @include('news.partials.article-card', ['card' => $card])
            @empty
                <p class="empty-note">Todavía no hay historias publicadas en esta sección.</p>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
@endsection
