@extends('layouts.usuari')

@section('title', 'Presentacions')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Presentacions</h1>
        </div>
    </div>

    @unless ($potVeureDocumentacio)
        <div class="card">
            <p>
                La documentació de les presentacions està reservada als membres del Comitè d'Experts.
                Si vols formar part del comitè, contacta amb l'associació.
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

                <h3 class="section-title">Documents</h3>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Tipus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($presentacio->documents_pre as $document)
                                <tr>
                                    <td><a href="{{ route('documents-pre.download', $document) }}">{{ $document->nom_original }}</a></td>
                                    <td>
                                        @switch($document->tipus)
                                            @case('presentacio') Presentació @break
                                            @case('acta') Acta @break
                                            @case('ordre_del_dia') Ordre del dia @break
                                        @endswitch
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="table__empty">No hi ha documents.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="section-title">Fotos</h3>
                @if ($presentacio->fotos_pre->isNotEmpty())
                    <div class="gallery">
                        @foreach ($presentacio->fotos_pre as $foto)
                            <img src="{{ route('fotos-pre.download', $foto) }}" alt="Foto de la presentació">
                        @endforeach
                    </div>
                @else
                    <p>No hi ha fotos.</p>
                @endif
            </div>
        @empty
            <div class="card">
                <p>Encara no hi ha cap presentació.</p>
            </div>
        @endforelse
    @endunless
@endsection
