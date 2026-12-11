@extends('admin.layout')

@section('title', $user->exists ? 'Editar perfil' : 'Crear perfil')

@section('content')
    <div class="admin-page-heading">
        <div><a class="back-home" href="{{ route('admin.users.index') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 13]) Perfiles del equipo</a><span class="eyebrow">ACCESOS Y PERMISOS</span><h1>{{ $user->exists ? 'Editar perfil' : 'Crear perfil' }}</h1><p>Elige un nivel de acceso según las tareas de cada persona.</p></div>
    </div>
    <form class="admin-panel editor-panel editor-form user-form" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="post">
        @csrf
        @if($user->exists)@method('PUT')@endif
        <label for="name">Nombre completo</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
        @error('name')<span class="field-error">{{ $message }}</span>@enderror

        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
        @error('email')<span class="field-error">{{ $message }}</span>@enderror

        <label for="role">Perfil de acceso</label>
        <select id="role" name="role" required>
            @foreach($roles as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?: 'author') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role')<span class="field-error">{{ $message }}</span>@enderror
        <ul class="role-descriptions">
            <li><strong>Administrador:</strong> administra perfiles, noticias y toda la configuración editorial.</li>
            <li><strong>Editor:</strong> escribe y publica noticias, organiza la portada, secciones y boletín.</li>
            <li><strong>Autor:</strong> escribe y modifica sus propios borradores; no puede publicarlos.</li>
            <li><strong>Gestor de estatus:</strong> solo puede pasar noticias entre borrador y publicada.</li>
        </ul>

        <label for="password">Contraseña {{ $user->exists ? '(opcional para conservar la actual)' : '' }}</label>
        <div class="password-field">
            <input id="password" name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
            <button class="password-toggle" type="button" data-password-toggle aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña">
                <span data-password-icon="show">@include('components.icon', ['name' => 'eye', 'size' => 17])</span>
                <span data-password-icon="hide" hidden>@include('components.icon', ['name' => 'eye-off', 'size' => 17])</span>
            </button>
        </div>
        @error('password')<span class="field-error">{{ $message }}</span>@enderror
        <label for="password_confirmation">Confirmar contraseña</label>
        <div class="password-field">
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
            <button class="password-toggle" type="button" data-password-toggle aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña">
                <span data-password-icon="show">@include('components.icon', ['name' => 'eye', 'size' => 17])</span>
                <span data-password-icon="hide" hidden>@include('components.icon', ['name' => 'eye-off', 'size' => 17])</span>
            </button>
        </div>
        <span class="field-hint">Usa al menos 12 caracteres. Comparte las credenciales de forma privada.</span>

        <div class="user-form-actions">
            <button class="button button-red" type="submit">{{ $user->exists ? 'Guardar cambios' : 'Crear perfil' }} @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</button>
            <a class="button button-quiet" href="{{ route('admin.users.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
