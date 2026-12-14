@extends('admin.layout')

@section('title', $contest->exists ? 'Editar dinámica' : 'Nueva dinámica')

@section('content')
    <div class="admin-page-heading">
        <div>
            <a class="back-home" href="{{ route('admin.contests.index') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 13]) Todas las dinámicas</a>
            <span class="eyebrow">DINÁMICAS Y CONCURSOS</span>
            <h1>{{ $contest->exists ? 'Editar dinámica' : 'Crear dinámica' }}</h1>
            <p>Configura el negocio local participante, el premio, el límite de registros y la vigencia.</p>
        </div>
        @if($contest->exists)
            <a class="button button-outline" href="{{ route('admin.contests.draw', $contest) }}">Ir a la ruleta @include('components.icon', ['name' => 'arrow-right', 'size' => 14])</a>
        @endif
    </div>

    <form class="article-editor editor-form" action="{{ $contest->exists ? route('admin.contests.update', $contest) : route('admin.contests.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if($contest->exists)@method('PUT')@endif

        <div class="editor-main">
            <section class="admin-panel editor-panel">
                <div class="editor-section-heading"><span class="step-number">01</span><div><h2>Datos del concurso</h2><p>Información que verán los seguidores al registrarse.</p></div></div>

                <label for="title">Título de la dinámica <span class="required-mark">*</span></label>
                <input id="title" name="title" maxlength="160" value="{{ old('title', $contest->title) }}" placeholder="Ej. Cena para dos en Café del Centro" required>
                @error('title')<span class="field-error">{{ $message }}</span>@enderror

                <div class="two-column-fields">
                    <div>
                        <label for="sponsor_name">Negocio local patrocinador <span class="required-mark">*</span></label>
                        <input id="sponsor_name" name="sponsor_name" maxlength="120" value="{{ old('sponsor_name', $contest->sponsor_name) }}" placeholder="Ej. Café del Centro" required>
                        @error('sponsor_name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="sponsor_url">Página o Facebook del negocio <span class="field-optional">(opcional)</span></label>
                        <input id="sponsor_url" name="sponsor_url" type="url" maxlength="500" value="{{ old('sponsor_url', $contest->sponsor_url) }}" placeholder="https://www.facebook.com/...">
                        @error('sponsor_url')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <label for="prize">Premio que se rifa <span class="required-mark">*</span></label>
                <input id="prize" name="prize" maxlength="255" value="{{ old('prize', $contest->prize) }}" placeholder="Ej. 1 vale de $800 MXN en consumo" required>
                @error('prize')<span class="field-error">{{ $message }}</span>@enderror

                <label for="description">Bases y requisitos <span class="field-optional">(opcional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="3000" placeholder="Ej. Seguir la página de Click 21 en Facebook, registrarse con tu nombre real y recoger el premio en sucursal.">{{ old('description', $contest->description) }}</textarea>
                @error('description')<span class="field-error">{{ $message }}</span>@enderror
            </section>

            <section class="admin-panel editor-panel">
                <div class="editor-section-heading"><span class="step-number">02</span><div><h2>Imagen promocional <span class="field-optional">(opcional)</span></h2><p>Foto del premio o del negocio participante.</p></div></div>
                <div class="cover-preview-wrap" data-image-preview-wrap @if(!$contest->image_path) hidden @endif>
                    <img class="cover-preview banner-form-preview" data-image-preview src="{{ $contest->image_url ?? '' }}" alt="{{ $contest->title ?: 'Vista previa' }}">
                </div>
                <label for="image">Subir o pegar imagen</label>
                <div class="image-dropzone" data-image-dropzone tabindex="0">
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-image-preview-input>
                    <span class="image-dropzone-hint">Pega una imagen con <strong>Ctrl+V</strong>, arrástrala aquí o selecciónala desde tu equipo.</span>
                </div>
                @error('image')<span class="field-error">{{ $message }}</span>@enderror
            </section>
        </div>

        <aside class="editor-sidebar">
            <section class="admin-panel editor-panel publish-panel">
                <span class="eyebrow">CUPO Y VIGENCIA</span>

                @php
                    $noLimit = (bool) old('no_limit', $contest->max_entries === null);
                    $noExpiration = (bool) old('no_expiration', $contest->ends_at === null);
                @endphp

                <label class="checkbox-label feature-check">
                    <input type="checkbox" name="no_limit" value="1" data-no-limit-toggle @checked($noLimit)>
                    <span><strong>Sin límite de registros</strong><small>Desmarca para fijar un máximo de participantes.</small></span>
                </label>
                <div data-limit-input-wrap @if($noLimit) hidden @endif>
                    <label for="max_entries">Límite de participantes</label>
                    <input id="max_entries" name="max_entries" type="number" min="1" max="100000" value="{{ old('max_entries', $contest->max_entries) }}" placeholder="Ej. 100">
                    @error('max_entries')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <label for="starts_at">Fecha de inicio <span class="field-optional">(opcional)</span></label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $contest->starts_at?->format('Y-m-d\TH:i')) }}">

                <label class="checkbox-label feature-check">
                    <input type="checkbox" name="no_expiration" value="1" data-no-expiration-toggle @checked($noExpiration)>
                    <span><strong>Sin límite de vigencia</strong><small>Desmarca para programar fecha y hora de cierre.</small></span>
                </label>
                <div data-expiration-input-wrap @if($noExpiration) hidden @endif>
                    <label for="ends_at">Fecha de cierre (vigencia)</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $contest->ends_at?->format('Y-m-d\TH:i')) }}">
                    @error('ends_at')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <label class="checkbox-label feature-check">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $contest->is_active ?? true))>
                    <span><strong>Dinámica activa</strong><small>Visible y abierta mientras esté dentro de vigencia y cupo.</small></span>
                </label>

                <button class="button button-red button-full" type="submit">{{ $contest->exists ? 'Guardar cambios' : 'Crear dinámica' }} @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</button>
                <a class="button button-quiet button-full" href="{{ route('admin.contests.index') }}">Cancelar</a>
            </section>
        </aside>
    </form>
@endsection
