@extends('layouts.usuari')

@section('title', 'Documentación reservada')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Documentación reservada</h1>
        </div>
    </div>

    <div class="card">
        <p>
            Esta documentación está reservada a los miembros del Comité de Expertos.
            Si quieres formar parte del comité, contacta con la asociación.
        </p>
    </div>

    <p><a href="{{ route('metge.presentacions.index') }}" class="btn btn--secondary btn--sm">Volver</a></p>
@endsection
