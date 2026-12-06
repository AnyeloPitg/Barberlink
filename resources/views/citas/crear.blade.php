<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar cita | BARBERLINK</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @include('partials.barber-style')

    <style>
        /* ===== Servicios ===== */
        .servicio-check { display: none; }
        .servicio-label {
            display: flex; align-items: center; gap: .6rem;
            padding: .5rem .7rem;
            border: 1px solid rgba(200, 162, 107, .18);
            border-radius: .4rem;
            cursor: pointer;
            transition: all .2s ease;
            background: rgba(22, 32, 47, .5);
            margin-bottom: .3rem;
        }
        .servicio-label:hover {
            border-color: rgba(212, 175, 55, .45);
            background: rgba(22, 32, 47, .8);
        }
        .servicio-check:checked + .servicio-label {
            border-color: var(--bb-gold);
            background: rgba(212, 175, 55, .12);
        }
        .check-icon {
            width: 16px; height: 16px;
            border: 2px solid rgba(200, 162, 107, .4);
            border-radius: 3px;
            display: inline-flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: transparent; font-size: .65rem;
        }
        .servicio-check:checked + .servicio-label .check-icon {
            color: var(--bb-gold);
        }
        .servicio-info { flex: 1; }
        .servicio-nombre { font-weight: 600; color: var(--bb-text); font-size: .75rem; }
        .servicio-meta { font-size: .6rem; color: var(--bb-muted); }
        .servicio-precio { font-weight: 700; color: var(--bb-gold); font-size: .8rem; white-space: nowrap; }

        /* ===== Scroll interno servicios ===== */
        .servicios-scroll {
            max-height: 420px;
            overflow-y: auto;
            padding-right: .3rem;
        }
        .servicios-scroll::-webkit-scrollbar { width: 5px; }
        .servicios-scroll::-webkit-scrollbar-track { background: rgba(22, 32, 47, .5); border-radius: 3px; }
        .servicios-scroll::-webkit-scrollbar-thumb { background: rgba(200, 162, 107, .3); border-radius: 3px; }

        /* ===== Slots ===== */
        .slot-btn {
            border: 1px solid rgba(200, 162, 107, .3);
            color: var(--bb-gold);
            background: transparent;
            border-radius: .3rem;
            padding: .3rem .2rem;
            font-size: .7rem;
            font-weight: 600;
            transition: all .2s ease;
            cursor: pointer;
        }
        .slot-btn:hover { background: rgba(212, 175, 55, .15); }
        .slot-btn.active {
            background: var(--bb-gold);
            color: #111827;
            border-color: var(--bb-gold);
        }

        /* ===== Tarjetas compactas ===== */
        .card-compact {
            background: rgba(22, 32, 47, .88);
            border: 1px solid rgba(200, 162, 107, .18);
            border-radius: .6rem;
            padding: .8rem;
            margin-bottom: .6rem;
        }
        .card-compact h6 {
            font-size: .8rem;
            margin-bottom: .5rem;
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
                <a href="{{ route('hclient') }}" class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver al panel
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 section-texture" style="padding-top: 80px;">
        <div class="container py-3">

            <div class="text-center mb-3">
                <p class="hero-badge text-uppercase mb-1" style="font-size: .7rem;">Reserva tu espacio</p>
                <h1 class="h4 fw-bold mb-0">
                    Agendar <span class="text-gold">cita</span>
                </h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('citas.guardar') }}" id="formCita">
                @csrf

                <div class="row g-3">

                    {{-- ===== COLUMNA IZQUIERDA: SERVICIOS ===== --}}
                    <div class="col-12 col-lg-7">
                        <div class="card-compact">
                            <h6 class="text-gold">
                                <i class="bi bi-scissors me-1"></i>Servicios
                                <small class="text-secondary ms-2" style="font-weight: 400;">Elige uno o varios</small>
                            </h6>

                            <div class="servicios-scroll">
                                @foreach ($servicios as $s)
                                    <div>
                                        <input type="checkbox"
                                               name="idservicios[]"
                                               value="{{ $s->idservicio }}"
                                               id="serv-{{ $s->idservicio }}"
                                               class="servicio-check"
                                               data-duracion="{{ $s->duracion }}"
                                               data-precio="{{ $s->precio }}"
                                               {{ $idservicioPre == $s->idservicio ? 'checked' : '' }}>
                                        <label for="serv-{{ $s->idservicio }}" class="servicio-label">
                                            <span class="check-icon"><i class="bi bi-check-lg"></i></span>
                                            <div class="servicio-info">
                                                <div class="servicio-nombre">{{ $s->nombre }}</div>
                                                <div class="servicio-meta">
                                                    <i class="bi bi-clock me-1"></i>{{ $s->duracion }} min
                                                </div>
                                            </div>
                                            <div class="servicio-precio">
                                                ${{ number_format($s->precio, 0, ',', '.') }}
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- ===== COLUMNA DERECHA: TODO LO DEMÁS ===== --}}
                    <div class="col-12 col-lg-5">

                        {{-- Barbero + Fecha en fila --}}
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="card-compact">
                                    <h6 class="text-gold">
                                        <i class="bi bi-person-badge me-1"></i>Barbero
                                    </h6>
                                    <select name="idbarbero" id="idbarbero" class="form-control form-control-sm" required>
                                        <option value="">Selecciona...</option>
                                        @foreach ($barberos as $b)
                                            <option value="{{ $b->idbarbero }}">
                                                {{ $b->nombre }} {{ $b->apellido }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-compact">
                                    <h6 class="text-gold">
                                        <i class="bi bi-calendar3 me-1"></i>Fecha
                                    </h6>
                                    <input type="date" name="fecha" id="fecha" class="form-control form-control-sm"
                                           min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Resumen --}}
                        <div class="card-compact" style="background: rgba(212,175,55,.05); border-color: rgba(212,175,55,.25);">
                            <h6 class="text-gold">
                                <i class="bi bi-receipt me-1"></i>Resumen
                            </h6>
                            <div id="resumen-servicios" class="mb-2">
                                <small class="text-secondary" style="font-size: .7rem;">Sin servicios seleccionados.</small>
                            </div>
                            <hr style="border-color: rgba(200, 162, 107, .2); margin: .3rem 0;">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary" style="font-size: .7rem;">Duración:</small>
                                <span class="fw-bold text-gold" id="resumen-duracion" style="font-size: .8rem;">0 min</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary" style="font-size: .7rem;">Total:</small>
                                <span class="fw-bold text-gold" id="resumen-precio" style="font-size: .8rem;">$0</span>
                            </div>
                        </div>

                        {{-- Horarios --}}
                        <div class="card-compact">
                            <h6 class="text-gold">
                                <i class="bi bi-clock me-1"></i>Horarios
                            </h6>

                            <div id="slots-loader" class="text-center py-2 text-secondary">
                                <i class="bi bi-hourglass-split d-block mb-1"></i>
                                <small style="font-size: .65rem;">Selecciona servicios, barbero y fecha.</small>
                            </div>

                            <div id="slots-container" class="d-none">
                                <div class="row g-1" id="slots-grid"></div>
                            </div>

                            <div id="slots-empty" class="d-none text-center py-2">
                                <small class="text-secondary" style="font-size: .65rem;">Sin horarios disponibles.</small>
                            </div>

                            <input type="hidden" name="hora" id="hora" required>
                        </div>

                        {{-- Notas --}}
                        <div class="card-compact">
                            <h6 class="text-gold">
                                <i class="bi bi-chat-left-text me-1"></i>Notas
                            </h6>
                            <textarea name="notas" class="form-control form-control-sm" rows="2"
                                      placeholder="Opcional..."></textarea>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" id="btn-submit" class="btn btn-gold w-100 py-2" disabled>
                            <i class="bi bi-check-circle me-1"></i>Confirmar reserva
                        </button>

                    </div>

                </div>
            </form>

        </div>
    </main>

    <footer class="footer-barber py-3 text-center text-secondary small">
        <div class="container-fluid px-4 px-lg-5">© {{ date('Y') }} BARBERLINK</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const form = document.getElementById('formCita');
        const selBarb = document.getElementById('idbarbero');
        const inpFecha = document.getElementById('fecha');
        const inpHora = document.getElementById('hora');
        const btnSubmit = document.getElementById('btn-submit');

        const loader = document.getElementById('slots-loader');
        const container = document.getElementById('slots-container');
        const empty = document.getElementById('slots-empty');
        const grid = document.getElementById('slots-grid');

        const resServ = document.getElementById('resumen-servicios');
        const resDur = document.getElementById('resumen-duracion');
        const resPre = document.getElementById('resumen-precio');

        const MARGEN = 10;

        function actualizarResumen() {
            const checks = document.querySelectorAll('.servicio-check:checked');
            let duracionTotal = 0;
            let precioTotal = 0;
            let html = '';

            if (checks.length === 0) {
                resServ.innerHTML = '<small class="text-secondary" style="font-size: .7rem;">Sin servicios seleccionados.</small>';
                resDur.textContent = '0 min';
                resPre.textContent = '$0';
                return;
            }

            checks.forEach(chk => {
                const dur = parseInt(chk.dataset.duracion);
                const pre = parseInt(chk.dataset.precio);
                const nombre = chk.nextElementSibling.querySelector('.servicio-nombre').textContent;

                duracionTotal += dur + MARGEN;
                precioTotal += pre;

                html += `<div class="d-flex justify-content-between mb-1" style="font-size: .7rem;">
                    <span class="text-light">${nombre}</span>
                    <span class="text-gold">$${pre.toLocaleString('es-CO')}</span>
                </div>`;
            });

            resServ.innerHTML = html;
            resDur.textContent = duracionTotal + ' min';
            resPre.textContent = '$' + precioTotal.toLocaleString('es-CO');
        }

        document.querySelectorAll('.servicio-check').forEach(chk => {
            chk.addEventListener('change', () => {
                actualizarResumen();
                cargarSlots();
            });
        });

        selBarb.addEventListener('change', cargarSlots);
        inpFecha.addEventListener('change', cargarSlots);

        function actualizarSubmit() {
            btnSubmit.disabled = !inpHora.value;
        }

        function cargarSlots() {
            const checks = document.querySelectorAll('.servicio-check:checked');
            const idservicios = Array.from(checks).map(c => c.value);
            const idbarbero = selBarb.value;
            const fecha = inpFecha.value;

            inpHora.value = '';
            actualizarSubmit();
            grid.innerHTML = '';
            loader.classList.remove('d-none');
            container.classList.add('d-none');
            empty.classList.add('d-none');

            if (idservicios.length === 0 || !idbarbero || !fecha) {
                loader.classList.add('d-none');
                return;
            }

            fetch('{{ route('citas.disponibilidad') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ idservicios, idbarbero, fecha })
            })
            .then(r => r.json())
            .then(data => {
                loader.classList.add('d-none');

                if (data.vacio) {
                    empty.classList.remove('d-none');
                    return;
                }

                container.classList.remove('d-none');

                data.slots.forEach(hora => {
                    const col = document.createElement('div');
                    col.className = 'col-4 col-sm-3';

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'slot-btn w-100';
                    btn.textContent = hora;

                    btn.addEventListener('click', () => {
                        grid.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        inpHora.value = hora;
                        actualizarSubmit();
                    });

                    col.appendChild(btn);
                    grid.appendChild(col);
                });
            })
            .catch(err => {
                loader.classList.add('d-none');
                empty.classList.remove('d-none');
                console.error(err);
            });
        }

        // Al cargar, si hay servicios precargados
        document.addEventListener('DOMContentLoaded', () => {
            const checks = document.querySelectorAll('.servicio-check:checked');
            if (checks.length > 0) {
                actualizarResumen();
                if (selBarb.value && inpFecha.value) cargarSlots();
            }
        });
    </script>
</body>
</html>