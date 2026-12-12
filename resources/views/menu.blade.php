<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Panel de Control</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <p>
        Sesión iniciada como <strong>{{ $admin->user }}</strong>
    </p>

    <ul>
        <li><a href="{{ route('admin.index') }}">Listado de administradores</a></li>
        <li><a href="{{ route('admin.create') }}">Alta de administradores</a></li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
