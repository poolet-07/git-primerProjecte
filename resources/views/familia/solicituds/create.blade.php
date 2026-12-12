@extends('layouts.usuari')

@section('content')
    <h1>Nueva solicitud</h1>

    <form action="{{ route('familia.solicituds.store') }}" method="POST">
        @csrf

        <label for="servei_id">Servicio:</label>
        <select id="servei_id" name="servei_id" required>
            @foreach ($serveis as $servei)
                <option value="{{ $servei->servei_id }}" @selected(old('servei_id') == $servei->servei_id)>
                    {{ $servei->tipus }}
                </option>
            @endforeach
        </select>

        <label for="observacions">Comentario:</label>
        <textarea id="observacions" name="observacions" maxlength="1000">{{ old('observacions') }}</textarea>

        <button type="submit">Enviar solicitud</button>
    </form>

    <p><a href="{{ route('familia.solicituds.index') }}">Volver al listado</a></p>
@endsection
