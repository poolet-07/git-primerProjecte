@extends('layouts.usuari')

@section('title', 'Inicio')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Hola, {{ $usuari->nom }}</h1>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Comité de Expertos</h2>

        @if ($metge?->comite_experts)
            <p>Eres miembro del Comité de Expertos.</p>
            <p><a href="{{ route('metge.presentacions.index') }}" class="btn btn--secondary">Acceder a la documentación</a></p>
        @else
            <p>
                La documentación de las presentaciones está reservada a los miembros del Comité de Expertos.
                Si quieres formar parte del comité, contacta con la asociación.
            </p>
        @endif
    </div>

    <div class="page-head">
        <div>
            <h2 class="section-title">Publicaciones recientes</h2>
        </div>
        <a href="{{ route('metge.publicacions.index') }}" class="btn btn--secondary btn--sm">Ver todas</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Título</th>
                    <th>Revista</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($publicacionsRecents as $publicacio)
                    <tr>
                        <td>{{ $publicacio->any }}</td>
                        <td>{{ $publicacio->titol }}</td>
                        <td>{{ $publicacio->revista }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="table__empty">Todavía no hay ninguna publicación.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
