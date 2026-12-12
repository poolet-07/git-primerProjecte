<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar administrador</title>
</head>
<body>
    <h1>Editar administrador</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p>Usuario: {{ $admin->user }}</p>

    <form action="{{ route('admin.administradors.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="pwd">Nueva password:</label>
        <input id="pwd" type="password" name="pwd" required maxlength="255">

        <button type="submit">Enviar</button>
    </form>

    <p>
        <a href="{{ route('admin.administradors.show', $admin) }}">Volver al detalle</a> ·
        <a href="{{ route('admin.administradors.index') }}">Listado</a>
    </p>
</body>
</html>
