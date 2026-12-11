@extends('admin.layout')

@section('title', 'Noticias')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">TU REDACCIÓN, EN UN SOLO LUGAR</span><h1>Noticias</h1><p>Escribe una nueva historia o encuentra una que quieras editar.</p></div>
        <a class="button button-red" href="{{ route('admin.articles.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 15]) Escribir noticia</a>
    </div>
    <section class="stats-grid" aria-label="Resumen editorial">
        <article class="stat-card"><span>Historias totales</span><strong>{{ $counts['articles'] }}</strong><small>En tu redacción</small></article>
        <article class="stat-card"><span>Publicadas</span><strong>{{ $counts['published'] }}</strong><small>Visibles en el sitio</small></article>
        <article class="stat-card"><span>Borradores</span><strong>{{ $counts['drafts'] }}</strong><small>Esperando su momento</small></article>
        <article class="stat-card"><span>Secciones temáticas</span><strong>{{ $counts['categories'] }}</strong><small>Con página propia</small></article>
        <article class="stat-card"><span>Boletín</span><strong>{{ $counts['subscribers'] }}</strong><small><a class="stat-link" href="{{ route('admin.newsletter.index') }}">Suscriptores</a></small></article>
    </section>
    <section class="admin-panel">
        <div class="panel-heading"><div><span class="eyebrow">CENTRO DE CONTENIDO</span><h2>Tus historias</h2></div><a class="text-link" href="{{ route('admin.organize') }}">Organizar portada @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a></div>
        <div class="table-wrap">
            <table class="article-table">
                <thead><tr><th>Noticia</th><th>Sección</th><th>Estado</th><th>Actualización</th><th><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td><div class="table-story">
                                @if($article->featured_image)<img src="{{ $article->featured_image_url }}" alt="" loading="lazy">@else<span class="table-placeholder">C21</span>@endif
                                <span><strong>{{ $article->title }}</strong><small>/noticias/{{ $article->slug }}</small></span>
                            </div></td>
                            <td>{{ $article->category?->name ?? 'Sin sección' }}</td>
                            <td><span class="status-pill {{ $article->status === 'published' ? 'status-published' : 'status-draft' }}">{{ $article->status === 'published' ? 'Publicada' : 'Borrador' }}</span>
                                @if($article->is_featured)<span class="status-featured">Principal</span>@endif
                            </td>
                            <td>{{ $article->updated_at->translatedFormat('d M Y') }}</td>
                            <td class="table-actions"><a class="icon-action" href="{{ route('admin.articles.edit', $article) }}" aria-label="Editar {{ $article->title }}">Editar</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="post" data-confirm="¿Quieres eliminar esta noticia? Esta acción no se puede deshacer.">
                                    @csrf @method('DELETE')<button class="icon-action icon-action-danger" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-admin"><span class="empty-icon">@include('components.icon', ['name' => 'star', 'size' => 26])</span><h3>Tu próxima historia empieza aquí.</h3><p>Escribe la primera noticia y dale vida a la portada.</p><a class="button button-red" href="{{ route('admin.articles.create') }}">Escribir noticia @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
@endsection
