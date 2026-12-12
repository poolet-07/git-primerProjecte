@extends('layouts.admin')

@section('title', 'Editar familia')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar familia</h1>
        </div>
    </div>

    <form action="{{ route('admin.families.update', $familia) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="nom">Nombre:</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom', $familia->usuari->nom) }}" required maxlength="100">
            @error('nom')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="correu">Correo:</label>
            <input id="correu" type="email" name="correu" value="{{ old('correu', $familia->usuari->correu) }}" required maxlength="255">
            @error('correu')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="telefon">Teléfono:</label>
            <input id="telefon" type="text" name="telefon" value="{{ old('telefon', $familia->usuari->telefon) }}" required maxlength="20">
            @error('telefon')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="poblacio">Población:</label>
            <input id="poblacio" type="text" name="poblacio" value="{{ old('poblacio', $familia->poblacio) }}" required maxlength="255">
            @error('poblacio')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <fieldset>
            <legend>Consentimientos</legend>

            <div class="field field--check">
                <input id="consent_fotos" type="checkbox" name="consent_fotos" value="1" {{ old('consent_fotos', $familia->consent_fotos) ? 'checked' : '' }}>
                <label for="consent_fotos">Fotos</label>
            </div>
            @if ($familia->consent_fotos_at)
                <p class="field-help">Último cambio: {{ $familia->consent_fotos_at->format('d/m/Y H:i') }}</p>
            @endif

            <div class="field field--check">
                <input id="consent_whatsapp" type="checkbox" name="consent_whatsapp" value="1" {{ old('consent_whatsapp', $familia->consent_whatsapp) ? 'checked' : '' }}>
                <label for="consent_whatsapp">WhatsApp</label>
            </div>
            @if ($familia->consent_whatsapp_at)
                <p class="field-help">Último cambio: {{ $familia->consent_whatsapp_at->format('d/m/Y H:i') }}</p>
            @endif

            <div class="field field--check">
                <input id="consent_dades" type="checkbox" name="consent_dades" value="1" {{ old('consent_dades', $familia->consent_dades) ? 'checked' : '' }}>
                <label for="consent_dades">Dades</label>
            </div>
            @if ($familia->consent_dades_at)
                <p class="field-help">Último cambio: {{ $familia->consent_dades_at->format('d/m/Y H:i') }}</p>
            @endif
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Guardar</button>
            <a href="{{ route('admin.families.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
