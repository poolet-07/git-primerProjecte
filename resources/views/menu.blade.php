<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="{{route('admin.index')}}">Listado de administradores</a>
    <a href="{{route('admin.create')}}">Alta de administradores</a>
    <form action="{{ route('logout') }}" method="POST">
    @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</form>
</body>
</html>