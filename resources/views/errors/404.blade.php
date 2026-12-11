@extends('news.layout')

@section('title', 'Página no encontrada (404) — Click 21 Noticias')

@section('content')
    <section class="error-page site-wrap">
        <div class="error-sheet">
            <span class="eyebrow">EDICIÓN EXTRAVIADA · ERROR 404</span>
            <h1>Esta página no salió<br><em>en la edición de hoy.</em></h1>
            <p>Es posible que la noticia haya cambiado de dirección, que el enlace esté incompleto o que esta sección ya no exista.</p>

            <form class="search-form search-form-large error-search" action="{{ route('news.search') }}" method="get" role="search">
                <label class="sr-only" for="error-search">Buscar noticias</label>
                <input id="error-search" type="search" name="q" placeholder="Buscar una historia en Click 21…">
                <button class="search-clear" type="button" data-search-clear aria-label="Limpiar búsqueda" title="Limpiar búsqueda" hidden>@include('components.icon', ['name' => 'x', 'size' => 15])</button>
                <button class="search-submit" type="submit">Buscar @include('components.icon', ['name' => 'search', 'size' => 16])</button>
            </form>

            <div class="error-actions">
                <a class="button button-red" href="{{ route('home') }}">
                    Volver a la portada @include('components.icon', ['name' => 'arrow-right', 'size' => 15])
                </a>
                <a class="button button-outline" href="{{ route('news.search') }}">
                    Ver lo último
                </a>
            </div>
        </div>
    </section>
@endsection
