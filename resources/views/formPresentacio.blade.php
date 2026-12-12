<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva presentación</title>
</head>
<body>
    <h1>Nueva presentación</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.presentacions.store') }}" method="POST">
        @csrf

        <label for="titol">Título:</label>
        <input id="titol" type="text" name="titol" value="{{ old('titol') }}" required maxlength="255">

        <label for="ponent">Ponente:</label>
        <input id="ponent" type="text" name="ponent" value="{{ old('ponent') }}" required maxlength="100">

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data') }}" required>

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.presentacions.index') }}">Volver al listado</a></p>
</body>
</html>
