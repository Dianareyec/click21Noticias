@extends('news.layout')

@section('title', ($article->seo_title ?: $article->title).' | Click 21 Noticias')
@section('og_title', $article->seo_title ?: $article->title)
@section('meta_description', $article->seo_description ?: $article->excerpt ?: 'Lee esta historia en Click 21 Noticias.')

@section('content')
    <article class="article-page site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Inicio</a><span aria-hidden="true">/</span>
            @if($article->category)
                <a href="{{ route('category.show', $article->category->slug) }}">{{ $article->category->name }}</a><span aria-hidden="true">/</span>
            @endif
            <span aria-current="page">{{ $article->title }}</span>
        </nav>
        <header class="article-header">
            <div class="story-kicker">
                @if($article->category)
                    <a href="{{ route('category.show', $article->category->slug) }}">{{ $article->category->name }}</a>
                @endif
                <time datetime="{{ $article->published_at?->toAtomString() }}">{{ $article->published_at?->translatedFormat('d \d\e F, Y') }}</time>
            </div>
            <h1>{{ $article->title }}</h1>
            @if($article->excerpt)<p class="article-deck">{{ $article->excerpt }}</p>@endif
            <div class="article-byline">
                <span class="author-avatar" aria-hidden="true">{{ mb_substr($article->author?->name ?? 'C21', 0, 1) }}</span>
                <span>Por <strong>{{ $article->author?->name ?? 'Redacción Click 21' }}</strong></span>
                <span aria-hidden="true">·</span><span>{{ $article->published_at?->diffForHumans() }}</span>
            </div>
        </header>
        @if($article->featured_image)
            <figure class="article-cover">
                <img src="{{ $article->featured_image_url }}" alt="{{ $article->image_alt ?: $article->title }}">
                @if($article->image_alt)<figcaption>{{ $article->image_alt }}</figcaption>@endif
            </figure>
        @endif
        <div class="article-body-wrap">
            <div class="article-body">{!! $article->body !!}</div>
            <aside class="article-sidebar">
                <span class="eyebrow">UNA HISTORIA CLICK 21</span>
                <p>Las voces, lugares y momentos que hacen comunidad.</p>
                @if($article->tags->isNotEmpty())
                    <div class="tag-list" aria-label="Etiquetas">
                        @foreach($article->tags as $tag)<span>#{{ $tag->name }}</span>@endforeach
                    </div>
                @endif
            </aside>
        </div>
    </article>
    @if($relatedArticles->isNotEmpty())
        <section class="latest-section related-section site-wrap" aria-labelledby="related-title">
            <div class="section-title-row"><div><span class="eyebrow">SIGUE EXPLORANDO</span><h2 id="related-title">También te puede interesar</h2></div></div>
            <div class="story-grid story-grid-three">
                @foreach($relatedArticles as $card)
                    @include('news.partials.article-card', ['card' => $card])
                @endforeach
            </div>
        </section>
    @endif
@endsection
