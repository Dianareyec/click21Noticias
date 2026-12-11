@extends('admin.layout')

@section('title', $article->exists ? 'Editar noticia' : 'Escribir noticia')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7.9.1/tinymce.min.js" referrerpolicy="origin"></script>
@endpush

@section('content')
    <div class="admin-page-heading">
        <div><a class="back-home" href="{{ route('admin.dashboard') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 13]) Todas las noticias</a><span class="eyebrow">ESCRITURA EDITORIAL</span><h1>{{ $article->exists ? 'Editar historia' : 'Una historia nueva.' }}</h1><p>Cuéntala con claridad. Nosotros te ayudamos a llevarla más lejos.</p></div>
        @if($article->exists && $article->status === 'published')<a class="button button-outline" href="{{ route('news.article', $article->slug) }}" target="_blank" rel="noopener">Ver publicada @include('components.icon', ['name' => 'arrow-up-right', 'size' => 13])</a>@endif
    </div>
    <form class="article-editor editor-form" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if($article->exists)@method('PUT')@endif
        <div class="editor-main">
            <section class="admin-panel editor-panel">
                <div class="editor-section-heading"><span class="step-number">01</span><div><h2>La historia</h2><p>Un buen título siempre abre una puerta.</p></div></div>
                <label for="title">Título de la noticia <span class="required-mark">*</span></label>
                <input id="title" name="title" maxlength="180" value="{{ old('title', $article->title) }}" placeholder="¿Qué está pasando?" data-slug-source required>
                @error('title')<span class="field-error">{{ $message }}</span>@enderror
                <label for="slug">URL de la noticia <span class="required-mark">*</span></label>
                <div class="slug-input-wrap"><span>{{ url('/noticias') }}/</span><input id="slug" name="slug" maxlength="180" value="{{ old('slug', $article->slug) }}" data-slug-target required></div>
                <span class="field-hint">Puedes cambiarla. Usa letras sin acentos y guiones.</span>
                @error('slug')<span class="field-error">{{ $message }}</span>@enderror
                <label for="excerpt">Bajada <span class="field-optional">— Un resumen para invitar a leer</span></label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="500" placeholder="En una o dos frases, ¿qué descubrirá quien lea esta historia?">{{ old('excerpt', $article->excerpt) }}</textarea>
                <label for="author_name">Autor/a de la nota <span class="field-optional">— Nombre que aparecerá publicado</span></label>
                <input id="author_name" name="author_name" maxlength="120" value="{{ old('author_name', $article->author_name ?: auth()->user()->name) }}" placeholder="Nombre de quien escribió la noticia">
                <label for="body">Contenido de la noticia <span class="required-mark">*</span></label>
                <textarea id="body" name="body" rows="14" data-media-upload="{{ route('admin.media.store') }}" required>{{ old('body', $article->body) }}</textarea>
                @error('body')<span class="field-error">{{ $message }}</span>@enderror
            </section>
            <section class="admin-panel editor-panel">
                <div class="editor-section-heading"><span class="step-number">02</span><div><h2>Imagen de portada</h2><p>Una imagen ayuda a que cada historia encuentre su lugar.</p></div></div>
                @if($article->featured_image)
                    <img class="cover-preview" src="{{ $article->featured_image_url }}" alt="Vista previa de la imagen actual">
                @endif
                <label for="image">Subir imagen</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <span class="field-hint">JPG, PNG o WebP · máximo 5 MB. Puedes insertar imágenes dentro del texto con el botón del editor.</span>
                @error('image')<span class="field-error">{{ $message }}</span>@enderror
                <label for="image_alt">Texto alternativo de la imagen</label>
                <input id="image_alt" name="image_alt" value="{{ old('image_alt', $article->image_alt) }}" maxlength="180" placeholder="Describe brevemente lo que se ve">
            </section>
            <section class="admin-panel editor-panel">
                <div class="editor-section-heading"><span class="step-number">03</span><div><h2>Para que la encuentren</h2><p>Etiquetas y metadatos claros mejoran la navegación y el SEO.</p></div></div>
                <label for="tags">Etiquetas <span class="field-optional">— separadas por coma</span></label>
                <input id="tags" name="tags" value="{{ old('tags', $tagNames) }}" placeholder="comunidad, ciudad, cultura">
                <span class="field-hint">Las etiquetas se crean automáticamente al guardar.</span>
                <div class="two-column-fields">
                    <div><label for="seo_title">Título para buscadores</label><input id="seo_title" name="seo_title" value="{{ old('seo_title', $article->seo_title) }}" maxlength="180" placeholder="Si lo dejas vacío, usaremos el título"></div>
                    <div><label for="seo_description">Descripción para buscadores</label><textarea id="seo_description" name="seo_description" rows="3" maxlength="300" placeholder="Un resumen corto para buscadores">{{ old('seo_description', $article->seo_description) }}</textarea></div>
                </div>
            </section>
        </div>
        <aside class="editor-sidebar">
            <section class="admin-panel editor-panel publish-panel">
                <span class="eyebrow">PUBLICACIÓN</span>
                @if($canManageEditorial)
                    <label for="status">Estado</label>
                    <select id="status" name="status">
                        <option value="draft" @selected(old('status', $article->status) === 'draft')>Guardar como borrador</option>
                        <option value="published" @selected(old('status', $article->status) === 'published')>Publicar noticia</option>
                    </select>
                    <label for="published_at">Fecha de publicación</label>
                    <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}">
                    <span class="field-hint">Déjala vacía para usar la fecha actual.</span>
                    <label class="checkbox-label feature-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))><span><strong>Hacer noticia principal</strong><small>Destacarla en lo más alto de la portada.</small></span></label>
                @else
                    <input type="hidden" name="status" value="draft">
                    <p class="field-hint">Tus notas se guardan como borrador. Una persona editora revisará y publicará el contenido.</p>
                @endif
                <button class="button button-red button-full" type="submit">{{ $article->exists ? 'Guardar cambios' : 'Guardar noticia' }} @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</button>
                <a class="button button-quiet button-full" href="{{ route('admin.dashboard') }}">Cancelar</a>
            </section>
            <section class="admin-panel editor-panel">
                <span class="eyebrow">PÁGINAS DINÁMICAS</span>
                <label for="category_id">Sección de la noticia</label>
                <select id="category_id" name="category_id">
                    <option value="">Sin sección temática</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id) === (string) $category->id)>{{ $category->name }} — /{{ $category->slug }}</option>
                    @endforeach
                </select>
                @if($canManageEditorial)
                    <details class="inline-category">
                        <summary>@include('components.icon', ['name' => 'plus', 'size' => 14]) Crear sección o página</summary>
                        <label for="new_category_name">Nombre de la nueva sección</label>
                        <input id="new_category_name" name="new_category_name" maxlength="80" value="{{ old('new_category_name') }}" placeholder="Ej. Seguridad" data-category-name>
                        <label for="new_category_slug">Dirección de la página</label>
                        <div class="slug-input-wrap"><span>/</span><input id="new_category_slug" name="new_category_slug" maxlength="100" value="{{ old('new_category_slug') }}" placeholder="seguridad" data-category-slug></div>
                        <span class="field-hint">La página se publicará en /tu-seccion.</span>
                        @error('new_category_name')<span class="field-error">{{ $message }}</span>@enderror
                        @error('new_category_slug')<span class="field-error">{{ $message }}</span>@enderror
                    </details>
                @endif
            </section>
        </aside>
    </form>
@endsection
