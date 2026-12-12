@extends('layouts.usuari')

@section('title', 'Documentació reservada')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Documentació reservada</h1>
        </div>
    </div>

    <div class="card">
        <p>
            Aquesta documentació està reservada als membres del Comitè d'Experts.
            Si vols formar part del comitè, contacta amb l'associació.
        </p>
    </div>

    <p><a href="{{ route('metge.presentacions.index') }}" class="btn btn--secondary btn--sm">Tornar</a></p>
@endsection
