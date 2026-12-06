<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi agenda | BARBERLINK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')
</head>

<body class="barber-theme barber-page d-flex flex-column min-vh-100">

    <div class="barber-stripe"></div>

    @php
        $user = auth()->user();
        $nombreCompleto = ucwords(strtolower(trim($user->nombre . ' ' . ($user->apellido ?? ''))));
        $idbarbero = $user->barbero->idbarbero ?? null;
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
                <a href="{{ route('hbarbero') }}" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver al panel
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 section-texture" style="padding-top: 100px;">
        <div class="container py-5">

            {{-- Encabezado --}}
            <div class="text-center mb-5">
                <p class="hero-badge text-uppercase mb-2">Gestión de horarios</p>
                <h1 class="h2 fw-bold">
                    Mi <span class="text-gold">agenda</span>
                </h1>
                <p class="text-secondary small">
                    Define los días y horas en que estarás disponible para atender citas.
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

            {{-- ===== FILA 1: Formulario + Tabla ===== --}}
            <div class="row g-4 mb-4">

                {{-- Columna IZQUIERDA: Formulario para agregar horario --}}
                <div class="col-12 col-lg-5">
                    <div class="card-barber p-4">
                        <h5 class="text-gold mb-4">
                            <i class="bi bi-calendar-plus me-2"></i>Definir horario
                        </h5>

                        <form method="POST" action="{{ route('barbero.agenda.guardar') }}">
                            @csrf
                            <input type="hidden" name="idbarbero" value="{{ $idbarbero }}">

                            <div class="mb-3">
                                <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                    <i class="bi bi-calendar3 me-1"></i>Fecha
                                </label>
                                <input type="date" name="fecha" class="form-control"
                                       min="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                        <i class="bi bi-clock me-1"></i>Inicio
                                    </label>
                                    <input type="time" name="horainicio" class="form-control"
                                           value="09:00" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-uppercase" style="letter-spacing: .1em;">
                                        <i class="bi bi-clock-fill me-1"></i>Fin
                                    </label>
                                    <input type="time" name="horafin" class="form-control"
                                           value="19:00" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gold w-100 py-2">
                                <i class="bi bi-check-circle me-1"></i>Guardar horario
                            </button>

                            <small class="text-secondary d-block text-center mt-2">
                                Si ya existe horario para esa fecha, se actualizará.
                            </small>
                        </form>
                    </div>
                </div>

                {{-- Columna DERECHA: Tabla de horarios definidos --}}
                <div class="col-12 col-lg-7">
                    <div class="card-barber p-4">
                        <h5 class="text-gold mb-4">
                            <i class="bi bi-calendar-week me-2"></i>Mis horarios definidos
                        </h5>

                        @if ($agenda->isEmpty())
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-2"></i>
                                <p class="text-secondary mb-0">
                                    Aún no has definido ningún horario.<br>
                                    Usa el formulario para agregar tu disponibilidad.
                                </p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="text-secondary small text-uppercase">
                                            <th>Fecha</th>
                                            <th>Horario</th>
                                            <th>Duración</th>
                                            <th class="text-end">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agenda as $item)
                                            <tr>
                                                <td class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                                    <br>
                                                    <small class="text-secondary">
                                                        {{ \Illuminate\Support\Str::ucfirst(
                                                            \Carbon\Carbon::parse($item->fecha)->isoFormat('dddd')
                                                        ) }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-transparent border border-secondary text-light">
                                                        {{ \Carbon\Carbon::parse($item->horainicio)->format('H:i') }}
                                                        -
                                                        {{ \Carbon\Carbon::parse($item->horafin)->format('H:i') }}
                                                    </span>
                                                </td>
                                                <td class="small text-secondary">
                                                    {{ $item->duracionEnMinutos() }} min
                                                </td>
                                                <td class="text-end">
                                                    {{-- Botón que abre el modal de confirmación --}}
                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            title="Eliminar horario"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEliminar"
                                                            data-idagenda="{{ $item->idagenda }}"
                                                            data-fecha="{{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}"
                                                            data-dia="{{ \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::parse($item->fecha)->isoFormat('dddd')) }}"
                                                            data-horario="{{ \Carbon\Carbon::parse($item->horainicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->horafin)->format('H:i') }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ===== FILA 2: Tarjeta de información ===== --}}
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="card-barber p-4">
                        <h6 class="text-gold mb-3">
                            <i class="bi bi-info-circle me-2"></i>Información
                        </h6>
                        <ul class="small text-secondary mb-0 ps-3">
                            <li>Los clientes solo podrán agendar dentro de tus horarios.</li>
                            <li>Si no defines horario para un día, aparecerás como <b>no disponible</b>.</li>
                            <li>Entre cada cita se agregan <b>10 minutos de limpieza</b> automáticamente.</li>
                            <li>Los horarios se ofrecen cada <b>15 minutos</b>.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- ===== MODAL DE CONFIRMACIÓN PARA ELIMINAR ===== --}}
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(22, 32, 47, .95); border: 1px solid rgba(200, 162, 107, .25);">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-gold">
                        <i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body py-4">
                    <p class="text-light mb-3">
                        ¿Estás seguro de eliminar el siguiente horario?
                    </p>

                    <div class="p-3 rounded mb-3" style="background: rgba(212, 175, 55, .08); border-left: 3px solid var(--bb-gold);">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary">Fecha:</small>
                            <span class="fw-semibold text-light" id="modal-fecha">—</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary">Día:</small>
                            <span class="fw-semibold text-light" id="modal-dia">—</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary">Horario:</small>
                            <span class="fw-semibold text-light" id="modal-horario">—</span>
                        </div>
                    </div>

                    <p class="text-danger small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Ese día aparecerás como <b>no disponible</b> y los clientes no podrán agendar.
                    </p>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancelar
                    </button>

                    {{-- Formulario de eliminación (se llena dinámicamente) --}}
                    <form method="POST" id="formEliminar" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Sí, eliminar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

   <script>
    const modalEliminar = document.getElementById('modalEliminar');
    modalEliminar.addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;

        // Datos del botón
        const idagenda = boton.getAttribute('data-idagenda');
        const fecha    = boton.getAttribute('data-fecha');
        const dia      = boton.getAttribute('data-dia');
        const horario  = boton.getAttribute('data-horario');

        // Llenar el modal
        document.getElementById('modal-fecha').textContent   = fecha;
        document.getElementById('modal-dia').textContent     = dia;
        document.getElementById('modal-horario').textContent = horario;

        // ✅ Construir la URL en JavaScript puro (sin Blade)
        document.getElementById('formEliminar').action =
            '/barberlink/public/barbero/agenda/' + idagenda;
    });
</script>
</body>
</html>