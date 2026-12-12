@extends('layouts.usuari')

@section('title', 'Inici')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Hola, {{ $usuari->nom }}</h1>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Comitè d'Experts</h2>

        @if ($metge?->comite_experts)
            <p>Ets membre del Comitè d'Experts.</p>
            <p><a href="{{ route('metge.presentacions.index') }}" class="btn btn--secondary">Accedir a la documentació</a></p>
        @else
            <p>
                La documentació de les presentacions està reservada als membres del Comitè d'Experts.
                Si vols formar part del comitè, contacta amb l'associació.
            </p>
        @endif
    </div>

    <div class="page-head">
        <div>
            <h2 class="section-title">Publicacions recents</h2>
        </div>
        <a href="{{ route('metge.publicacions.index') }}" class="btn btn--secondary btn--sm">Veure-les totes</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Any</th>
                    <th>Títol</th>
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
                        <td colspan="3" class="table__empty">Encara no hi ha cap publicació.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
