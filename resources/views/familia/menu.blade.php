<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Família</title>
</head>
<body>
    <h1>Àrea de família</h1>

    <p>
        Sessió iniciada com a <strong>{{ $usuari->nom }}</strong>
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Tancar sessió</button>
    </form>
</body>
</html>
