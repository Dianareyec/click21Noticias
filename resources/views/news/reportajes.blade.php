@extends('news.layout')

@section('title', 'Reportajes | Click 21 Noticias')
@section('meta_description', 'Crónicas especiales y reportajes en video digital sobre nuestra comunidad en Click 21 Noticias.')

@section('content')
    <div class="film-countdown" data-film-countdown role="status" aria-live="polite" aria-label="Preparando reportajes en video">
        <div class="film-crosshair" aria-hidden="true"></div>
        <div class="film-top-bar">
            <span class="film-rec-badge"><i aria-hidden="true"></i> REC · CLICK 21</span>
            <span class="film-reel-code">EDICIÓN AUDIOVISUAL</span>
        </div>
        <div class="film-leader">
            <svg class="film-leader-svg" viewBox="0 0 160 160" aria-hidden="true">
                <circle class="film-ring-outer" cx="80" cy="80" r="72" />
                <circle class="film-ring-inner" cx="80" cy="80" r="56" />
                <circle class="film-ring-sweep" cx="80" cy="80" r="64" data-film-sweep />
            </svg>
            <span class="film-number" data-film-number>3</span>
        </div>
        <div class="film-bottom-bar">
            <span class="film-status-text" data-film-status>Cargando señal y videos…</span>
            <button class="film-skip-btn" type="button" data-film-skip>Saltar conteo</button>
        </div>
    </div>

    <div class="reportajes-stage" data-reportajes-stage>
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Reportajes</span>
        </nav>
        <span class="eyebrow">CRÓNICAS Y VIDEO DIGITAL</span>
        <h1>Reportajes<span>.</span></h1>
        <p>Historias a fondo que combinan crónica escrita y video digital directo desde las calles de nuestra comunidad.</p>
        <span class="category-count">{{ $articles->total() }} {{ $articles->total() === 1 ? 'reportaje publicado' : 'reportajes publicados' }}</span>
    </section>

    <section class="latest-section site-wrap">
        @if($articles->isEmpty())
            <p class="empty-note">Aún no hay reportajes publicados. Muy pronto compartiremos nuevas crónicas y videos.</p>
        @else
            @php
                $spotlight = $articles->first();
                $rest = $articles->slice(1);
            @endphp

            @if($articles->currentPage() === 1 && $spotlight)
                <article class="reportajes-spotlight" data-reveal="up">
                    <div class="reportajes-spotlight-media">
                        @include('news.partials.reportaje-media', ['item' => $spotlight])
                    </div>
                    <div class="reportajes-spotlight-copy">
                        <div class="story-kicker">
                            <span class="featured-label">{{ $spotlight->hasVideo() ? 'VIDEO DESTACADO' : 'CRÓNICA DESTACADA' }}</span>
                            @if($spotlight->category)
                                <a href="{{ route('category.show', $spotlight->category->slug) }}">{{ $spotlight->category->name }}</a>
                            @endif
                            <time datetime="{{ $spotlight->published_at?->toAtomString() }}">{{ $spotlight->published_at?->translatedFormat('d M Y') }}</time>
                        </div>
                        <h2><a href="{{ route('news.article', $spotlight->slug) }}">{{ $spotlight->title }}</a></h2>
                        @if($spotlight->excerpt)<p>{{ $spotlight->excerpt }}</p>@endif
                        <div class="lead-byline">
                            <span class="lead-byline-mark" aria-hidden="true">{{ mb_substr($spotlight->author_name ?: ($spotlight->author?->name ?? 'C21'), 0, 1) }}</span>
                            <span>Por <strong>{{ $spotlight->author_name ?: ($spotlight->author?->name ?? 'Redacción Click 21') }}</strong></span>
                        </div>
                        <a class="read-link" href="{{ route('news.article', $spotlight->slug) }}">Leer nota completa @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                    </div>
                </article>
            @endif

            @php
                $gridItems = $articles->currentPage() === 1 ? $rest : $articles;
            @endphp
            @if($gridItems->isNotEmpty())
                <div class="reportajes-grid">
                    @foreach($gridItems as $item)
                        <article class="reportaje-card" data-reveal="up">
                            @include('news.partials.reportaje-media', ['item' => $item])
                            <div class="reportaje-card-body">
                                <div class="story-kicker">
                                    <span>{{ $item->hasVideo() ? 'VIDEO REPORTAJE' : 'NOTA' }}</span>
                                    @if($item->category)
                                        <a href="{{ route('category.show', $item->category->slug) }}">{{ $item->category->name }}</a>
                                    @endif
                                    <time datetime="{{ $item->published_at?->toAtomString() }}">{{ $item->published_at?->translatedFormat('d M · H:i') }}</time>
                                </div>
                                <h3><a href="{{ route('news.article', $item->slug) }}">{{ $item->title }}</a></h3>
                                @if($item->excerpt)<p>{{ $item->excerpt }}</p>@endif
                                <a class="read-link" href="{{ route('news.article', $item->slug) }}">Leer historia @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif

        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
    </div>
@endsection
