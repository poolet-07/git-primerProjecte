@extends('layouts.admin')

@section('title', 'Llistat de sol·licituds')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de sol·licituds</h1>
        </div>
    </div>

    @php
        $estats = ['pendent' => 'Pendent', 'tramitada' => 'Tramitada al professional', 'tancada' => 'Tancada'];
        $familiesNoms = $solicituds->map(fn ($solicitud) => $solicitud->familia->usuari->nom)->unique()->sort()->values();
    @endphp

    <div class="card filters">
        <div class="field">
            <label for="filtre_estat">Filtrar per estat:</label>
            <select id="filtre_estat" onchange="filtrarSolicituds()">
                <option value="">Tots</option>
                @foreach ($estats as $valor => $etiqueta)
                    <option value="{{ $valor }}">{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="filtre_familia">Filtrar per família:</label>
            <select id="filtre_familia" onchange="filtrarSolicituds()">
                <option value="">Totes</option>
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
                    <th>Família</th>
                    <th>Servei</th>
                    <th>Estat</th>
                    <th>Data</th>
                    <th>Comentari</th>
                    <th>Accions</th>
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
                                <button type="submit" class="btn btn--sm btn--primary">Desar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table__empty">Encara no hi ha cap sol·licitud.</td>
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
