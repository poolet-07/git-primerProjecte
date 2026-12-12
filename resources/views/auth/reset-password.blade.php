<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
</head>
<body>
    <h1>Restablecer contraseña</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu', $correu) }}" required>

        <label for="pwd">Nueva contraseña:</label>
        <input id="pwd" type="password" name="pwd" required minlength="8">

        <label for="pwd_confirmation">Confirmar contraseña:</label>
        <input id="pwd_confirmation" type="password" name="pwd_confirmation" required minlength="8">

        <button type="submit">Restablecer</button>
    </form>
</body>
</html>
