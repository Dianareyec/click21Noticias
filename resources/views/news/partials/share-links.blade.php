<div class="article-share {{ $shareClass ?? '' }}">
    @if(!empty($shareHeading))
        <span class="eyebrow">{{ $shareHeading }}</span>
    @endif
    <nav class="share-links" aria-label="{{ $shareNavLabel }}">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" aria-label="Compartir en Facebook" target="_blank" rel="noopener noreferrer">@include('components.icon', ['name' => 'facebook', 'size' => 17])</a>
        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}" aria-label="Compartir en X" target="_blank" rel="noopener noreferrer">@include('components.icon', ['name' => 'x', 'size' => 16])</a>
        <a href="https://wa.me/?text={{ urlencode($shareTitle.' '.$shareUrl) }}" aria-label="Compartir por WhatsApp" target="_blank" rel="noopener noreferrer">@include('components.icon', ['name' => 'whatsapp', 'size' => 17])</a>
        <button type="button" class="share-copy" data-copy-link-button data-copy-url="{{ $shareUrl }}" aria-label="Copiar enlace" title="Copiar enlace">@include('components.icon', ['name' => 'copy', 'size' => 16])</button>
        <button type="button" class="share-copy" data-share-button data-share-title="{{ $shareTitle }}" data-share-url="{{ $shareUrl }}" aria-label="Más opciones para compartir" title="Más opciones para compartir" hidden>@include('components.icon', ['name' => 'share', 'size' => 16])</button>
    </nav>
    <p class="share-feedback" role="status" aria-live="polite" data-share-feedback></p>
</div>
