<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    @vite('resources/css/admin.css')
</head>
<body>
    <header class="app-header">
        <a href="{{ route('admin.menu') }}" class="app-brand">
            <span class="app-brand__mark">LAL</span>
            <span class="app-brand__text">
                <span class="app-brand__name">LAL-D</span>
                <span class="app-brand__sub">Intranet · Administración</span>
            </span>
        </a>

        <div class="app-session">
            <span>Sesión iniciada como <strong>{{ auth('admin')->user()->user }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn--secondary">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <div class="app-shell">
        <nav class="app-nav">
            <ul class="app-nav__list">
                <li>
                    <a href="{{ route('admin.menu') }}" class="app-nav__link" @if (request()->routeIs('admin.menu')) aria-current="page" @endif>Inicio</a>
                </li>

                <li class="app-nav__group">Personas</li>
                <li>
                    <a href="{{ route('admin.administradors.index') }}" class="app-nav__link" @if (request()->routeIs('admin.administradors.*')) aria-current="page" @endif>Administradores</a>
                </li>
                <li>
                    <a href="{{ route('admin.metges.index') }}" class="app-nav__link" @if (request()->routeIs('admin.metges.*')) aria-current="page" @endif>Médicos</a>
                </li>
                <li>
                    <a href="{{ route('admin.families.index') }}" class="app-nav__link" @if (request()->routeIs('admin.families.*')) aria-current="page" @endif>Familias</a>
                </li>
                <li>
                    <a href="{{ route('admin.pacients.index') }}" class="app-nav__link" @if (request()->routeIs('admin.pacients.*')) aria-current="page" @endif>Pacientes</a>
                </li>

                <li class="app-nav__group">Contenido</li>
                <li>
                    <a href="{{ route('admin.presentacions.index') }}" class="app-nav__link" @if (request()->routeIs('admin.presentacions.*')) aria-current="page" @endif>Presentaciones</a>
                </li>
                <li>
                    <a href="{{ route('admin.trobades.index') }}" class="app-nav__link" @if (request()->routeIs('admin.trobades.*')) aria-current="page" @endif>Trobades</a>
                </li>
                <li>
                    <a href="{{ route('admin.publicacions.index') }}" class="app-nav__link" @if (request()->routeIs('admin.publicacions.*')) aria-current="page" @endif>Publicaciones</a>
                </li>
                <li>
                    <a href="{{ route('admin.solicituds.index') }}" class="app-nav__link" @if (request()->routeIs('admin.solicituds.*')) aria-current="page" @endif>Solicitudes</a>
                </li>
            </ul>
        </nav>

        <main class="app-main">
            @if (session('status'))
                <div class="alert alert--success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert--error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
