<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar familia</title>
</head>
<body>
    <h1>Editar familia</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.families.update', $familia) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $familia->usuari->nom) }}" required maxlength="100">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu', $familia->usuari->correu) }}" required maxlength="255">

        <label for="telefon">Teléfono:</label>
        <input id="telefon" type="text" name="telefon" value="{{ old('telefon', $familia->usuari->telefon) }}" required maxlength="20">

        <label for="poblacio">Población:</label>
        <input id="poblacio" type="text" name="poblacio" value="{{ old('poblacio', $familia->poblacio) }}" required maxlength="255">

        <fieldset>
            <legend>Consentimientos</legend>

            <label for="consent_fotos">
                <input id="consent_fotos" type="checkbox" name="consent_fotos" value="1" {{ old('consent_fotos', $familia->consent_fotos) ? 'checked' : '' }}>
                Fotos
            </label>
            @if ($familia->consent_fotos_at)
                <small>Último cambio: {{ $familia->consent_fotos_at->format('d/m/Y H:i') }}</small>
            @endif

            <label for="consent_whatsapp">
                <input id="consent_whatsapp" type="checkbox" name="consent_whatsapp" value="1" {{ old('consent_whatsapp', $familia->consent_whatsapp) ? 'checked' : '' }}>
                WhatsApp
            </label>
            @if ($familia->consent_whatsapp_at)
                <small>Último cambio: {{ $familia->consent_whatsapp_at->format('d/m/Y H:i') }}</small>
            @endif

            <label for="consent_dades">
                <input id="consent_dades" type="checkbox" name="consent_dades" value="1" {{ old('consent_dades', $familia->consent_dades) ? 'checked' : '' }}>
                Dades
            </label>
            @if ($familia->consent_dades_at)
                <small>Último cambio: {{ $familia->consent_dades_at->format('d/m/Y H:i') }}</small>
            @endif
        </fieldset>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.families.index') }}">Volver al listado</a></p>
</body>
</html>
