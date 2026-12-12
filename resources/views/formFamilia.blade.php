<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de familias</title>
</head>
<body>
    <h1>Alta de familias</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.families.store') }}" method="POST">
        @csrf

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">

        <label for="pwd">Password:</label>
        <input id="pwd" type="password" name="pwd" required minlength="8" maxlength="255">

        <label for="telefon">Teléfono:</label>
        <input id="telefon" type="text" name="telefon" value="{{ old('telefon') }}" required maxlength="20">

        <label for="poblacio">Población:</label>
        <input id="poblacio" type="text" name="poblacio" value="{{ old('poblacio') }}" required maxlength="255">

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.families.index') }}">Volver al listado</a></p>
</body>
</html>
