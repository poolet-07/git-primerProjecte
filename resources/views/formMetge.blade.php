<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de médicos</title>
</head>
<body>
    <h1>Alta de médicos</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.metges.store') }}" method="POST">
        @csrf

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">

        <label for="pwd">Password:</label>
        <input id="pwd" type="password" name="pwd" required minlength="8" maxlength="255">

        <label for="telefon">Teléfono:</label>
        <input id="telefon" type="text" name="telefon" value="{{ old('telefon') }}" required maxlength="20">

        <label for="hospital">Hospital:</label>
        <input id="hospital" type="text" name="hospital" value="{{ old('hospital') }}" required maxlength="255">

        <label for="comite_experts">
            <input id="comite_experts" type="checkbox" name="comite_experts" value="1" {{ old('comite_experts') ? 'checked' : '' }}>
            Miembro del Comité de Expertos
        </label>

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.metges.index') }}">Volver al listado</a></p>
</body>
</html>
