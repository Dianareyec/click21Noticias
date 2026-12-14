<article class="organize-card {{ !empty($inLibrary) ? 'library-card' : '' }}" data-article-card data-article-id="{{ $article->id }}" data-title="{{ $article->title }}" data-image="{{ $article->featured_image_url }}">
    <span class="drag-symbol" data-drag-handle aria-hidden="true" title="Arrastrar">@include('components.icon', ['name' => 'grip', 'size' => 16])</span>
    @if($article->featured_image)<img src="{{ $article->featured_image_url }}" alt="" loading="lazy" draggable="false">@else<span class="organize-image-placeholder">C21</span>@endif
    <span class="organize-card-copy"><strong>{{ $article->title }}</strong><small>{{ $article->category?->name ?? 'Sin sección' }} · {{ $article->published_at?->translatedFormat('d M') }}</small></span>
    <div class="organize-card-actions">
        <button class="feature-toggle {{ $article->is_featured ? 'is-featured' : '' }}" type="button" data-feature-for="{{ $article->id }}" title="{{ $article->is_featured ? 'Principal actual' : 'Hacer principal' }}" aria-label="{{ $article->is_featured ? 'Principal actual: '.$article->title : 'Hacer principal: '.$article->title }}" aria-pressed="{{ $article->is_featured ? 'true' : 'false' }}" @disabled($article->is_featured)>@include('components.icon', ['name' => 'star', 'size' => 16])</button>
        @if(empty($inLibrary))
            <button class="section-remove" type="button" data-remove-from-section aria-label="Quitar {{ $article->title }} de esta sección" title="Quitar de esta sección">@include('components.icon', ['name' => 'x', 'size' => 15])</button>
        @endif
    </div>
</article>
