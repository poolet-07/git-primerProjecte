<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header class="app-header">
        <a href="{{ route('admin.menu') }}" class="app-brand">
            <span class="app-brand__mark">LAL</span>
            <span class="app-brand__text">
                <span class="app-brand__name">LAL-D</span>
                <span class="app-brand__sub">Intranet · Administració</span>
            </span>
        </a>

        <div class="app-session">
            <span>Sessió iniciada com a <strong>{{ auth('admin')->user()->user }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn--secondary">Tancar sessió</button>
            </form>
        </div>
    </header>

    <div class="app-shell">
        <nav class="app-nav">
            <ul class="app-nav__list">
                <li>
                    <a href="{{ route('admin.menu') }}" class="app-nav__link" @if (request()->routeIs('admin.menu')) aria-current="page" @endif>Inici</a>
                </li>

                <li class="app-nav__group">Persones</li>
                <li>
                    <a href="{{ route('admin.administradors.index') }}" class="app-nav__link" @if (request()->routeIs('admin.administradors.*')) aria-current="page" @endif>Administradors</a>
                </li>
                <li>
                    <a href="{{ route('admin.metges.index') }}" class="app-nav__link" @if (request()->routeIs('admin.metges.*')) aria-current="page" @endif>Metges</a>
                </li>
                <li>
                    <a href="{{ route('admin.families.index') }}" class="app-nav__link" @if (request()->routeIs('admin.families.*')) aria-current="page" @endif>Famílies</a>
                </li>
                <li>
                    <a href="{{ route('admin.pacients.index') }}" class="app-nav__link" @if (request()->routeIs('admin.pacients.*')) aria-current="page" @endif>Pacients</a>
                </li>

                <li class="app-nav__group">Contingut</li>
                <li>
                    <a href="{{ route('admin.presentacions.index') }}" class="app-nav__link" @if (request()->routeIs('admin.presentacions.*')) aria-current="page" @endif>Presentacions</a>
                </li>
                <li>
                    <a href="{{ route('admin.trobades.index') }}" class="app-nav__link" @if (request()->routeIs('admin.trobades.*')) aria-current="page" @endif>Trobades</a>
                </li>
                <li>
                    <a href="{{ route('admin.publicacions.index') }}" class="app-nav__link" @if (request()->routeIs('admin.publicacions.*')) aria-current="page" @endif>Publicacions</a>
                </li>
                <li>
                    <a href="{{ route('admin.solicituds.index') }}" class="app-nav__link" @if (request()->routeIs('admin.solicituds.*')) aria-current="page" @endif>Sol·licituds</a>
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
