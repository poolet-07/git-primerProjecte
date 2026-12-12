@extends('layouts.usuari')

@section('title', 'Nueva solicitud')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Nueva solicitud</h1>
        </div>
    </div>

    <form action="{{ route('familia.solicituds.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="servei_id">Servicio:</label>
            <select id="servei_id" name="servei_id" required>
                <option value="" @selected(old('servei_id') === null) disabled>Elige un servicio</option>
                @foreach ($serveis as $servei)
                    <option value="{{ $servei->servei_id }}" @selected(old('servei_id') == $servei->servei_id)>
                        {{ $servei->tipus }}
                    </option>
                @endforeach
            </select>
            @error('servei_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="observacions">Comentario:</label>
            <textarea id="observacions" name="observacions" maxlength="1000">{{ old('observacions') }}</textarea>
            @error('observacions')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar solicitud</button>
            <a href="{{ route('familia.solicituds.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
