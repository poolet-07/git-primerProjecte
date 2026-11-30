<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Login User</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label for="usuario">Usuario o correo:</label>
        <input id="usuario" type="text" name="usuario" value="{{ old('usuario') }}" required>

        <label for="password">Contraseña:</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
