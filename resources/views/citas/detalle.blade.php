<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de cita | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')

    <style>
        .card-compact {
            background: rgba(22, 32, 47, .88);
            border: 1px solid rgba(200, 162, 107, .18);
            border-radius: .5rem;
            padding: .7rem;
            margin-bottom: .5rem;
        }
        .card-compact h5 {
            font-size: .85rem;
            margin-bottom: .4rem;
        }
    </style>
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
                <a href="{{ route('citas.mis') }}" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver a mis citas
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 section-texture" style="padding-top: 70px;">
        <div class="container py-3">

            {{-- Encabezado --}}
            <div class="text-center mb-3">
                <p class="hero-badge text-uppercase mb-1" style="font-size: .65rem;">Detalle de tu cita</p>
                <h1 class="h4 fw-bold mb-2">
                    Cita <span class="text-gold">#{{ $cita->idcita }}</span>
                </h1>
                <span class="badge {{ $cita->estado === 'P' ? 'bg-warning text-dark' : '' }}
                               {{ $cita->estado === 'C' ? 'bg-info text-dark' : '' }}
                               {{ $cita->estado === 'E' ? 'bg-primary' : '' }}
                               {{ $cita->estado === 'T' ? 'bg-success' : '' }}
                               {{ $cita->estado === 'X' ? 'bg-secondary' : '' }}
                               {{ $cita->estado === 'N' ? 'bg-danger' : '' }}
                               px-3 py-1" style="font-size: .75rem;">
                    {{ $cita->estadoTexto() }}
                </span>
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

            <div class="row g-2">

                {{-- COLUMNA IZQUIERDA: Servicios + Barbero --}}
                <div class="col-12 col-lg-6">

                    {{-- Servicios --}}
                    <div class="card-compact">
                        <h5 class="text-gold">
                            <i class="bi bi-scissors me-1"></i>Servicios
                        </h5>

                        @if ($cita->atenciones && $cita->atenciones->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-dark table-sm mb-0">
                                    <thead>
                                        <tr class="text-secondary small text-uppercase">
                                            <th style="font-size: .65rem;">Servicio</th>
                                            <th class="text-end" style="font-size: .65rem;">Duración</th>
                                            <th class="text-end" style="font-size: .65rem;">Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cita->atenciones as $atencion)
                                            <tr>
                                                <td style="font-size: .8rem;">{{ $atencion->servicio->nombre }}</td>
                                                <td class="text-end text-secondary" style="font-size: .75rem;">{{ $atencion->duracion }} min</td>
                                                <td class="text-end text-gold fw-semibold" style="font-size: .8rem;">
                                                    ${{ number_format($atencion->precio, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-top border-secondary">
                                            <td class="fw-bold" style="font-size: .8rem;">Total</td>
                                            <td class="text-end text-secondary fw-bold" style="font-size: .75rem;">{{ $cita->duracion_real }} min</td>
                                            <td class="text-end text-gold fw-bold" style="font-size: .85rem;">
                                                ${{ number_format($cita->factura->total ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary mb-0 small">Sin servicios registrados.</p>
                        @endif
                    </div>

                    {{-- Barbero --}}
                    <div class="card-compact">
                        <h5 class="text-gold">
                            <i class="bi bi-person-badge me-1"></i>Barbero
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            @if ($cita->barbero->foto)
                                <img src="{{ asset($cita->barbero->foto) }}" alt=""
                                     style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid var(--bb-gold);">
                            @else
                                <div style="width: 45px; height: 45px; border-radius: 50%; background: rgba(212,175,55,.15); border: 2px solid var(--bb-gold); display: flex; align-items: center; justify-content: center;">
                                    <span class="text-gold fw-bold" style="font-size: .85rem;">
                                        {{ substr($cita->barbero->nombre, 0, 1) }}{{ substr($cita->barbero->apellido, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: .85rem;">{{ $cita->barbero->nombre }} {{ $cita->barbero->apellido }}</h6>
                                @if ($cita->barbero->perfil)
                                    <small class="text-secondary" style="font-size: .7rem;">{{ $cita->barbero->perfil }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Notas --}}
                    @if ($cita->notas)
                        <div class="card-compact">
                            <h5 class="text-gold">
                                <i class="bi bi-chat-left-text me-1"></i>Notas
                            </h5>
                            <p class="text-light mb-0 small" style="font-size: .75rem;">{{ $cita->notas }}</p>
                        </div>
                    @endif

                </div>

                {{-- COLUMNA DERECHA: Cuándo + Pago + Acciones --}}
                <div class="col-12 col-lg-6">

                    {{-- Cuándo --}}
                    <div class="card-compact">
                        <h5 class="text-gold">
                            <i class="bi bi-calendar-event me-1"></i>Cuándo
                        </h5>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary" style="font-size: .7rem;">Fecha:</small>
                            <span class="fw-semibold" style="font-size: .8rem;">
                                {{ \Carbon\Carbon::parse($cita->fecha)->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary" style="font-size: .7rem;">Hora:</small>
                            <span class="fw-semibold" style="font-size: .8rem;">{{ $cita->hora_inicio }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary" style="font-size: .7rem;">Duración total:</small>
                            <span class="fw-semibold" style="font-size: .8rem;">{{ $cita->duracion_real }} min</span>
                        </div>
                    </div>

                    {{-- Pago --}}
                    @if ($cita->factura)
                        <div class="card-compact" style="background: rgba(212,175,55,.05); border-color: rgba(212,175,55,.25);">
                            <h5 class="text-gold">
                                <i class="bi bi-receipt me-1"></i>Pago
                            </h5>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary" style="font-size: .7rem;">Subtotal:</small>
                                <span class="fw-semibold" style="font-size: .8rem;">${{ number_format($cita->factura->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary" style="font-size: .7rem;">IVA:</small>
                                <span class="fw-semibold" style="font-size: .8rem;">${{ number_format($cita->factura->iva, 0, ',', '.') }}</span>
                            </div>
                            <hr style="border-color: rgba(200, 162, 107, .2); margin: .2rem 0;">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary fw-bold" style="font-size: .7rem;">Total:</small>
                                <span class="fw-bold text-gold" style="font-size: .9rem;">
                                    ${{ number_format($cita->factura->total, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary" style="font-size: .7rem;">Estado:</small>
                                <span class="badge {{ $cita->estado_pago === 'P' ? 'bg-warning text-dark' : '' }}
                                               {{ $cita->estado_pago === 'S' ? 'bg-success' : '' }}
                                               {{ $cita->estado_pago === 'D' ? 'bg-danger' : '' }}
                                               px-2 py-1" style="font-size: .65rem;">
                                    {{ $cita->pagoTexto() }}
                                </span>
                            </div>
                        </div>
                    @endif

                    {{-- Acciones --}}
                    <div class="card-compact">
                        <h5 class="text-gold">
                            <i class="bi bi-gear me-1"></i>Acciones
                        </h5>

                        @if (in_array($cita->estado, ['P', 'C']))
                            <button type="button"
                                    class="btn btn-outline-danger w-100 py-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCancelar"
                                    style="font-size: .8rem;">
                                <i class="bi bi-x-circle me-1"></i>Cancelar cita
                            </button>
                            <small class="text-secondary d-block text-center mt-1" style="font-size: .65rem;">
                                Solo puedes cancelar citas pendientes o confirmadas.
                            </small>
                        @elseif ($cita->estado === 'T')
                            <div class="text-center py-1">
                                <i class="bi bi-check-circle text-success fs-6 d-block mb-1"></i>
                                <small class="text-success" style="font-size: .75rem;">Servicio completado</small>
                            </div>
                        @elseif ($cita->estado === 'X')
                            <div class="text-center py-1">
                                <i class="bi bi-x-circle text-secondary fs-6 d-block mb-1"></i>
                                <small class="text-secondary" style="font-size: .75rem;">Cita cancelada</small>
                            </div>
                        @elseif ($cita->estado === 'N')
                            <div class="text-center py-1">
                                <i class="bi bi-person-x text-danger fs-6 d-block mb-1"></i>
                                <small class="text-danger" style="font-size: .75rem;">No asististe</small>
                            </div>
                        @elseif ($cita->estado === 'E')
                            <div class="text-center py-1">
                                <i class="bi bi-hourglass-split text-primary fs-6 d-block mb-1"></i>
                                <small class="text-primary" style="font-size: .75rem;">En curso</small>
                            </div>
                        @endif
                    </div>

                </div>

            </div>

        </div>
    </main>

    {{-- Modal de confirmación para cancelar --}}
    <div class="modal fade" id="modalCancelar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(22, 32, 47, .95); border: 1px solid rgba(200, 162, 107, .25);">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-gold" style="font-size: .9rem;">
                        <i class="bi bi-exclamation-triangle me-2"></i>Confirmar cancelación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body py-3">
                    <p class="text-light mb-3 small" style="font-size: .8rem;">
                        ¿Estás seguro de cancelar la siguiente cita?
                    </p>

                    <div class="p-3 rounded mb-3" style="background: rgba(212, 175, 55, .08); border-left: 3px solid var(--bb-gold);">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary" style="font-size: .7rem;">Fecha:</small>
                            <span class="fw-semibold text-light" style="font-size: .8rem;">
                                {{ \Carbon\Carbon::parse($cita->fecha)->isoFormat('dddd, D [de] MMMM') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary" style="font-size: .7rem;">Hora:</small>
                            <span class="fw-semibold text-light" style="font-size: .8rem;">{{ $cita->hora_inicio }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary" style="font-size: .7rem;">Barbero:</small>
                            <span class="fw-semibold text-light" style="font-size: .8rem;">{{ $cita->barbero->nombre }} {{ $cita->barbero->apellido }}</span>
                        </div>
                    </div>

                    <p class="text-danger small mb-0" style="font-size: .7rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Esta acción no se puede deshacer.
                    </p>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>No, mantenerla
                    </button>

                    <form method="POST" action="{{ route('citas.cancelar', $cita->idcita) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Sí, cancelar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <footer class="footer-barber py-3 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>