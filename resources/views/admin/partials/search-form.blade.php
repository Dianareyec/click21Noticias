<form class="admin-search-form" action="{{ $action }}" method="get" role="search">
    <label class="sr-only" for="{{ $inputId }}">{{ $label }}</label>
    <input id="{{ $inputId }}" type="search" name="q" value="{{ $search }}" maxlength="{{ $maxLength ?? 180 }}" placeholder="{{ $placeholder }}">
    @foreach($hiddenInputs ?? [] as $name => $value)
        @if($value !== null && $value !== '')
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endif
    @endforeach
    <button class="admin-search-submit" type="submit">
        @include('components.icon', ['name' => 'search', 'size' => 15])
        <span>Buscar</span>
    </button>
    @if($search !== '')
        <a class="admin-search-clear" href="{{ $clearUrl }}">Limpiar</a>
    @endif
</form>
