<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar médico</title>
</head>
<body>
    <h1>Editar médico</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.metges.update', $metge) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $metge->usuari->nom) }}" required maxlength="100">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu', $metge->usuari->correu) }}" required maxlength="255">

        <label for="telefon">Teléfono:</label>
        <input id="telefon" type="text" name="telefon" value="{{ old('telefon', $metge->usuari->telefon) }}" required maxlength="20">

        <label for="hospital">Hospital:</label>
        <input id="hospital" type="text" name="hospital" value="{{ old('hospital', $metge->hospital) }}" required maxlength="255">

        <label for="comite_experts">
            <input id="comite_experts" type="checkbox" name="comite_experts" value="1" {{ old('comite_experts', $metge->comite_experts) ? 'checked' : '' }}>
            Miembro del Comité de Expertos
        </label>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.metges.index') }}">Volver al listado</a></p>
</body>
</html>
