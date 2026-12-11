<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8f4">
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
                'author' => ['@type' => 'Person', 'name' => $article->author_name ?: ($article->author?->name ?? 'Redacción Click 21')],
                'publisher' => ['@type' => 'Organization', 'name' => 'Click 21 Noticias'],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
        </script>
    @endisset
    @stack('head')
</head>
<body class="news-site">
    <div class="topline">
        <div class="site-wrap topline-inner">
            <span>MÉXICO <span class="topline-dot">•</span> {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</span>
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
                <button aria-label="Buscar" type="submit">@include('components.icon', ['name' => 'search', 'size' => 17])</button>
            </form>
            @if($socials->isNotEmpty())
                <nav class="social-links social-links-header" aria-label="Síguenos en redes sociales">
                    @foreach($socials as $network => $url)
                        <a href="{{ $url }}" aria-label="Click 21 en {{ ucfirst($network) }}" target="_blank" rel="noopener noreferrer">
                            @include('components.icon', ['name' => $network, 'size' => 16])
                        </a>
                    @endforeach
                </nav>
            @endif
            <a class="admin-link" href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}">{{ auth()->check() ? 'Ir al panel' : 'Acceso editorial' }} @include('components.icon', ['name' => 'arrow-up-right', 'size' => 12])</a>
        </div>
    </header>
    <nav class="main-nav" aria-label="Secciones principales">
        <div class="site-wrap main-nav-inner">
            <a class="nav-home" href="{{ route('home') }}" aria-label="Inicio">@include('components.icon', ['name' => 'home', 'size' => 18])</a>
            @foreach($categories as $navCategory)
                <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
            @endforeach
            <a href="{{ route('news.search') }}" class="nav-latest">LO ÚLTIMO @include('components.icon', ['name' => 'arrow-up-right', 'size' => 12])</a>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="site-wrap footer-inner">
            <div class="footer-about">
                <a class="brand brand-footer" href="{{ route('home') }}">
                    <span class="brand-mark">C<span>21</span></span>
                    <span class="brand-name">CLICK <b>21</b><small>NOTICIAS · CULTURA · CIUDAD</small></span>
                </a>
                <p>Las historias de nuestra comunidad, contadas con cercanía, curiosidad y una mirada local.</p>
                @if($socials->isNotEmpty())
                    <nav class="social-links social-links-footer" aria-label="Redes sociales de Click 21">
                        @foreach($socials as $network => $url)
                            <a href="{{ $url }}" aria-label="Visitar Click 21 en {{ ucfirst($network) }}" target="_blank" rel="noopener noreferrer">
                                @include('components.icon', ['name' => $network, 'size' => 17])
                            </a>
                        @endforeach
                    </nav>
                @endif
            </div>
            <nav class="footer-nav" aria-label="Explorar secciones">
                <h2>Explora</h2>
                <a href="{{ route('home') }}">Inicio</a>
                @foreach(($categories ?? collect()) as $navCategory)
                    <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
                @endforeach
                <a href="{{ route('news.search') }}">Últimas noticias</a>
            </nav>
            <section class="footer-newsletter" aria-labelledby="footer-newsletter-title">
                <span class="eyebrow">EL PULSO LOCAL</span>
                <h2 id="footer-newsletter-title">Lo bueno también se comparte.</h2>
                <p>Apúntate y descubre historias nuevas en tu correo.</p>
                <form action="{{ route('newsletter.store') }}" method="post" class="footer-subscribe-form">
                    @csrf
                    <label class="sr-only" for="newsletter-email">Tu correo electrónico</label>
                    <div class="subscribe-input">
                        <input id="newsletter-email" type="email" name="email" value="{{ old('email') }}" placeholder="tu@correo.com" maxlength="254" autocomplete="email" required>
                        <button aria-label="Suscribirme al boletín" type="submit">@include('components.icon', ['name' => 'arrow-right', 'size' => 18])</button>
                    </div>
                    @error('email')<span class="field-error" role="alert">{{ $message }}</span>@enderror
                    @error('consent')<span class="field-error" role="alert">{{ $message }}</span>@enderror
                    <label class="newsletter-consent">
                        <input type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                        <span>Acepto recibir el boletín por correo.</span>
                    </label>
                    @if(session('newsletter_status'))
                        <p class="newsletter-feedback" role="status" data-nice-alert="success" data-nice-alert-title="Boletín Click 21">{{ session('newsletter_status') }}</p>
                    @endif
                </form>
            </section>
        </div>
        <div class="footer-bottom">
            <div class="site-wrap footer-bottom-inner">
                <span>© {{ now()->year }} Click 21 Noticias · Hecho para nuestra comunidad.</span>
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}">{{ auth()->check() ? 'Ir al panel editorial' : 'Acceso editorial' }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
