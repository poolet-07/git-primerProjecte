@extends('layouts.usuari')

@section('title', 'Inicio')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Hola, {{ $usuari->nom }}</h1>
            <p class="page-subtitle">Este es el resumen de tu familia.</p>
        </div>
        <a href="{{ route('familia.solicituds.create') }}" class="btn btn--primary">Nueva solicitud</a>
    </div>

    <div class="summary-cards">
        <div class="card summary-card">
            <span class="summary-card__label">Pendientes</span>
            <span class="summary-card__value">{{ $pendents }}</span>
        </div>

        <div class="card summary-card">
            <span class="summary-card__label">Tramitadas</span>
            <span class="summary-card__value">{{ $tramitades }}</span>
        </div>

        <div class="card summary-card">
            <span class="summary-card__label">Cerradas</span>
            <span class="summary-card__value">{{ $tancades }}</span>
        </div>
    </div>

    <div class="page-head">
        <div>
            <h2 class="section-title">Tus últimas solicitudes</h2>
        </div>
        <a href="{{ route('familia.solicituds.index') }}" class="btn btn--secondary btn--sm">Ver todas</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Fecha</th>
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
                        <td colspan="3" class="table__empty">Todavía no has hecho ninguna solicitud.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 class="section-title">Próxima trobada</h2>
        @if ($properaTrobada)
            <p>{{ $properaTrobada->data->format('d/m/Y') }} — {{ $properaTrobada->hora }} · {{ $properaTrobada->ciutat }}</p>
            <p>{{ $properaTrobada->descripcio }}</p>
        @else
            <p>No hay ninguna trobada programada.</p>
        @endif
    </div>
@endsection
