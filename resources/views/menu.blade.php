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
        <li><a href="{{ route('admin.administradors.index') }}">Listado de administradores</a></li>
        <li><a href="{{ route('admin.administradors.create') }}">Alta de administradores</a></li>
        <li><a href="{{ route('admin.metges.index') }}">Listado de médicos</a></li>
        <li><a href="{{ route('admin.metges.create') }}">Alta de médicos</a></li>
        <li><a href="{{ route('admin.families.index') }}">Listado de familias</a></li>
        <li><a href="{{ route('admin.families.create') }}">Alta de familias</a></li>
        <li><a href="{{ route('admin.presentacions.index') }}">Presentaciones</a></li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
