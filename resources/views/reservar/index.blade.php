<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar {{ $servicio->nombre }} | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5" style="max-width: 32rem;">

        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-calendar2-check"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing: 2px; color: var(--bb-gold);">
                Reservar cita
            </h1>
        </div>

        {{-- Resumen del servicio elegido --}}
        <div class="p-3 rounded-3 mb-4"
             style="background: rgba(212, 175, 55, .08); border: 1px solid rgba(212, 175, 55, .25);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-secondary d-block">Servicio elegido</small>
                    <h5 class="mb-1 text-gold fw-bold">{{ $servicio->nombre }}</h5>
                    <small class="text-secondary">
                        <i class="bi bi-clock me-1"></i>{{ $servicio->duracion }} min
                    </small>
                </div>
                <span class="fs-5 fw-bold text-gold">
                    ${{ number_format($servicio->precio, 0, ',', '.') }}
                </span>
            </div>
            @if ($servicio->descripcion)
                <p class="small text-secondary mt-2 mb-0">{{ $servicio->descripcion }}</p>
            @endif
        </div>

        {{-- Aviso de que la lógica viene después --}}
        <div class="alert alert-info small py-2">
            <i class="bi bi-info-circle me-1"></i>
            <strong>Módulo en construcción.</strong>
            En el siguiente paso elegiremos al barbero y la fecha y hora de la cita.
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('index') }}" class="btn btn-outline-gold flex-fill py-2">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
            <button type="button" class="btn btn-gold flex-fill py-2" disabled>
                Elegir barbero y fecha
            </button>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>