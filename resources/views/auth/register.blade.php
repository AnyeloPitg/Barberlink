<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Paleta de colores tomada de partials --}}
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5" style="max-width: 35rem;">

        {{-- icono de barberlink--}}
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-scissors"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing: 2px; color: var(--bb-gold);">
                BarberLink
            </h1>
            <p class="text-secondary small mb-0">Crea tu cuenta para reservar citas</p>
        </div>

        {{-- Link de rutas para hacer posible la interaccion entre el controlador y la vista--}}
        <form method="POST" action="{{ route('validate-register') }}" novalidate>
            @csrf
 {{-- Formulario para el registro de un nuevo usuario--}}
            <div class="row g-3">
                <!-- Nombre -->
                <div class="col-12 col-sm-6">
                    <label for="nombre" class="form-label small">Nombre</label>

                    <div class="position-relative">
                        <i class="bi bi-person input-icon"></i>
                        <input
                            type="text"
                            name="nombre"
                            id="nombre"
                            value="{{ old('nombre') }}"
                            class="form-control @error('nombre') is-invalid @enderror"
                            placeholder="Tu nombre"
                            required
                            autofocus
                        >
                    </div>

                    @error('nombre')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Apellido -->
                <div class="col-12 col-sm-6">
                    <label for="apellido" class="form-label small">Apellido</label>

                    <div class="position-relative">
                        <i class="bi bi-person-badge input-icon"></i>
                        <input
                            type="text"
                            name="apellido"
                            id="apellido"
                            value="{{ old('apellido') }}"
                            class="form-control @error('apellido') is-invalid @enderror"
                            placeholder="Tu apellido"
                            required
                        >
                    </div>

                    @error('apellido')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Teléfono -->
            <div class="mb-3 mt-3">
                <label for="telefono" class="form-label small">Teléfono</label>

                <div class="position-relative">
                    <i class="bi bi-telephone input-icon"></i>
                    <input
                        type="tel"
                        name="telefono"
                        id="telefono"
                        value="{{ old('telefono') }}"
                        class="form-control @error('telefono') is-invalid @enderror"
                        placeholder="300 000 0000"
                        required
                    >
                </div>

                @error('telefono')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label small">Correo electrónico</label>

                <div class="position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="usuario@correo.com"
                        required
                    >
                </div>

                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="mb-3">
                <label for="password" class="form-label small">Contraseña</label>

                <div class="position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        required
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="form-text text-secondary small">Mínimo 8 caracteres.</div>

                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirmar Contraseña -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label small">Confirmar contraseña</label>

                <div class="position-relative">
                    <i class="bi bi-shield-lock input-icon"></i>
                    <input
                        type="password"
                        name="password_confirmation"   {{--Esta propiedad le permite a laravel comprobar que coincide con el campo password   --}}
                        id="password_confirmation"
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
                <i class="bi bi-person-plus me-2"></i>Registrarse
            </button>
        </form>

        <div class="text-center mt-4 small text-secondary">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Inicia sesión aquí</a>
        </div>

        <div class="text-center mt-3">
            <a href="{{ url('/') }}" class="small text-secondary">
                <i class="bi bi-arrow-left me-1"></i>Volver al inicio
            </a>
        </div>

    </div>
 {{-- Js --}}
  {{--Esta funcion permite ver o ocultar la contraseña  --}}         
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

        // Coincidencia de contraseñas en tiempo real (solo visual)
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        const matchText = document.getElementById('match-text');

        function checkMatch() {
            if (confirmation.value === '') {
                matchText.textContent = '';
                return;
            }

            if (password.value === confirmation.value) {
                matchText.textContent = '✓ Las contraseñas coinciden';
                matchText.style.color = '#198754';
            } else {
                matchText.textContent = '✗ Las contraseñas no coinciden';
                matchText.style.color = '#dc3545';
            }
        }

        password.addEventListener('input', checkMatch);
        confirmation.addEventListener('input', checkMatch);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>