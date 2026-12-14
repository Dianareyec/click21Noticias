@extends('news.layout')

@section('title', $contest->title.' | Concursos Click 21')
@section('meta_description', 'Participa por '.$contest->prize.' cortesía de '.$contest->sponsor_name.' en Click 21 Noticias.')

@section('content')
    <section class="category-header site-wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('home') }}">Inicio</a><span aria-hidden="true">/</span>
            <a href="{{ route('contests.index') }}">Concursos</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $contest->title }}</span>
        </nav>
        <span class="eyebrow">PATROCINADO POR {{ mb_strtoupper($contest->sponsor_name) }}</span>
        <h1>{{ $contest->title }}</h1>
        <p><strong>Premio:</strong> {{ $contest->prize }}</p>
    </section>

    <section class="contest-detail-grid site-wrap">
        <div class="contest-detail-info">
            @if($contest->image_url)
                <figure class="article-cover" style="margin-top:0;">
                    <img src="{{ $contest->image_url }}" alt="{{ $contest->title }}">
                </figure>
            @endif

            <div class="contest-facts">
                <div><span>Estado</span><strong>{{ $contest->statusLabel() }}</strong></div>
                <div><span>Participantes</span><strong>{{ $contest->entries_count }}{{ $contest->max_entries ? ' / '.$contest->max_entries : '' }}</strong></div>
                <div><span>Vigencia</span><strong>{{ $contest->ends_at ? 'Hasta '.$contest->ends_at->translatedFormat('d M Y · H:i') : 'Sin límite' }}</strong></div>
            </div>

            @if($contest->description)
                <div class="contest-rules">
                    <h2>Bases de participación</h2>
                    <p>{!! nl2br(e($contest->description)) !!}</p>
                </div>
            @endif

            @if($contest->sponsor_url)
                <p style="margin-top:16px;">
                    <a class="text-link" href="{{ $contest->sponsor_url }}" target="_blank" rel="noopener noreferrer">Visitar a {{ $contest->sponsor_name }} @include('components.icon', ['name' => 'arrow-up-right', 'size' => 14])</a>
                </p>
            @endif

            @if($contest->winner)
                <div class="winner-spotlight" style="margin-top:24px;">
                    <span class="eyebrow">GANADOR DEL SORTEO</span>
                    <h3>{{ $contest->winner->participant_name }}</h3>
                    <p>Boleto ganador: <strong>{{ $contest->winner->ticket_code }}</strong></p>
                </div>
            @endif
        </div>

        <aside class="contest-register-box">
            @if(session('contest_ticket'))
                @php $ticket = session('contest_ticket'); @endphp
                <div class="contest-ticket-card" data-nice-alert="success" data-nice-alert-title="¡Registro confirmado!" data-nice-alert-text="Tu folio es {{ $ticket['code'] }}">
                    <span class="eyebrow">{{ $ticket['already'] ? 'YA ESTABAS REGISTRADO' : '¡REGISTRO EXITOSO!' }}</span>
                    <h2>Tu folio de participación</h2>
                    <strong class="contest-ticket-code">{{ $ticket['code'] }}</strong>
                    <p>Guarda este folio para el sorteo en vivo de Click 21 Noticias.</p>
                </div>
            @endif

            @if($contest->isOpenForRegistration())
                <form action="{{ route('contests.register', $contest->slug) }}" method="post" class="editor-form contest-form">
                    @csrf
                    <span class="eyebrow">REGISTRO GRATUITO</span>
                    <h2>Participa en esta dinámica</h2>
                    @if($contest->remainingSlots() !== null)
                        <p class="field-hint">Quedan <strong>{{ $contest->remainingSlots() }}</strong> lugares disponibles.</p>
                    @endif

                    @error('contest')<span class="field-error">{{ $message }}</span>@enderror

                    <label for="participant_name">Nombre completo <span class="required-mark">*</span></label>
                    <input id="participant_name" name="participant_name" maxlength="120" value="{{ old('participant_name') }}" placeholder="Tu nombre y apellido" required>
                    @error('participant_name')<span class="field-error">{{ $message }}</span>@enderror

                    <label for="contest_email">Correo electrónico <span class="required-mark">*</span></label>
                    <input id="contest_email" name="email" type="email" maxlength="254" value="{{ old('email') }}" placeholder="tu@correo.com" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror

                    <label for="phone">Teléfono / WhatsApp <span class="field-optional">(opcional)</span></label>
                    <input id="phone" name="phone" maxlength="30" value="{{ old('phone') }}" placeholder="Para contactarte si ganas">

                    <label for="facebook_handle">Tu usuario o nombre en Facebook <span class="field-optional">(opcional)</span></label>
                    <input id="facebook_handle" name="facebook_handle" maxlength="120" value="{{ old('facebook_handle') }}" placeholder="Como apareces en Facebook">

                    <label class="checkbox-label" style="margin:14px 0;">
                        <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                        <span>Acepto las bases de participación y el <a href="{{ route('legal.privacy') }}" style="color:var(--red);text-decoration:underline;">Aviso de privacidad</a>.</span>
                    </label>
                    @error('terms')<span class="field-error">{{ $message }}</span>@enderror

                    <button class="button button-red button-full" type="submit">Registrar mi participación @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</button>
                </form>
            @else
                <div class="contest-closed-box">
                    <span class="eyebrow">REGISTRO CERRADO</span>
                    <h2>{{ $contest->statusLabel() }}</h2>
                    <p>Esta dinámica ya no acepta nuevos registros por el momento.</p>
                    <a class="button button-outline button-full" href="{{ route('contests.index') }}">Ver otras dinámicas</a>
                </div>
            @endif
        </aside>
    </section>
@endsection
