<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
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

            <h1 class="page-title">Restablecer contraseña</h1>

            @if ($errors->any())
                <div class="alert alert--error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="form">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label for="correu">Correo:</label>
                    <input id="correu" type="email" name="correu" value="{{ old('correu', $correu) }}" required>
                </div>

                <div class="field">
                    <label for="pwd">Nueva contraseña:</label>
                    <input id="pwd" type="password" name="pwd" required minlength="8">
                </div>

                <div class="field">
                    <label for="pwd_confirmation">Confirmar contraseña:</label>
                    <input id="pwd_confirmation" type="password" name="pwd_confirmation" required minlength="8">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">Restablecer</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
