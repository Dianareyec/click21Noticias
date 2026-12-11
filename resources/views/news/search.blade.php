@extends('news.layout')

@section('title', $term ? 'Resultados para “'.$term.'” | Click 21 Noticias' : 'Últimas noticias | Click 21 Noticias')
@section('meta_description', 'Explora noticias, historias locales y cultura en Click 21 Noticias.')

@section('content')
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación"><a href="{{ route('home') }}">Inicio</a><span aria-hidden="true">/</span><span aria-current="page">{{ $term ? 'Buscar' : 'Lo último' }}</span></nav>
        <span class="eyebrow">{{ $term ? 'RESULTADOS DE BÚSQUEDA' : 'EL ARCHIVO LOCAL' }}</span>
        <h1>{{ $term ? 'Historias sobre' : 'Lo último' }}@if($term)<span>.</span>@endif</h1>
        @if($term)<p>Resultados para <strong>“{{ $term }}”</strong>.</p>@endif
        <form class="search-form search-form-large" action="{{ route('news.search') }}" method="get" role="search">
            <label class="sr-only" for="results-search">Buscar otra historia</label>
            <input id="results-search" type="search" name="q" value="{{ $term }}" placeholder="¿Qué historia buscas?">
            <button class="search-clear" type="button" data-search-clear aria-label="Limpiar búsqueda" title="Limpiar búsqueda" hidden>@include('components.icon', ['name' => 'x', 'size' => 15])</button>
            <button class="search-submit" type="submit">Buscar @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</button>
        </form>
    </section>
    <section class="latest-section site-wrap">
        <div class="story-grid story-grid-three">
            @forelse($articles as $card)
                @include('news.partials.article-card', ['card' => $card])
            @empty
                <p class="empty-note">No encontramos historias con esos términos. Prueba otra búsqueda.</p>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
@endsection
