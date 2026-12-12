@extends('layouts.admin')

@section('title', 'Listado de solicitudes')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de solicitudes</h1>
        </div>
    </div>

    @php
        $estats = ['pendent' => 'Pendiente', 'tramitada' => 'Tramitada al profesional', 'tancada' => 'Cerrada'];
        $familiesNoms = $solicituds->map(fn ($solicitud) => $solicitud->familia->usuari->nom)->unique()->sort()->values();
    @endphp

    <div class="card filters">
        <div class="field">
            <label for="filtre_estat">Filtrar por estado:</label>
            <select id="filtre_estat" onchange="filtrarSolicituds()">
                <option value="">Todos</option>
                @foreach ($estats as $valor => $etiqueta)
                    <option value="{{ $valor }}">{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="filtre_familia">Filtrar por familia:</label>
            <select id="filtre_familia" onchange="filtrarSolicituds()">
                <option value="">Todas</option>
                @foreach ($familiesNoms as $nom)
                    <option value="{{ $nom }}">{{ $nom }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Familia</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Comentario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="solicituds_tbody">
                @forelse ($solicituds as $solicitud)
                    <tr data-estat="{{ $solicitud->estat }}" data-familia="{{ $solicitud->familia->usuari->nom }}">
                        <td>{{ $solicitud->familia->usuari->nom }}</td>
                        <td>{{ $solicitud->servei->tipus }}</td>
                        <td><span class="badge badge--{{ $solicitud->estat }}">{{ $estats[$solicitud->estat] }}</span></td>
                        <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>{{ $solicitud->observacions ?? '—' }}</td>
                        <td class="table__actions">
                            <form action="{{ route('admin.solicituds.update', $solicitud) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="estat">
                                    @foreach ($estats as $valor => $etiqueta)
                                        <option value="{{ $valor }}" @selected($solicitud->estat === $valor)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn--sm btn--primary">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table__empty">Todavía no hay ninguna solicitud.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function filtrarSolicituds() {
            const estat = document.getElementById('filtre_estat').value;
            const familia = document.getElementById('filtre_familia').value;

            document.querySelectorAll('#solicituds_tbody tr[data-estat]').forEach((fila) => {
                const coincideEstat = estat === '' || fila.dataset.estat === estat;
                const coincideFamilia = familia === '' || fila.dataset.familia === familia;

                fila.style.display = coincideEstat && coincideFamilia ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const parametros = new URLSearchParams(window.location.search);
            const estat = parametros.get('estat');

            if (estat) {
                document.getElementById('filtre_estat').value = estat;
            }

            filtrarSolicituds();
        });
    </script>
@endsection
