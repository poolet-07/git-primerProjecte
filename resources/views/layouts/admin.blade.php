<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    @vite('resources/css/admin.css')
</head>
<body>
    <header>
        <p>Sesión iniciada como <strong>{{ auth('admin')->user()->user }}</strong></p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </header>

    <nav>
        <ul>
            <li><a href="{{ route('admin.menu') }}">Inicio</a></li>
            <li><a href="{{ route('admin.administradors.index') }}">Administradores</a></li>
            <li><a href="{{ route('admin.metges.index') }}">Médicos</a></li>
            <li><a href="{{ route('admin.families.index') }}">Familias</a></li>
            <li><a href="{{ route('admin.pacients.index') }}">Pacientes</a></li>
            <li><a href="{{ route('admin.presentacions.index') }}">Presentaciones</a></li>
            <li><a href="{{ route('admin.trobades.index') }}">Trobades</a></li>
        </ul>
    </nav>

    <main>
        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>
