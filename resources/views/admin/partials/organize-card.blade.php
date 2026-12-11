<article class="organize-card {{ !empty($inLibrary) ? 'library-card' : '' }}" draggable="true" data-article-card data-article-id="{{ $article->id }}" data-title="{{ $article->title }}">
    <span class="drag-symbol" aria-hidden="true">@include('components.icon', ['name' => 'grip', 'size' => 16])</span>
    @if($article->featured_image)<img src="{{ $article->featured_image_url }}" alt="" loading="lazy">@else<span class="organize-image-placeholder">C21</span>@endif
    <span class="organize-card-copy"><strong>{{ $article->title }}</strong><small>{{ $article->category?->name ?? 'Sin sección' }} · {{ $article->published_at?->translatedFormat('d M') }}</small></span>
    @if(!empty($inLibrary))
        <label class="sr-only" for="assign-article-{{ $article->id }}">Elegir sección para {{ $article->title }}</label>
        <select id="assign-article-{{ $article->id }}" class="article-section-select" data-assign-article="{{ $article->id }}">
            <option value="">Añadir a…</option>
            @foreach($sections as $section)
                <option value="{{ $section->id }}">{{ $section->name }}</option>
            @endforeach
        </select>
    @endif
    <button class="feature-toggle {{ $article->is_featured ? 'is-featured' : '' }}" type="button" data-feature-for="{{ $article->id }}" aria-label="{{ $article->is_featured ? 'Es la noticia principal' : 'Elegir como noticia principal' }}" aria-pressed="{{ $article->is_featured ? 'true' : 'false' }}">@include('components.icon', ['name' => 'star', 'size' => 16])</button>
</article>
