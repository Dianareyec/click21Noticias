<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f5f2e9">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Panel editorial') — Click 21</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="admin-site">
    <header class="admin-topbar">
        <a class="brand" href="{{ route('admin.dashboard') }}" aria-label="Volver al panel editorial">
            <span class="brand-mark">C<span>21</span></span>
            <span class="brand-name">CLICK <b>21</b><small>PANEL EDITORIAL</small></span>
        </a>
        <div class="admin-top-actions">
            <a href="{{ route('home') }}" target="_blank" rel="noopener">Ver sitio @include('components.icon', ['name' => 'arrow-up-right', 'size' => 13])</a>
            <span class="admin-user">{{ auth()->user()->name }}</span>
            <form action="{{ route('admin.logout') }}" method="post">@csrf<button class="logout-button" type="submit">Salir</button></form>
        </div>
    </header>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navegación editorial">
            <span class="sidebar-label">REDACCIÓN · {{ mb_strtoupper(auth()->user()->roleLabel()) }}</span>
            <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-current' : '' }}" href="{{ route('admin.dashboard') }}"><span aria-hidden="true">▤</span> Noticias <span class="sidebar-count">{{ auth()->user()->hasRole('author') ? auth()->user()->articles()->count() : \App\Models\Article::count() }}</span></a>
            @can('manage-editorial')
                <a class="sidebar-link {{ request()->routeIs('admin.organize') ? 'is-current' : '' }}" href="{{ route('admin.organize') }}"><span aria-hidden="true">@include('components.icon', ['name' => 'grip', 'size' => 16])</span> Portada y secciones</a>
                <a class="sidebar-link {{ request()->routeIs('admin.newsletter.*') ? 'is-current' : '' }}" href="{{ route('admin.newsletter.index') }}"><span aria-hidden="true">@include('components.icon', ['name' => 'send', 'size' => 15])</span> Boletín <span class="sidebar-count">{{ \App\Models\NewsletterSubscriber::count() }}</span></a>
            @endcan
            @can('manage-users')
                <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'is-current' : '' }}" href="{{ route('admin.users.index') }}"><span aria-hidden="true">@include('components.icon', ['name' => 'users', 'size' => 16])</span> Perfiles</a>
            @endcan
            <div class="sidebar-note"><strong>Tu espacio de noticias.</strong><p>Escribe, organiza y comparte las historias que hacen comunidad.</p></div>
            <span class="sidebar-bottom">CLICK 21 NOTICIAS · {{ now()->year }}</span>
        </aside>
        <main class="admin-main">
            @if(session('success'))<div class="flash-message" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="flash-message flash-error" role="alert">
                    <strong>Revisa estos datos:</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
