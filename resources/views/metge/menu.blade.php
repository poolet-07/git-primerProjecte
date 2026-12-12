@extends('layouts.usuari')

@section('title', 'Metge')

@section('content')
    <h1>Àrea de metge</h1>

    <ul>
        <li><a href="{{ route('metge.presentacions.index') }}">Presentacions</a></li>
    </ul>
@endsection
