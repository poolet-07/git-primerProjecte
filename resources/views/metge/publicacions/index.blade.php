@extends('layouts.usuari')

@section('title', 'Publicaciones')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Publicaciones científicas</h1>
        </div>
    </div>

    @php
        $anys = $publicacions->pluck('any')->unique()->sort()->values();
        $revistes = $publicacions->pluck('revista')->unique()->sort()->values();
        $autors = $publicacions->pluck('autor')->unique()->sort()->values();
    @endphp

    <div class="card filters">
        <div class="field">
            <label for="filtre_any">Filtrar por año:</label>
            <select id="filtre_any" onchange="filtrarPublicacions()">
                <option value="">Todos</option>
                @foreach ($anys as $any)
                    <option value="{{ $any }}">{{ $any }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="filtre_revista">Filtrar por revista:</label>
            <select id="filtre_revista" onchange="filtrarPublicacions()">
                <option value="">Todas</option>
                @foreach ($revistes as $revista)
                    <option value="{{ $revista }}">{{ $revista }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="filtre_autor">Filtrar por autor:</label>
            <select id="filtre_autor" onchange="filtrarPublicacions()">
                <option value="">Todos</option>
                @foreach ($autors as $autor)
                    <option value="{{ $autor }}">{{ $autor }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Autor</th>
                    <th>Título</th>
                    <th>Revista</th>
                    <th>URL</th>
                </tr>
            </thead>
            <tbody id="publicacions_tbody">
                @forelse ($publicacions as $publicacio)
                    <tr data-any="{{ $publicacio->any }}" data-revista="{{ $publicacio->revista }}" data-autor="{{ $publicacio->autor }}">
                        <td>{{ $publicacio->any }}</td>
                        <td>{{ $publicacio->autor }}</td>
                        <td>{{ $publicacio->titol }}</td>
                        <td>{{ $publicacio->revista }}</td>
                        <td><a href="{{ $publicacio->url }}" target="_blank">{{ $publicacio->url }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table__empty">Todavía no hay ninguna publicación.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function filtrarPublicacions() {
            const any = document.getElementById('filtre_any').value;
            const revista = document.getElementById('filtre_revista').value;
            const autor = document.getElementById('filtre_autor').value;

            document.querySelectorAll('#publicacions_tbody tr[data-any]').forEach((fila) => {
                const coincideAny = any === '' || fila.dataset.any === any;
                const coincideRevista = revista === '' || fila.dataset.revista === revista;
                const coincideAutor = autor === '' || fila.dataset.autor === autor;

                fila.style.display = coincideAny && coincideRevista && coincideAutor ? '' : 'none';
            });
        }
    </script>
@endsection
