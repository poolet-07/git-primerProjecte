<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Usuari')</title>
    @vite('resources/css/usuari.css')
</head>
<body>
    <header>
        <p>Sessió iniciada com a <strong>{{ auth('usuari')->user()->nom }}</strong></p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Tancar sessió</button>
        </form>
    </header>

    <nav>
        <ul>
            @if (auth('usuari')->user()->rol === 'familia')
                <li><a href="{{ route('familia.menu') }}">Inicio</a></li>
                <li><a href="{{ route('familia.solicituds.index') }}">Solicitudes</a></li>
            @elseif (auth('usuari')->user()->rol === 'metge')
                <li><a href="{{ route('metge.menu') }}">Inicio</a></li>
                <li><a href="{{ route('metge.publicacions.index') }}">Publicaciones</a></li>
            @endif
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
