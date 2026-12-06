<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BARBERLINK | Tu barbería de confianza</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Paleta compartida de BARBERLINK --}}
    @include('partials.barber-style')

    <style>
      
    </style>
</head>

<body class="barber-theme">

    @php
        $user = auth()->user();
        $panel = null;
        $soloVista = false;

        if ($user) {
            $panel =
                $user->rol === 'administrador'
                    ? route('hadmin')
                    : ($user->rol === 'barbero'
                        ? route('hbarbero')
                        : route('hclient'));
            
            $soloVista = in_array($user->rol, ['barbero', 'administrador']);
        }
    @endphp

    {{-- ==================== HERO ==================== --}}
    <header class="hero-full" id="inicio">

        {{-- Navbar FIJO: baja contigo y se vuelve sólido al hacer scroll --}}
        <nav class="navbar navbar-expand-lg navbar-hero fixed-top px-3 px-lg-5" id="navbarHero">
            <div class="container-fluid">
                <a class="navbar-brand text-light" href="#inicio">
                    <i class="bi bi-scissors text-gold me-2"></i>Barber<span>Link</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navHero">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navHero">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link nav-link-hero active" href="#inicio">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link nav-link-hero" href="#servicios">Servicios</a></li>
                        <li class="nav-item"><a class="nav-link nav-link-hero" href="#barberos">Barberos</a></li>
                        <li class="nav-item"><a class="nav-link nav-link-hero" href="#contacto">Contacto</a></li>
                    </ul>

                    <div class="d-flex gap-2">
                        @auth
                            <a href="{{ $panel }}" class="btn btn-gold btn-sm px-3">
                                <i class="bi bi-grid-1x2 me-1"></i> Ir al tablero
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-gold btn-sm px-3">Iniciar Sesión</a>
                            <a href="{{ route('register') }}" class="btn btn-gold btn-sm px-3">Registrarse</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        {{-- Contenido central --}}
        <div class="hero-content px-3">
            <div class="container">
                <p class="hero-tagline mb-3">Mantén tu estilo, luce bien</p>

                <h1 class="hero-title mb-4">
                    La barbería favorita<br>de la ciudad.
                </h1>

                <p class="hero-info mb-5">
                    Cra 7 # 45-12, Bogotá &nbsp;·&nbsp; Citas: 300 123 4567
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    @auth
                        @if ($soloVista)
                            {{-- Barbero / Admin: sin reserva, solo ancla a servicios --}}
                            <a href="#servicios" class="btn btn-hero">Ver servicios</a>
                        @else
                            {{-- Cliente: reserva --}}
                            <a href="{{ route('citas.crear')}}" class="btn btn-hero">Reservar cita</a>
                        @endif
                    @else
                        {{-- Visitante: lleva a registro --}}
                        <a href="{{ route('register') }}" class="btn btn-hero">Reservar cita</a>
                        <a href="{{ route('login') }}" class="btn btn-hero-outline">Entrar con código</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Flecha de scroll --}}
        <a href="#servicios" class="scroll-down text-decoration-none">
            <i class="bi bi-arrow-down"></i>
        </a>
    </header>

{{-- ---------- Servicios: menú editorial ---------- --}}
<section class="py-5  section-texture" id="servicios">
    <div class="container px-4 px-md-5">
        <h2 class="h4 fw-bold text-uppercase text-center mb-2"
            style="color: var(--bb-gold); letter-spacing: 2px;">
            Nuestros servicios
        </h2>
        <p class="text-center text-secondary mb-5" style="font-size: .8rem; letter-spacing: .18em; text-transform: uppercase;">
            Precios claros, sin sorpresas
        </p>

        <div class="menu-servicios">
            @forelse ($servicios as $servicio)
                {{-- Barbero/admin: fila sin enlace ni reserva --}}
                @if ($soloVista)
                    <div class="menu-item">
                        <div class="menu-thumb">
                            @if ($servicio->imagen)
                                <img src="{{ asset($servicio->imagen) }}" alt="">
                            @else
                                <i class="bi bi-scissors"></i>
                            @endif
                        </div>

                        <div class="menu-body">
                            <div class="menu-linea">
                                <span class="menu-nombre">{{ $servicio->nombre }}</span>
                                <span class="menu-puntos"></span>
                                <span class="menu-precio">${{ number_format($servicio->precio, 0, ',', '.') }}</span>
                            </div>
                            <p class="menu-desc">{{ $servicio->descripcion }}</p>
                        </div>

                        <div class="menu-meta">
                            <span class="menu-duracion">{{ $servicio->duracion }} min</span>
                        </div>
                    </div>
             @else
    <a href="{{ route('citas.crear', ['servicio' => $servicio->idservicio]) }}"
       class="menu-item text-reset text-decoration-none">
        <div class="menu-thumb">
            @if ($servicio->imagen)
                <img src="{{ asset($servicio->imagen) }}" alt="">
            @else
                <i class="bi bi-scissors"></i>
            @endif
        </div>

        <div class="menu-body">
            <div class="menu-linea">
                <span class="menu-nombre">{{ $servicio->nombre }}</span>
                <span class="menu-puntos"></span>
                <span class="menu-precio">${{ number_format($servicio->precio, 0, ',', '.') }}</span>
            </div>
            <p class="menu-desc">{{ $servicio->descripcion }}</p>
        </div>

        <div class="menu-meta">
            <span class="menu-duracion">{{ $servicio->duracion }} min</span>
            <span class="menu-reservar">Reservar <i class="bi bi-arrow-right"></i></span>
        </div>
    </a>
