@extends('layouts.usuari')

@section('title', 'Inici')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Hola, {{ $usuari->nom }}</h1>
            <p class="page-subtitle">Aquest és el resum de la teva família.</p>
        </div>
        <a href="{{ route('familia.solicituds.create') }}" class="btn btn--primary">Nova sol·licitud</a>
    </div>

    <div class="summary-cards">
        <div class="card summary-card">
            <span class="summary-card__label">Pendents</span>
            <span class="summary-card__value">{{ $pendents }}</span>
        </div>

        <div class="card summary-card">
            <span class="summary-card__label">Tramitades</span>
            <span class="summary-card__value">{{ $tramitades }}</span>
        </div>

        <div class="card summary-card">
            <span class="summary-card__label">Tancades</span>
            <span class="summary-card__value">{{ $tancades }}</span>
        </div>
    </div>

    <div class="page-head">
        <div>
            <h2 class="section-title">Les teves últimes sol·licituds</h2>
        </div>
        <a href="{{ route('familia.solicituds.index') }}" class="btn btn--secondary btn--sm">Veure-les totes</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Servei</th>
                    <th>Estat</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ultimesSolicituds as $solicitud)
                    <tr>
                        <td>{{ $solicitud->servei->tipus }}</td>
                        <td><span class="badge badge--{{ $solicitud->estat }}">{{ $estatsEtiquetes[$solicitud->estat] }}</span></td>
                        <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="table__empty">Encara no has fet cap sol·licitud.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 class="section-title">Propera trobada</h2>
        @if ($properaTrobada)
            <p>{{ $properaTrobada->data->format('d/m/Y') }} — {{ $properaTrobada->hora }} · {{ $properaTrobada->ciutat }}</p>
            <p>{{ $properaTrobada->descripcio }}</p>
        @else
            <p>No hi ha cap trobada programada.</p>
        @endif
    </div>
@endsection
