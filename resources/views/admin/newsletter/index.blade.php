@extends('admin.layout')

@section('title', 'Boletín')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">LECTORES QUE QUIEREN SABER MÁS</span><h1>Tu boletín</h1><p>Personas que aceptaron recibir noticias y novedades de Click 21.</p></div>
    </div>
    <section class="admin-panel">
        <div class="panel-heading">
            <div><span class="eyebrow">SUSCRIPCIONES</span><h2>{{ $subscribers->total() }} {{ $subscribers->total() === 1 ? 'lector' : 'lectores' }}</h2></div>
            <span class="field-hint">Quita cualquier dirección cuando lo soliciten.</span>
        </div>
        <div class="table-wrap">
            <table class="article-table">
                <thead><tr><th>Correo electrónico</th><th>Fecha de suscripción</th><th><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody>
                    @forelse($subscribers as $subscriber)
                        <tr>
                            <td>{{ $subscriber->email }}</td>
                            <td>{{ $subscriber->subscribed_at->translatedFormat('d M Y') }}</td>
                            <td class="table-actions">
                                <form action="{{ route('admin.newsletter.destroy', $subscriber) }}" method="post" data-confirm="¿Eliminar {{ $subscriber->email }} de la lista del boletín?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-action icon-action-danger" type="submit">Eliminar correo</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty-admin"><h2>Pronto llegarán nuevos lectores.</h2><p>Quienes se suscriban desde el pie de página aparecerán aquí.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $subscribers->links() }}</div>
    </section>
@endsection
