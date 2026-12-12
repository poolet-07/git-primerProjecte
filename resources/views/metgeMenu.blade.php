<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metge</title>
</head>
<body>
    <h1>Àrea de metge</h1>

    <p>
        Sessió iniciada com a <strong>{{ $usuari->nom }}</strong>
    </p>

    <ul>
        <li><a href="{{ route('metge.presentacions.index') }}">Presentacions</a></li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Tancar sessió</button>
    </form>
</body>
</html>
