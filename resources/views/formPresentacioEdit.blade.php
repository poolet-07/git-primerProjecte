<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar presentación</title>
</head>
<body>
    <h1>Editar presentación</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.presentacions.update', $presentacio) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="titol">Título:</label>
        <input id="titol" type="text" name="titol" value="{{ old('titol', $presentacio->titol) }}" required maxlength="255">

        <label for="ponent">Ponente:</label>
        <input id="ponent" type="text" name="ponent" value="{{ old('ponent', $presentacio->ponent) }}" required maxlength="100">

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data', $presentacio->data->format('Y-m-d')) }}" required>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.presentacions.show', $presentacio) }}">Volver al detalle</a></p>
</body>
</html>
