@extends('admin.layout')

@section('title', 'Noticias')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">TU REDACCIÓN, EN UN SOLO LUGAR</span><h1>Noticias</h1><p>Escribe una nueva historia o encuentra una que quieras editar.</p></div>
        @can('create', \App\Models\Article::class)
            <a class="button button-red" href="{{ route('admin.articles.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 15]) Escribir noticia</a>
        @endcan
    </div>
    @can('manage-editorial')
        <section class="stats-grid" aria-label="Resumen editorial">
            <article class="stat-card"><span>Historias totales</span><strong>{{ $counts['articles'] }}</strong><small>En tu redacción</small></article>
            <article class="stat-card"><span>Reportajes</span><strong>{{ $counts['reportajes'] }}</strong><small><a class="stat-link" href="{{ route('admin.dashboard', ['tipo' => 'reportajes']) }}">Ver reportajes</a></small></article>
            <article class="stat-card"><span>Publicadas</span><strong>{{ $counts['published'] }}</strong><small>Visibles en el sitio</small></article>
            <article class="stat-card"><span>Borradores</span><strong>{{ $counts['drafts'] }}</strong><small>Esperando su momento</small></article>
            <article class="stat-card"><span>Secciones temáticas</span><strong>{{ $counts['categories'] }}</strong><small>Con página propia</small></article>
            <article class="stat-card"><span>Boletín</span><strong>{{ $counts['subscribers'] }}</strong><small><a class="stat-link" href="{{ route('admin.newsletter.index') }}">Suscriptores</a></small></article>
        </section>
    @endcan
    <section class="admin-panel">
        <div class="panel-heading">
            <div>
                <span class="eyebrow">CENTRO DE CONTENIDO</span>
                <h2>{{ auth()->user()->hasRole('author') ? 'Mis borradores y notas' : 'Noticias y reportajes del sitio' }}</h2>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-pills" role="navigation" aria-label="Filtrar por tipo">
                    <a class="filter-pill {{ !$typeFilter ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">Todas</a>
                    <a class="filter-pill {{ $typeFilter === 'noticias' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', ['tipo' => 'noticias']) }}">Noticias</a>
                    <a class="filter-pill {{ $typeFilter === 'reportajes' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', ['tipo' => 'reportajes']) }}">Reportajes</a>
                </div>
                @can('manage-editorial')<a class="text-link" href="{{ route('admin.organize') }}">Organizar portada @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>@endcan
            </div>
        </div>
        <div class="table-wrap">
            <table class="article-table">
                <thead><tr><th>Noticia</th><th>Sección</th><th>Estado</th><th>Portada</th><th>Actualización</th><th><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td><div class="table-story">
                                @if($article->featured_image)<img src="{{ $article->featured_image_url }}" alt="" loading="lazy">@else<span class="table-placeholder">C21</span>@endif
                                <span>
                                    <strong>{{ $article->title }}</strong>
                                    <small>{{ $article->author_name ?: ($article->author?->name ?? 'Redacción Click 21') }} · /noticias/{{ $article->slug }}</small>
                                    <span class="table-type-badges" style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
                                        <span class="type-pill {{ $article->is_reportaje ? 'is-reportaje' : '' }}">{{ $article->is_reportaje ? 'Reportaje' : 'Noticia' }}</span>
                                        @if($article->hasVideo())
                                            <span class="type-pill is-video">{{ $article->video_source === 'upload' ? 'Video local' : 'Video URL' }}</span>
                                        @endif
                                    </span>
                                </span>
                            </div></td>
                            <td>{{ $article->category?->name ?? 'Sin sección' }}</td>
                            <td>
                                @can('changeStatus', $article)
                                    <form action="{{ route('admin.articles.status', $article) }}" method="post" class="status-inline-form">
                                        @csrf @method('PATCH')
                                        <button
                                            class="status-toggle {{ $article->status === 'published' ? 'is-published' : 'is-draft' }}"
                                            type="submit"
                                            name="status"
                                            value="{{ $article->status === 'published' ? 'draft' : 'published' }}"
                                            role="switch"
                                            aria-checked="{{ $article->status === 'published' ? 'true' : 'false' }}"
                                            aria-label="{{ $article->status === 'published' ? 'Publicada. Cambiar a borrador' : 'Borrador. Publicar noticia' }}: {{ $article->title }}"
                                            title="{{ $article->status === 'published' ? 'Cambiar a borrador' : 'Publicar noticia' }}"
                                        >
                                            <span class="status-toggle-track" aria-hidden="true"></span>
                                            <span class="status-toggle-copy">{{ $article->status === 'published' ? 'Publicada' : 'Borrador' }}</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="status-pill {{ $article->status === 'published' ? 'status-published' : 'status-draft' }}">{{ $article->status === 'published' ? 'Publicada' : 'Borrador' }}</span>
                                @endcan
                            </td>
                            <td class="table-feature">
                                @if($article->is_featured)
                                    <span class="feature-list-state is-active" role="img" aria-label="Noticia principal: {{ $article->title }}" title="Noticia principal">
                                        @include('components.icon', ['name' => 'star', 'size' => 16])
                                    </span>
                                @elseif($article->status === 'published' && auth()->user()->can('manage-editorial'))
                                    <form action="{{ route('admin.articles.feature', $article) }}" method="post">
                                        @csrf @method('PATCH')
                                        <button class="feature-list-action" type="submit" aria-label="Hacer noticia principal: {{ $article->title }}" title="Hacer principal">
                                            @include('components.icon', ['name' => 'star', 'size' => 16])
                                        </button>
                                    </form>
                                @else
                                    <span class="feature-list-state is-inactive" role="img" aria-label="No es noticia principal: {{ $article->title }}" title="{{ $article->status === 'published' ? 'No es noticia principal' : 'Publica la noticia para poder destacarla' }}">
                                        @include('components.icon', ['name' => 'star', 'size' => 16])
                                    </span>
                                @endif
                            </td>
                            <td>{{ $article->updated_at->translatedFormat('d M Y') }}</td>
                            <td class="table-actions">
                                @can('update', $article)<a class="icon-action" href="{{ route('admin.articles.edit', $article) }}" aria-label="Editar {{ $article->title }}">Editar</a>@endcan
                                @can('delete', $article)
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="post" data-confirm="¿Quieres eliminar esta noticia? Esta acción no se puede deshacer.">
                                        @csrf @method('DELETE')<button class="icon-action icon-action-danger" type="submit">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-admin"><span class="empty-icon">@include('components.icon', ['name' => 'star', 'size' => 26])</span><h3>Tu próxima historia empieza aquí.</h3><p>Escribe una noticia o revisa los cambios disponibles para tu perfil.</p>@can('create', \App\Models\Article::class)<a class="button button-red" href="{{ route('admin.articles.create') }}">Escribir noticia @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>@endcan</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
@endsection
