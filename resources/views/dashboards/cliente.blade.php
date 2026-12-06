<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de cliente | BARBERLINK</title>

    {{-- Bootstrap: estructura y responsive --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Paleta de colores de BARBERLINK --}}
    @include('partials.barber-style')
</head>
<body class="barber-theme barber-page d-flex flex-column min-vh-100">

    <div class="barber-stripe"></div>

    {{-- Variables locales: nunca salen "undefined" --}}
    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
        $totalCitas = \DB::table('cita')->where('idcliente', $user->id)->count();
        $totalServicios = \DB::table('servicio')->count();
    @endphp

    {{-- Navbar --}}
    <nav class="navbar px-3 px-lg-4 py-3">
        <div class="container-fluid px-4 px-lg-5">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-person-circle text-gold me-1"></i>{{ $nombreCompleto }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-gold btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 container-fluid px-4 px-lg-5 py-4">

        {{-- ---------- Bienvenida ---------- --}}
        <div class="mb-4">
            <p class="hero-badge text-uppercase mb-2">Panel de cliente</p>
            <h1 class="h2 fw-bold">
                ¡Bienvenido, <span class="text-gold">{{ $nombreCompleto }}</span>!
            </h1>
            <p class="text-secondary mb-0">¿Qué deseas hacer hoy en tu barbería?</p>
        </div>

        {{-- ---------- Estadísticas ---------- --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">{{ $totalCitas }}</div>
                    <small class="text-secondary">Mis citas</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">{{ $totalServicios }}</div>
                    <small class="text-secondary">Servicios</small>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 text-center">
                    <div class="h2 fw-bold text-gold mb-0">{{ ucfirst($user->rol ?? 'cliente') }}</div>
                    <small class="text-secondary">Mi rol</small>
                </div>
            </div>
        </div>

        {{-- ---------- Puertas: 3 por fila, todas parejas ---------- --}}
        <div class="row g-3">

            {{-- Agendar cita --}}
            <div class="col-6 col-md-4">
    <a href="{{ route('citas.crear') }}" class="text-decoration-none text-reset d-block h-100">
        <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
            <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Nuevo</span>
            <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;">
                <i class="bi bi-calendar-plus"></i>
            </div>
            <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Agendar cita</h3>
            <p class="text-secondary mb-0" style="font-size:.8rem;">Elige servicios, barbero y horario.</p>
        </div>
    </a>
</div>

            {{-- Mis citas --}}
            <div class="col-6 col-md-4">
                <a href="{{ route('citas.mis') }}">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Gestiona</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-clock-history"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mis citas</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Consulta o reprograma.</p>
                </div>
                </a>
            </div>

            {{-- Servicios (puerta real al catálogo) --}}
            <div class="col-6 col-md-4">
                <a href="{{ url('/') }}" class="text-decoration-none text-reset d-block h-100">
                    <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                        <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Ver</span>
                        <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-scissors"></i></div>
                        <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Servicios</h3>
                        <p class="text-secondary mb-0" style="font-size:.8rem;">Catálogo y precios.</p>
                    </div>
                </a>
            </div>

            {{-- Mis facturas --}}
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-receipt"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mis facturas</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Pagos y comprobantes.</p>
                </div>
            </div>

            {{-- Barbero favorito --}}
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-star"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Barbero favorito</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Guarda tu barbero de confianza.</p>
                </div>
            </div>

            {{-- Mi perfil --}}
            <div class="col-6 col-md-4">
                <div class="card-barber p-4 h-100 position-relative" style="min-height:150px;">
                    <span class="badge text-bg-warning position-absolute top-0 end-0 m-3" style="font-size:.7rem;">Próximamente</span>
                    <div class="feature-icon mb-3" style="width:48px; height:48px; font-size:20px;"><i class="bi bi-person-gear"></i></div>
                    <h3 class="h6 fw-bold mb-1" style="font-size:1rem;">Mi perfil</h3>
                    <p class="text-secondary mb-0" style="font-size:.8rem;">Actualiza tus datos.</p>
                </div>
            </div>

        </div>

        {{-- ---------- Mis datos ---------- --}}
        <div class="card-barber p-4 mt-4">
            <h5 class="text-gold mb-4"><i class="bi bi-person-vcard me-2"></i>Mis datos</h5>

            <div class="row g-4 small">
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Nombre</span>
                    <span class="fw-semibold">{{ $user->nombre ? ucwords(strtolower($user->nombre)) : '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Apellido</span>
                    <span class="fw-semibold">{{ $user->apellido ? ucwords(strtolower($user->apellido)) : '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Teléfono</span>
                    <span class="fw-semibold">{{ $user->telefono ?? '—' }}</span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-secondary d-block mb-1">Correo</span>
                    <span class="fw-semibold">{{ $user->email }}</span>
                </div>
            </div>
        </div>

    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>
</body>
</html>