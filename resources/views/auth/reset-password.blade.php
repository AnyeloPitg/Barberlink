<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva contraseña | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5">

        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-shield-lock"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing: 2px; color: var(--bb-gold);">
                BarberLink
            </h1>
            <p class="text-secondary small mb-0">Crea tu nueva contraseña</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf

            {{-- Token del enlace --}}
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label small">Correo electrónico</label>
                <div class="position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ $email ?? old('email') }}"
                        class="form-control"
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small">Nueva contraseña</label>
                <div class="position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                        autofocus
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="form-text text-secondary small">Mínimo 8 caracteres.</div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label small">Confirmar contraseña</label>
                <div class="position-relative">
                    <i class="bi bi-shield-lock input-icon"></i>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <small id="match-text" class="d-block mt-1"></small>
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-check2-circle me-2"></i>Restablecer contraseña
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="small text-secondary">
                <i class="bi bi-arrow-left me-1"></i>Volver al inicio de sesión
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

        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        const matchText = document.getElementById('match-text');

        function checkMatch() {
            if (confirmation.value === '') { matchText.textContent = ''; return; }

            if (password.value === confirmation.value) {
                matchText.textContent = '✓ Las contraseñas coinciden';
                matchText.style.color = '#2ecc71';
            } else {
                matchText.textContent = '✗ Las contraseñas no coinciden';
                matchText.style.color = '#e74c3c';
            }
        }

        password.addEventListener('input', checkMatch);
        confirmation.addEventListener('input', checkMatch);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>