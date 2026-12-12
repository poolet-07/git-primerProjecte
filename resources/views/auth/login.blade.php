<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required>

        <label for="pwd">Contraseña:</label>
        <input id="pwd" type="password" name="pwd" required>

        <button type="submit">Entrar</button>
    </form>

    <p><a href="{{ route('password.request') }}">¿Has olvidado tu contraseña?</a></p>
</body>
</html>
