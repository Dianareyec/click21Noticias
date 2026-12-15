@extends('admin.layout')

@section('title', 'Perfiles del equipo')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">ACCESOS Y PERMISOS</span><h1>Perfiles del equipo</h1><p>Asigna a cada persona las herramientas que necesita.</p></div>
        <a class="button button-red" href="{{ route('admin.users.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 15]) Crear perfil</a>
    </div>
    <section class="admin-panel admin-record-panel">
        <div class="panel-heading">
            <div><span class="eyebrow">EQUIPO EDITORIAL</span><h2>Perfiles registrados</h2></div>
            @include('admin.partials.search-form', [
                'action' => route('admin.users.index'),
                'clearUrl' => route('admin.users.index'),
                'inputId' => 'user-search',
                'label' => 'Buscar perfiles',
                'placeholder' => 'Nombre o correo electrónico',
                'search' => $search,
            ])
        </div>
        <div class="admin-record-list">
            @forelse($users as $user)
                <article class="admin-record-card user-record-card">
                    <div class="admin-record-primary">
                        <span class="admin-record-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div class="admin-record-copy">
                            <strong class="admin-record-title">{{ $user->name }}</strong>
                            <small>{{ $user->email }}</small>
                        </div>
                    </div>
                    <dl class="admin-record-details">
                        <div><dt>Perfil</dt><dd><span class="role-badge">{{ $user->roleLabel() }}</span></dd></div>
                    </dl>
                    <div class="admin-record-actions">
                        <a class="icon-action" href="{{ route('admin.users.edit', $user) }}">Editar perfil</a>
                    </div>
                </article>
            @empty
                <div class="empty-admin">
                    <h2>{{ $search !== '' ? 'No encontramos perfiles con esa búsqueda.' : 'Aún no hay perfiles registrados.' }}</h2>
                    <p>{{ $search !== '' ? 'Prueba con otro nombre o correo electrónico.' : 'Crea un perfil para dar acceso al equipo editorial.' }}</p>
                    @if($search !== '')
                        <a class="button button-outline" href="{{ route('admin.users.index') }}">Limpiar búsqueda</a>
                    @else
                        <a class="button button-red" href="{{ route('admin.users.create') }}">Crear perfil @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                    @endif
                </div>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $users->links() }}</div>
    </section>
@endsection
