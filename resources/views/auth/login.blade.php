<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="auth-page">
        <div class="card auth-card">
            <div class="app-brand">
                <span class="app-brand__mark">LAL</span>
                <span class="app-brand__text">
                    <span class="app-brand__name">LAL-D</span>
                    <span class="app-brand__sub">Intranet</span>
                </span>
            </div>

            <h1 class="page-title">Iniciar sesión</h1>

            @if ($errors->any())
                <div class="alert alert--error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="form">
                @csrf

                <div class="field">
                    <label for="correu">Correo:</label>
                    <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required>
                </div>

                <div class="field">
                    <label for="pwd">Contraseña:</label>
                    <input id="pwd" type="password" name="pwd" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">Entrar</button>
                </div>
            </form>

            <p class="auth-card__footer"><a href="{{ route('password.request') }}">¿Has olvidado tu contraseña?</a></p>
        </div>
    </div>
</body>
</html>
