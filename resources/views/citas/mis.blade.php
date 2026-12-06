<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis citas | BARBERLINK</title>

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

    {{-- Navbar fijo --}}
    <nav class="navbar fixed-top px-3 px-lg-4 py-3"
         style="background: rgba(11,15,25,.92); backdrop-filter: blur(10px); z-index: 1030;">
        <div class="container-fluid px-4 px-lg-5">
            <a class="navbar-brand text-light" href="{{ url('/') }}">
                <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-lg-inline text-secondary small">
                    <i class="bi bi-person-circle text-gold me-1"></i>{{ $nombreCompleto }}
                </span>
                <a href="{{ route('hclient') }}" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver al panel
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 section-texture" style="padding-top: 100px;">
        <div class="container py-5">

            {{-- Encabezado --}}
            <div class="text-center mb-5">
                <p class="hero-badge text-uppercase mb-2">Tu historial</p>
                <h1 class="h2 fw-bold">
                    Mis <span class="text-gold">citas</span>
                </h1>
                <p class="text-secondary small">
                    Consulta, reprograma o cancela tus reservas.
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 small">
                    <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($citas->isEmpty())
                <div class="card-barber p-5 text-center">
                    <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-3"></i>
                    <h5 class="text-secondary mb-2">No tienes citas agendadas</h5>
                    <p class="text-secondary small mb-4">
                        Agenda tu primera cita y comienza a disfrutar de nuestros servicios.
                    </p>
                    <a href="{{ route('citas.crear') }}" class="btn btn-gold px-4 py-2">
                        <i class="bi bi-plus-circle me-1"></i>Agendar cita
                    </a>
                </div>
         @else
    <div class="row g-4">
        @foreach ($citas as $cita)
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('citas.detalle', $cita->idcita) }}"
                   class="text-reset text-decoration-none d-block h-100">
                    <div class="card-barber p-4 h-100 d-flex flex-column" style="transition: transform .2s ease, box-shadow .2s ease;">

                        {{-- ENCABEZADO: número + estado --}}
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <small class="text-secondary d-block" style="font-size: .7rem; letter-spacing: .1em; text-transform: uppercase;">
                                    Cita
                                </small>
                                <h5 class="h4 fw-bold mb-0 text-gold">
                                    {{ $cita->idcita }}
                                </h5>
                            </div>
                            <span class="badge {{ $cita->estado === 'P' ? 'bg-warning text-dark' : '' }}
                                           {{ $cita->estado === 'C' ? 'bg-info text-dark' : '' }}
                                           {{ $cita->estado === 'E' ? 'bg-primary' : '' }}
                                           {{ $cita->estado === 'T' ? 'bg-success' : '' }}
                                           {{ $cita->estado === 'X' ? 'bg-secondary' : '' }}
                                           {{ $cita->estado === 'N' ? 'bg-danger' : '' }}
                                           px-3 py-2" style="font-size: .75rem;">
                                {{ $cita->estadoTexto() }}
                            </span>
                        </div>

                        {{-- SERVICIOS --}}
                        <div class="mb-3">
                            @if ($cita->atenciones && $cita->atenciones->count() > 0)
                                @foreach ($cita->atenciones->take(2) as $atencion)
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-scissors text-gold me-2" style="font-size: .75rem;"></i>
                                        <small class="text-light" style="font-size: .85rem;">
                                            {{ $atencion->servicio->nombre }}
                                        </small>
                                    </div>
                                @endforeach
                                @if ($cita->atenciones->count() > 2)
                                    <small class="text-secondary" style="font-size: .75rem;">
                                        <i class="bi bi-plus-circle me-1"></i>+{{ $cita->atenciones->count() - 2 }} servicio(s) más
                                    </small>
                                @endif
                            @else
                                <small class="text-secondary">Sin servicios registrados</small>
                            @endif
                        </div>

                        {{-- DETALLES RÁPIDOS --}}
                        <div class="mb-3" style="background: rgba(22, 32, 47, .5); border-radius: .5rem; padding: .8rem;">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>Fecha
                                </small>
                                <span class="fw-semibold" style="font-size: .85rem;">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-secondary">
                                    <i class="bi bi-clock me-1"></i>Hora
                                </small>
                                <span class="fw-semibold" style="font-size: .85rem;">{{ $cita->hora_inicio }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary">
                                    <i class="bi bi-person-badge me-1"></i>Barbero
                                </small>
                                <span class="fw-semibold" style="font-size: .85rem;">
                                    {{ $cita->barbero->nombre }} {{ $cita->barbero->apellido }}
                                </span>
                            </div>
                        </div>

                        {{-- TOTAL + CTA --}}
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center"
                             style="border-color: rgba(200, 162, 107, .2) !important;">
                            <div>
                                <small class="text-secondary d-block" style="font-size: .7rem;">Total</small>
                                <span class="fw-bold text-gold" style="font-size: 1.1rem;">
                                    @if ($cita->factura)
                                        ${{ number_format($cita->factura->total, 0, ',', '.') }}
                                    @else
                                        $0
                                    @endif
                                </span>
                            </div>
                            <small class="text-gold">
                                Ver detalles <i class="bi bi-arrow-right ms-1"></i>
                            </small>
                        </div>

                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
        </div>
    </main>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>