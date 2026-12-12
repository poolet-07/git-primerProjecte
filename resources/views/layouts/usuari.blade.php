<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Usuari')</title>
    @vite('resources/css/app.css')
</head>
<body>
    @php($rolUsuari = auth('usuari')->user()->rol)

    <header class="app-header">
        <a href="{{ $rolUsuari === 'familia' ? route('familia.menu') : route('metge.menu') }}" class="app-brand">
            <span class="app-brand__mark">LAL</span>
            <span class="app-brand__text">
                <span class="app-brand__name">LAL-D</span>
                <span class="app-brand__sub">Intranet · {{ $rolUsuari === 'familia' ? 'Famílies' : 'Metges' }}</span>
            </span>
        </a>

        <div class="app-session">
            <span>Sessió iniciada com a <strong>{{ auth('usuari')->user()->nom }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn--secondary">Tancar sessió</button>
            </form>
        </div>
    </header>

    <div class="app-shell">
        <nav class="app-nav">
            <ul class="app-nav__list">
                @if ($rolUsuari === 'familia')
                    <li>
                        <a href="{{ route('familia.menu') }}" class="app-nav__link" @if (request()->routeIs('familia.menu')) aria-current="page" @endif>Inici</a>
                    </li>
                    <li>
                        <a href="{{ route('familia.solicituds.index') }}" class="app-nav__link" @if (request()->routeIs('familia.solicituds.*')) aria-current="page" @endif>Les meves sol·licituds</a>
                    </li>
                @elseif ($rolUsuari === 'metge')
                    <li>
                        <a href="{{ route('metge.menu') }}" class="app-nav__link" @if (request()->routeIs('metge.menu')) aria-current="page" @endif>Inici</a>
                    </li>
                    <li>
                        <a href="{{ route('metge.publicacions.index') }}" class="app-nav__link" @if (request()->routeIs('metge.publicacions.*')) aria-current="page" @endif>Publicacions</a>
                    </li>
                    <li>
                        <a href="{{ route('metge.presentacions.index') }}" class="app-nav__link" @if (request()->routeIs('metge.presentacions.*')) aria-current="page" @endif>Presentacions</a>
                    </li>
                @endif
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
