<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar barbero | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')
</head>

<body class="barber-theme barber-page d-flex flex-column min-vh-100">

    <div class="barber-stripe"></div>

    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
    @endphp

    {{-- Navbar --}}
    <nav class="navbar fixed-top px-3 px-lg-4 py-2"
         style="background: rgba(11,15,25,.92); backdrop-filter: blur(10px); z-index: 1030;">
        <div class="container-fluid px-4 px-lg-5">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-person-circle text-gold me-1"></i>{{ $nombreCompleto }}
                </span>
                <a href="{{ route('admin.usuarios') }}" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver a usuarios
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 section-texture" style="padding-top: 80px;">
        <div class="container py-4">

            {{-- Encabezado --}}
            <div class="text-center mb-4">
                <p class="hero-badge text-uppercase mb-1" style="font-size: .7rem;">Gestión de barberos</p>
                <h1 class="h3 fw-bold mb-2">
                    Editar barbero: <span class="text-gold">{{ $barbero->nombre }} {{ $barbero->apellido }}</span>
                </h1>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 small mb-3">
                    <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="card-barber p-4">
                        <form method="POST" action="{{ route('admin.barberos.actualizar', $barbero->idbarbero) }}">
                            @csrf

                            {{-- Datos personales --}}
                            <h5 class="text-gold mb-3">
                                <i class="bi bi-person-badge me-2"></i>Datos personales
                            </h5>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                        <i class="bi bi-person me-1"></i>Nombre
                                    </label>
                                    <input type="text" name="nombre" class="form-control"
                                           value="{{ old('nombre', $barbero->nombre) }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                        <i class="bi bi-person me-1"></i>Apellido
                                    </label>
                                    <input type="text" name="apellido" class="form-control"
                                           value="{{ old('apellido', $barbero->apellido) }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                    <i class="bi bi-telephone me-1"></i>Teléfono
                                </label>
                                <input type="text" name="telefono" class="form-control"
                                       value="{{ old('telefono', $barbero->telefono) }}" required>
                            </div>

                            <hr style="border-color: rgba(200, 162, 107, .2);">

                            {{-- Perfil profesional --}}
                            <h5 class="text-gold mb-3">
                                <i class="bi bi-scissors me-2"></i>Perfil profesional
                            </h5>

                            <div class="mb-3">
                                <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                    <i class="bi bi-star me-1"></i>Especialidad
                                </label>
                                <input type="text" name="perfil" class="form-control"
                                       value="{{ old('perfil', $barbero->perfil) }}"
                                       placeholder="Ej: Cortes clásicos y barba">
                                <small class="text-secondary">Describe la especialidad del barbero.</small>
                            </div>

                            <hr style="border-color: rgba(200, 162, 107, .2);">

                            {{-- Visibilidad --}}
                            <h5 class="text-gold mb-3">
                                <i class="bi bi-eye me-2"></i>Visibilidad
                            </h5>

                            <div class="mb-3">
                                <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                    Estado
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="activo" value="1"
                                           id="activo" {{ old('activo', $barbero->activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activo">
                                        <span id="activo-label">
                                            {{ $barbero->activo ? 'Visible en el index' : 'Oculto del index' }}
                                        </span>
                                    </label>
                                </div>
                                <small class="text-secondary d-block mt-1">
                                    Si ocultas al barbero, no aparecerá en el index pero su historial de citas se conserva.
                                </small>
                            </div>

                            <hr style="border-color: rgba(200, 162, 107, .2);">

                            {{-- Vinculación con usuario --}}
                            <h5 class="text-gold mb-3">
                                <i class="bi bi-link-45deg me-2"></i>Vinculación con cuenta
                            </h5>

                            <div class="mb-4">
                                <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                    <i class="bi bi-person-circle me-1"></i>Cuenta de usuario
                                </label>
                                <select name="idusuario" class="form-control">
                                    <option value="">-- Sin vincular --</option>
                                    @foreach ($usuariosBarbero as $usuario)
                                        <option value="{{ $usuario->id }}"
                                            {{ old('idusuario', $barbero->idusuario) == $usuario->id ? 'selected' : '' }}>
                                            {{ $usuario->nombre }} {{ $usuario->apellido }} ({{ $usuario->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-secondary">
                                    Vincula este barbero con una cuenta de usuario para que pueda iniciar sesión.
                                </small>
                            </div>

                            {{-- Botones --}}
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-gold flex-grow-1 py-2">
                                    <i class="bi bi-check-circle me-1"></i>Guardar cambios
                                </button>
                                <a href="{{ route('admin.usuarios') }}" class="btn btn-outline-secondary py-2">
                                    <i class="bi bi-x-circle me-1"></i>Cancelar
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="footer-barber py-3 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Actualizar label del switch de activo
        const activoCheck = document.getElementById('activo');
        const activoLabel = document.getElementById('activo-label');

        activoCheck.addEventListener('change', function() {
            if (this.checked) {
                activoLabel.textContent = 'Visible en el index';
                this.value = '1';
            } else {
                activoLabel.textContent = 'Oculto del index';
                this.value = '0';
            }
        });

        // Asegurar que el valor inicial sea correcto
        activoCheck.value = activoCheck.checked ? '1' : '0';
    </script>
</body>
</html>