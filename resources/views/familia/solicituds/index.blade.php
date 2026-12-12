@extends('layouts.usuari')

@section('title', 'Mis solicitudes')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mis solicitudes</h1>
        </div>
        <a href="{{ route('familia.solicituds.create') }}" class="btn btn--primary">Nueva solicitud</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Comentario</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($solicituds as $solicitud)
                    <tr>
                        <td>{{ $solicitud->servei->tipus }}</td>
                        <td>
                            <span class="badge badge--{{ $solicitud->estat }}">
                                @switch($solicitud->estat)
                                    @case('pendent') Pendiente @break
                                    @case('tramitada') Tramitada al profesional @break
                                    @case('tancada') Cerrada @break
                                @endswitch
                            </span>
                        </td>
                        <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>{{ $solicitud->observacions ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table__empty">Todavía no has hecho ninguna solicitud.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
