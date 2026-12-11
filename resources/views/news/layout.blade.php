<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f2e9">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="@yield('meta_description', 'Historias locales, cultura y actualidad contadas desde cerca. Lee Click 21 Noticias.')">
    <meta property="og:site_name" content="Click 21 Noticias">
    <meta property="og:locale" content="es_MX">
    <meta property="og:title" content="@yield('og_title', 'Click 21 Noticias | La ciudad, de cerca')">
    <meta property="og:description" content="@yield('meta_description', 'Historias locales, cultura y actualidad contadas desde cerca.')">
    @if(isset($article) && $article->featured_image_url)
        <meta property="og:image" content="{{ $article->featured_image_url }}">
    @endif
    <title>@yield('title', 'Click 21 Noticias | La ciudad, de cerca')</title>
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @isset($article)
        <meta property="og:type" content="article">
        <meta property="article:published_time" content="{{ $article->published_at?->toAtomString() }}">
        <script type="application/ld+json">
            {!! json_encode([
                '@@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => $article->title,
                'description' => $article->seo_description ?: $article->excerpt,
                'image' => $article->featured_image_url,
                'datePublished' => $article->published_at?->toAtomString(),
                'author' => ['@type' => 'Person', 'name' => $article->author?->name ?? 'Redacción Click 21'],
                'publisher' => ['@type' => 'Organization', 'name' => 'Click 21 Noticias'],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
        </script>
    @endisset
    @stack('head')
</head>
<body class="news-site">
    <div class="topline">
        <div class="site-wrap topline-inner">
            <span>MONTERREY, NUEVO LEÓN <span class="topline-dot">•</span> {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</span>
            <span class="topline-note">Las historias que nos conectan.</span>
        </div>
    </div>
    <header class="masthead site-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="Click 21 Noticias, inicio">
            <span class="brand-mark">C<span>21</span></span>
            <span class="brand-name">CLICK <b>21</b><small>NOTICIAS · CULTURA · CIUDAD</small></span>
        </a>
        <p class="masthead-note">La ciudad,<br>de cerca.</p>
        <div class="masthead-actions">
            <form class="search-form" action="{{ route('news.search') }}" method="get" role="search">
                <label class="sr-only" for="site-search">Buscar noticias</label>
                <input id="site-search" type="search" name="q" value="{{ request('q') }}" placeholder="Buscar historias…">
                <button aria-label="Buscar" type="submit"><span aria-hidden="true">⌕</span></button>
            </form>
            <a class="admin-link" href="{{ route('admin.login') }}">Acceso editorial <span aria-hidden="true">↗</span></a>
        </div>
    </header>
    <nav class="main-nav" aria-label="Secciones principales">
        <div class="site-wrap main-nav-inner">
            <a class="nav-home" href="{{ route('home') }}" aria-label="Inicio">⌂</a>
            @foreach(($categories ?? \App\Models\Category::where('is_active', true)->orderBy('name')->get()) as $navCategory)
                <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
            @endforeach
            <a href="{{ route('news.search') }}" class="nav-latest">LO ÚLTIMO <span aria-hidden="true">↗</span></a>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="site-wrap footer-inner">
            <a class="brand brand-footer" href="{{ route('home') }}">
                <span class="brand-mark">C<span>21</span></span>
                <span class="brand-name">CLICK <b>21</b><small>NOTICIAS · CULTURA · CIUDAD</small></span>
            </a>
            <p>Historias locales, contadas desde cerca.</p>
            <span>© {{ now()->year }} Click 21 Noticias</span>
        </div>
    </footer>
</body>
</html>
