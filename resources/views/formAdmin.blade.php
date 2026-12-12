<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de administradores</title>
</head>
<body>
    <h1>Alta de administradores</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.administradors.store') }}" method="POST">
        @csrf

        <label for="user">Usuario:</label>
        <input id="user" type="text" name="user" value="{{ old('user') }}" required maxlength="50">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">

        <label for="pwd">Password:</label>
        <input id="pwd" type="password" name="pwd" required maxlength="255">

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.menu') }}">Volver al menu</a></p>
</body>
</html>
