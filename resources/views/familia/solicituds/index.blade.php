@extends('layouts.usuari')

@section('title', 'Les meves sol·licituds')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Les meves sol·licituds</h1>
        </div>
        <a href="{{ route('familia.solicituds.create') }}" class="btn btn--primary">Nova sol·licitud</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Servei</th>
                    <th>Estat</th>
                    <th>Data</th>
                    <th>Comentari</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($solicituds as $solicitud)
                    <tr>
                        <td>{{ $solicitud->servei->tipus }}</td>
                        <td>
                            <span class="badge badge--{{ $solicitud->estat }}">
                                @switch($solicitud->estat)
                                    @case('pendent') Pendent @break
                                    @case('tramitada') Tramitada al professional @break
                                    @case('tancada') Tancada @break
                                @endswitch
                            </span>
                        </td>
                        <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>{{ $solicitud->observacions ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table__empty">Encara no has fet cap sol·licitud.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
