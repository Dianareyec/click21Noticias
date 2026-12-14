<article class="organize-card organize-banner-card" data-article-card data-item-type="banner" data-banner-id="{{ $banner->id }}" data-title="{{ $banner->title }}">
    <span class="drag-symbol" data-drag-handle aria-hidden="true" title="Arrastrar banner">@include('components.icon', ['name' => 'grip', 'size' => 16])</span>
    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" loading="lazy" draggable="false">
    <span class="organize-card-copy">
        <strong>{{ $banner->title }}</strong>
        <small class="banner-card-badge">BANNER LOCAL{{ $banner->target_url ? ' · Con enlace' : '' }}</small>
    </span>
    <div class="organize-card-actions">
        <form
            action="{{ route('admin.banners.destroy', $banner) }}"
            method="post"
            data-confirm="¿Eliminar el banner «{{ $banner->title }}»?"
            data-confirm-title="Eliminar banner"
            data-confirm-button="Sí, eliminar"
        >
            @csrf
            @method('DELETE')
            <button class="section-remove" type="submit" aria-label="Eliminar banner {{ $banner->title }}" title="Eliminar banner">
                @include('components.icon', ['name' => 'x', 'size' => 15])
            </button>
        </form>
    </div>
</article>
