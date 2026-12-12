@extends('layouts.usuari')

@section('title', 'Presentaciones')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Presentaciones</h1>
        </div>
    </div>

    @unless ($potVeureDocumentacio)
        <div class="card">
            <p>
                La documentación de las presentaciones está reservada a los miembros del Comité de Expertos.
                Si quieres formar parte del comité, contacta con la asociación.
            </p>
        </div>
    @else
        @forelse ($presentacions as $presentacio)
            <div class="card">
                <div class="page-head">
                    <div>
                        <h2 class="section-title">{{ $presentacio->titol }}</h2>
                        <p class="page-subtitle">{{ $presentacio->ponent }} — {{ $presentacio->data->format('d/m/Y') }}</p>
                    </div>
                </div>

                <h3 class="section-title">Documentos</h3>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Documento</th>
                                <th>Tipo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($presentacio->documents_pre as $document)
                                <tr>
                                    <td><a href="{{ route('documents-pre.download', $document) }}">{{ $document->nom_original }}</a></td>
                                    <td>
                                        @switch($document->tipus)
                                            @case('presentacio') Presentación @break
                                            @case('acta') Acta @break
                                            @case('ordre_del_dia') Orden del día @break
                                        @endswitch
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="table__empty">No hay documentos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="section-title">Fotos</h3>
                @if ($presentacio->fotos_pre->isNotEmpty())
                    <div class="gallery">
                        @foreach ($presentacio->fotos_pre as $foto)
                            <img src="{{ route('fotos-pre.download', $foto) }}" alt="Foto de la presentación">
                        @endforeach
                    </div>
                @else
                    <p>No hay fotos.</p>
                @endif
            </div>
        @empty
            <div class="card">
                <p>Todavía no hay ninguna presentación.</p>
            </div>
        @endforelse
    @endunless
@endsection
