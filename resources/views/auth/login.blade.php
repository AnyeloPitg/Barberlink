<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Paleta de colores compartida --}}
    @include('partials.barber-style')
</head>

<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5">

        {{-- Marca --}}
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-scissors"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing: 2px; color: var(--bb-gold);">
                BarberLink
            </h1>
            <p class="text-secondary small mb-0">Inicia sesión para reservar tu cita</p>
        </div>

        {{-- Mensaje de error general (tu lógica, mismo comportamiento) --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MISMA acción y mismos campos que tu controlador --}}
        <form method="POST" action="{{ route('validate-login') }}" novalidate>
            @csrf

            {{-- Correo --}}
            <div class="mb-3">
                <label for="email" class="form-label small">Correo electrónico</label>

                <div class="position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                        placeholder="usuario@correo.com" required autofocus>
                </div>
            </div>

            {{-- Contraseña --}}
            <div class="mb-3">
                <label for="password" class="form-label small">Contraseña</label>

                <div class="position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••"
                        required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Recordarme</label>
                </div>

                <a href="{{ route('password.request') }}" class="small">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar sesión
            </button>
        </form>

        <div class="text-center mt-4 small text-secondary">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </div>

        <div class="text-center mt-3">
            <a href="{{ url('/') }}" class="small text-secondary">
                <i class="bi bi-arrow-left me-1"></i>Volver al inicio
            </a>
        </div>

    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
