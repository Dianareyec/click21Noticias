@extends('news.layout')

@section('title', 'Click 21 Noticias | La ciudad, de cerca')
@section('meta_description', 'Noticias locales, historias de cultura y gastronomía, y voces de nuestra comunidad. Click 21, la ciudad de cerca.')

@section('content')
    <section class="edition-bar site-wrap" aria-label="Edición">
        <span>EDICIÓN LOCAL <b>·</b> ESTADO DE MÉXICO</span>
        <span>LECTURAS QUE NOS ACERCAN</span>
        <a href="{{ route('news.search') }}">Explorar noticias @include('components.icon', ['name' => 'arrow-up-right', 'size' => 13])</a>
    </section>

    @if($featured)
        <section class="lead-grid site-wrap" aria-labelledby="lead-title" data-reveal="up">
            <article class="lead-story">
                <a class="lead-image" href="{{ route('news.article', $featured->slug) }}" tabindex="-1" aria-hidden="true">
                    @if($featured->featured_image)
                        <img src="{{ $featured->featured_image_url }}" alt="{{ $featured->image_alt ?: $featured->title }}" fetchpriority="high">
                    @else
                        <span class="image-placeholder">CLICK 21</span>
                    @endif
                    <span class="image-caption">HISTORIAS DE AQUÍ, PARA TODOS.</span>
                </a>
                <div class="lead-copy">
                    <div class="story-kicker"><span class="featured-label">NOTICIA PRINCIPAL</span>
                        @if($featured->category)
                            <a href="{{ route('category.show', $featured->category->slug) }}">{{ $featured->category->name }}</a>
                        @endif
                        <time datetime="{{ $featured->published_at?->toAtomString() }}">{{ $featured->published_at?->translatedFormat('d \d\e F, Y') }}</time>
                    </div>
                    <h1 id="lead-title"><a href="{{ route('news.article', $featured->slug) }}">{{ $featured->title }}</a></h1>
                    <p>{{ $featured->excerpt }}</p>
                    <div class="lead-byline"><span class="lead-byline-mark" aria-hidden="true">{{ mb_substr($featured->author_name ?: ($featured->author?->name ?? 'C21'), 0, 1) }}</span><span>Por <strong>{{ $featured->author_name ?: ($featured->author?->name ?? 'Redacción Click 21') }}</strong></span></div>
                    <a class="read-link" href="{{ route('news.article', $featured->slug) }}">Leer historia @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                </div>
            </article>
            <aside class="lead-aside" aria-label="Más historias">
                <div class="aside-heading"><span>PARA EMPEZAR</span><span class="aside-heading-rule"></span></div>
                @foreach($recentArticles->take(3) as $index => $asideArticle)
                    <article class="aside-story" data-reveal="up">
                        <a class="aside-image" href="{{ route('news.article', $asideArticle->slug) }}" tabindex="-1" aria-hidden="true">
                            @if($asideArticle->featured_image)
                                <img src="{{ $asideArticle->featured_image_url }}" alt="" loading="lazy">
                            @else
                                <span class="image-placeholder">C21</span>
                            @endif
                        </a>
                        <div>
                            <span class="aside-author">Por {{ $asideArticle->author_name ?: ($asideArticle->author?->name ?? 'Redacción Click 21') }}</span>
                            <h2><a href="{{ route('news.article', $asideArticle->slug) }}">{{ $asideArticle->title }}</a></h2>
                            <div class="story-kicker aside-meta"><span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                @if($asideArticle->category)
                                    <a href="{{ route('category.show', $asideArticle->category->slug) }}">{{ $asideArticle->category->name }}</a>
                                @endif
                                <time datetime="{{ $asideArticle->published_at?->toAtomString() }}">{{ $asideArticle->published_at?->translatedFormat('d M Y') }}</time>
                            </div>
                        </div>
                    </article>
                @endforeach
                @if($recentArticles->isEmpty())
                    <p class="empty-note">Muy pronto encontrarás aquí nuevas historias.</p>
                @endif
            </aside>
        </section>
    @else
        <section class="welcome-panel site-wrap">
            <span class="eyebrow">BIENVENIDA, BIENVENIDO</span>
            <h1>La ciudad tiene<br><em>mucho que contar.</em></h1>
            <p>Historias locales, cultura y voces de nuestra comunidad. Muy pronto.</p>
        </section>
    @endif

    <section class="latest-section site-wrap" aria-labelledby="latest-title">
        <div class="section-title-row" data-reveal="up">
            <div><span class="eyebrow">RECIÉN CONTADO</span><h2 id="latest-title">Lo último</h2></div>
            <a class="text-link" href="{{ route('news.search') }}">Ver todas las noticias @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
        </div>
        <div class="story-grid story-grid-three">
            @forelse($recentArticles->take(3) as $card)
                @include('news.partials.article-card', ['card' => $card])
            @empty
                <p class="empty-note">Aún no hay noticias publicadas. Vuelve pronto para descubrir la primera historia.</p>
            @endforelse
        </div>
    </section>

    @foreach($sections as $section)
        @if($section->articles->isNotEmpty())
            <section class="channel-section site-wrap" aria-labelledby="section-{{ $section->id }}">
                <div class="section-title-row" data-reveal="up">
                    <div><span class="eyebrow">EN LA COMUNIDAD</span><h2 id="section-{{ $section->id }}">{{ $section->name }}</h2></div>
                    <a class="text-link" href="{{ route('news.search') }}">Descubrir más @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                </div>
                <div class="story-grid story-grid-three">
                    @foreach($section->articles as $card)
                        @include('news.partials.article-card', ['card' => $card])
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    <section class="newsletter-band">
        <div class="site-wrap newsletter-inner">
            <div><span class="eyebrow">UN MOMENTO PARA PONERNOS AL DÍA</span><h2>La ciudad, en buenas historias.</h2><p>Un resumen local que vale la pena leer, directo a tu correo.</p></div>
            <a class="button button-dark" href="#footer-newsletter-title">Apuntarme al boletín @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
        </div>
    </section>
@endsection
