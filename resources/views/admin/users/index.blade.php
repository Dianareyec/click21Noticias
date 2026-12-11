@extends('admin.layout')

@section('title', 'Perfiles del equipo')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">ACCESOS Y PERMISOS</span><h1>Perfiles del equipo</h1><p>Asigna a cada persona las herramientas que necesita.</p></div>
        <a class="button button-red" href="{{ route('admin.users.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 15]) Crear perfil</a>
    </div>
    <section class="admin-panel">
        <div class="table-wrap user-table-wrap">
            <table class="article-table user-table">
                <thead><tr><th>Persona</th><th>Correo</th><th>Perfil</th><th><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="role-badge">{{ $user->roleLabel() }}</span></td>
                            <td><a class="icon-action" href="{{ route('admin.users.edit', $user) }}">Editar perfil</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $users->links() }}</div>
    </section>
@endsection