@endif
            @empty
                <p class="text-center text-secondary mb-0">
                    <i class="bi bi-hourglass-split me-1"></i>Pronto publicaremos nuestros servicios.
                </p>
            @endforelse
        </div>
    </div>
</section>

   {{-- ---------- Barberos (dinámicos desde la BD) ---------- --}}
<section class="py-5 section-texture" id="barberos">
    <div class="container px-4 px-md-5">
        <h2 class="h4 fw-bold text-uppercase text-center mb-4"
            style="color: var(--bb-gold); letter-spacing: 2px;">
            Nuestros barberos
        </h2>

        <div class="row g-3">
            @forelse ($barberos as $barbero)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-barber p-3 h-100 text-center position-relative overflow-hidden {{ $barbero->foto ? 'carta-con-foto' : '' }}">

                        {{-- Foto de fondo: cover = sin estirar; position = encuadra el rostro --}}
                        @if ($barbero->foto)
                            <img src="{{ asset($barbero->foto) }}" alt=""
                                 class="card-servicio-bg position-absolute top-0 start-0 w-100 h-100"
                                 style="object-fit: cover; object-position: center 70%; pointer-events: none;">
                        @endif

                        <div class="position-relative {{ $barbero->foto ? 'card-servicio-info' : '' }}" style="z-index: 1;">

                            @if ($barbero->foto)
                                <div class="mb-2" style="height: 64px;"></div>
                            @else
                                <div class="mx-auto mb-2 rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                     style="width: 64px; height: 64px; border: 2px solid var(--bb-gold);
                                            background: rgba(212,175,55,.15); color: var(--bb-gold); font-size: 22px;">
                                    {{ Str::upper(Str::substr($barbero->nombre, 0, 1)) }}{{ Str::upper(Str::substr($barbero->apellido, 0, 1)) }}
                                </div>
                            @endif

                            <h3 class="h6 fw-bold mb-1" style="font-size: .9rem;">
                                {{ $barbero->nombre }} {{ $barbero->apellido }}
                            </h3>

                            <small class="text-gold d-block mb-1" style="font-size: .72rem;">
                                <i class="bi bi-scissors me-1"></i>{{ $barbero->perfil ?? 'Barbero profesional' }}
                            </small>

                            <small class="text-secondary d-block" style="font-size: .72rem;">
                                <i class="bi bi-telephone me-1"></i>{{ $barbero->telefono }}
                            </small>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-secondary mb-0">
                        <i class="bi bi-scissors me-1"></i>Pronto presentaremos a nuestro equipo.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>

   {{-- ================= CONTACTO ================= --}}
<section class="py-5 section-texture" id="contacto">
    <div class="container-fluid px-4 px-lg-5">
        <h2 class="h4 fw-bold text-uppercase text-center mb-4"
            style="color: var(--bb-gold); letter-spacing: 2px;">
            Contacto
        </h2>

        <div class="row g-3 justify-content-center">
            <div class="col-12 col-md-4">
                <div class="card-barber p-4 text-center h-100">
                    <i class="bi bi-geo-alt-fill text-gold fs-4 d-block mb-2"></i>
                    <span class="fw-semibold d-block">Cra 7 # 45-12</span>
                    <small class="text-secondary">Bogotá, Colombia</small>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card-barber p-4 text-center h-100">
                    <i class="bi bi-telephone-fill text-gold fs-4 d-block mb-2"></i>
                    <span class="fw-semibold d-block">300 123 4567</span>
                    <small class="text-secondary">Lunes a sábado, 9am – 7pm</small>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card-barber p-4 text-center h-100">
                    <i class="bi bi-envelope-fill text-gold fs-4 d-block mb-2"></i>
                    <span class="fw-semibold d-block">hola@barberlink.com</span>
                    <small class="text-secondary">Respondemos el mismo día</small>
                </div>
            </div>
        </div>
    </div>
</section>

    <div class="barber-stripe"></div>

    <footer class="footer-barber py-5 text-center text-secondary small">
        <div class="container-xxl">
            © {{ date('Y') }} BARBERLINK · ADSO — Ficha 3230746 · SENA
        </div>
    </footer>

    {{-- Navbar dinamica --}}
    <script>
        const navbar = document.getElementById('navbarHero');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>