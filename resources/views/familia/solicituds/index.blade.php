@extends('layouts.usuari')

@section('content')
    <h1>Mis solicitudes</h1>

    <a href="{{ route('familia.solicituds.create') }}">Nueva solicitud</a>

    <table>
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
                        @switch($solicitud->estat)
                            @case('pendent') Pendiente @break
                            @case('tramitada') Tramitada al profesional @break
                            @case('tancada') Cerrada @break
                        @endswitch
                    </td>
                    <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                    <td>{{ $solicitud->observacions ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavía no has hecho ninguna solicitud.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection