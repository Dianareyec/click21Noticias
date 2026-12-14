@extends('news.layout')

@section('title', 'Dinámicas y concursos | Click 21 Noticias')
@section('meta_description', 'Participa en las dinámicas y rifas de negocios locales con Click 21 Noticias.')

@section('content')
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Concursos</span>
        </nav>
        <span class="eyebrow">DINÁMICAS CON NEGOCIOS LOCALES</span>
        <h1>Concursos y dinámicas<span>.</span></h1>
        <p>Regístrate para participar por premios de negocios locales que colaboran con nuestra comunidad en Click 21.</p>
    </section>

    <section class="latest-section site-wrap">
        <div class="contest-grid">
            @forelse($contests as $contest)
                <article class="contest-card" data-reveal="up">
                    <a class="contest-card-media" href="{{ route('contests.show', $contest->slug) }}">
                        @if($contest->image_url)
                            <img src="{{ $contest->image_url }}" alt="{{ $contest->title }}" loading="lazy">
                        @else
                            <span class="image-placeholder" aria-hidden="true">C21</span>
                        @endif
                        <span class="contest-status-badge {{ $contest->isOpenForRegistration() ? 'is-open' : '' }}">{{ $contest->statusLabel() }}</span>
                    </a>
                    <div class="contest-card-body">
                        <span class="eyebrow">{{ $contest->sponsor_name }}</span>
                        <h2><a href="{{ route('contests.show', $contest->slug) }}">{{ $contest->title }}</a></h2>
                        <p class="contest-prize"><strong>Premio:</strong> {{ $contest->prize }}</p>
                        <div class="contest-card-meta">
                            <span>{{ $contest->entries_count }} {{ $contest->entries_count === 1 ? 'registro' : 'registros' }}{{ $contest->max_entries ? ' / '.$contest->max_entries : '' }}</span>
                            @if($contest->ends_at)
                                <span>Cierra {{ $contest->ends_at->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <a class="read-link" href="{{ route('contests.show', $contest->slug) }}">
                            {{ $contest->isOpenForRegistration() ? 'Registrarme ahora' : 'Ver detalles' }} @include('components.icon', ['name' => 'arrow-right', 'size' => 15])
                        </a>
                    </div>
                </article>
            @empty
                <p class="empty-note">Muy pronto lanzaremos nuevas dinámicas con negocios locales. ¡Mantente pendiente!</p>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $contests->links() }}</div>
    </section>
@endsection
