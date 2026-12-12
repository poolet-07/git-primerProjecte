@extends('layouts.admin')

@section('title', 'Listado de pacientes')

@section('content')
    <h1>Listado de pacientes</h1>

    <ul>
        @foreach ($pacients as $pacient)
            <li>{{ $pacient->nom }}</li>
        @endforeach
    </ul>
@endsection
