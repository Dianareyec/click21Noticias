@extends('news.layout')

@section('title', 'Términos y Condiciones — Click 21 Noticias')
@section('meta_description', 'Términos y condiciones de uso del portal informativo Click 21 Noticias.')

@section('content')
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <span>Términos y Condiciones</span>
        </nav>
        <span class="eyebrow">MARCO DE USO</span>
        <h1>Términos y <span>Condiciones</span></h1>
        <p>Al navegar y utilizar Click 21 Noticias aceptas las condiciones descritas en este documento.</p>
    </section>

    <article class="legal-content site-wrap">
        <section class="legal-section">
            <h2>1. Uso del portal</h2>
            <p>Click 21 Noticias ofrece contenido periodístico, cultural y comunitario de acceso público con fines informativos. Te comprometes a utilizar el sitio de manera lícita y respetuosa, sin intentar vulnerar su disponibilidad, seguridad o infraestructura.</p>
        </section>

        <section class="legal-section">
            <h2>2. Propiedad intelectual</h2>
            <p>Los textos, fotografías, diseños editoriales, logotipos y demás materiales publicados en Click 21 Noticias pertenecen al medio o a sus respectivos autores y colaboradores. Se permite compartir enlaces directos a las notas citando la fuente; queda prohibida la reproducción comercial total o parcial sin autorización previa.</p>
        </section>

        <section class="legal-section">
            <h2>3. Boletín informativo</h2>
            <p>La suscripción al boletín es voluntaria y requiere tu consentimiento expreso. Puedes cancelar el envío en cualquier momento desde el enlace de baja incluido en nuestros correos.</p>
        </section>

        <section class="legal-section">
            <h2>4. Enlaces a terceros</h2>
            <p>Algunas notas o secciones pueden incluir enlaces a sitios externos o redes sociales. Click 21 Noticias no controla ni asume responsabilidad sobre el contenido o las políticas de privacidad de dichos sitios.</p>
        </section>

        <section class="legal-section">
            <h2>5. Disponibilidad y cambios</h2>
            <p>Nos reservamos el derecho de actualizar, corregir o retirar contenidos editoriales, así como modificar estos Términos y Condiciones cuando sea necesario. Última actualización: {{ now()->translatedFormat('F \d\e Y') }}.</p>
        </section>
    </article>
@endsection
