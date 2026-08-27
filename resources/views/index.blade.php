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
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 5rem; /* los anclajes no quedan tapados por el navbar */
        }
/* Números en blanco (neutro del 60%) con micro-línea dorada (10%) */
.stat-number {
    font-size: clamp(2rem, 4vw, 3.2rem);
    font-weight: 800;
    color: #ffffff;
    line-height: 1;
}
.stat-number::after {
    content: '';
    display: block;
    width: 28px; height: 3px;
    background: var(--bb-gold);
    margin: .5rem auto 0;
    border-radius: 2px;
}             
        .hero-full {
            min-height: 100vh;
            background:
                linear-gradient(rgba(11, 15, 25, .55), rgba(11, 15, 25, .92)),
                url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1920&q=80');
            background-position: center;
            background-size: cover;
            display: flex;
            flex-direction: column;
        }

        /* ---------- Navbar fijo que cambia al bajar ---------- */
        .navbar-hero {
            background: transparent;
            padding: 1.25rem 0;
            transition: background .35s ease, padding .35s ease, box-shadow .35s ease;
        }

        .navbar-hero.navbar-scrolled {
            background: rgba(11, 15, 25, .92);
            backdrop-filter: blur(10px);
            padding: .7rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .45);
            border-bottom: 1px solid rgba(212, 175, 55, .18);
        }

        .nav-link-hero {
            color: #e5e7eb;
            font-size: .8rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            font-weight: 600;
        }
        .nav-link-hero:hover,
        .nav-link-hero.active { color: var(--bb-gold); }

        .hero-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-tagline {
            color: var(--bb-gold);
            letter-spacing: .45em;
            font-size: .85rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .hero-title {
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
            font-size: clamp(2.4rem, 6vw, 4.8rem);
            line-height: 1.08;
        }

        .hero-info {
            color: rgba(229, 231, 235, .75);
            letter-spacing: .22em;
            font-size: .8rem;
            text-transform: uppercase;
        }

        .btn-hero {
            background: #fff;
            color: #111827;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            border: none;
            border-radius: .3rem;
            padding: .9rem 2.2rem;
            font-size: .85rem;
        }
        .btn-hero:hover { background: var(--bb-gold); color: #111827; }

        .btn-hero-outline {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .45);
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            border-radius: .3rem;
            padding: .9rem 2.2rem;
            font-size: .85rem;
        }
        .btn-hero-outline:hover { border-color: var(--bb-gold); color: var(--bb-gold); }

        .scroll-down {
            width: 52px; height: 52px;
            border: 1px solid rgba(255, 255, 255, .4);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin: 0 auto 2rem;
            animation: float 2.2s ease-in-out infinite;
        }
        .scroll-down:hover { border-color: var(--bb-gold); color: var(--bb-gold); }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(8px); }
        }

        .section-title { font-weight: 800; text-transform: uppercase; }
    </style>
</head>
<body class="barber-theme">

    @php
        $user = auth()->user();
        $panel = null;

        if ($user) {
            $panel = $user->rol === 'administrador'
                ? route('hadmin')
                : ($user->rol === 'barbero' ? route('hbarbero') : route('hclient'));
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
                                <i class="bi bi-grid-1x2 me-1"></i> Ir al panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm px-3">Iniciar sesión</a>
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
                        <a href="{{ $panel }}" class="btn btn-hero">Reservar cita</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-hero">Reservar cita</a>
                        <a href="{{ route('login') }}" class="btn btn-hero-outline">Iniciar sesión</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Flecha de scroll --}}
        <a href="#servicios" class="scroll-down text-decoration-none">
            <i class="bi bi-arrow-down"></i>
        </a>
    </header>

    {{-- ==================== SERVICIOS ==================== --}}
    <section class="container-xxl py-5" id="servicios">
        <div class="text-center mb-5">
            <p class="hero-tagline mb-2">Nuestros servicios</p>
            <h2 class="section-title text-light">Elige tu estilo</h2>
        </div>

        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card-barber p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-scissors"></i></div>
                    <h5 class="text-light">Corte clásico</h5>
                    <p class="small text-secondary">Corte tradicional con acabado limpio.</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-gold fw-bold">$15.000</span>
                        <small class="text-secondary">30 min</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card-barber p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-person-check"></i></div>
                    <h5 class="text-light">Arreglo de barba</h5>
                    <p class="small text-secondary">Perfilado y cuidado profesional.</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-gold fw-bold">$10.000</span>
                        <small class="text-secondary">20 min</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card-barber p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-plus-circle"></i></div>
                    <h5 class="text-light">Corte + Barba</h5>
                    <p class="small text-secondary">Combo completo para renovar estilo.</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-gold fw-bold">$22.000</span>
                        <small class="text-secondary">45 min</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card-barber p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-stars"></i></div>
                    <h5 class="text-light">Diseño personalizado</h5>
                    <p class="small text-secondary">Líneas y detalles a tu medida.</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-gold fw-bold">$18.000</span>
                        <small class="text-secondary">35 min</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== BARBEROS ==================== --}}
    <section class="container-xxl py-5" id="barberos">
        <div class="text-center mb-5">
            <p class="hero-tagline mb-2">Equipo</p>
            <h2 class="section-title text-light">Barberos disponibles</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="avatar mb-3">CM</div>
                    <h5 class="text-light mb-1">Carlos M.</h5>
                    <p class="small text-secondary mb-0">Especialista en fades</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="avatar mb-3">JP</div>
                    <h5 class="text-light mb-1">Juan P.</h5>
                    <p class="small text-secondary mb-0">Experto en barba</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-xl-3">
                <div class="card-barber p-4 text-center">
                    <div class="avatar mb-3">AL</div>
                    <h5 class="text-light mb-1">Andrés L.</h5>
                    <p class="small text-secondary mb-0">Diseños personalizados</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== CONTACTO / CTA ==================== --}}
    <section class="container-xxl py-5" id="contacto">
        <div class="card-barber p-5 text-center">
            <h2 class="section-title text-light">¿Listo para renovar tu estilo?</h2>
            <p class="text-secondary mt-3 mb-4">
                Cra 7 # 45-12, Bogotá · Lun a Sáb 9:00 a.m. – 8:00 p.m. · Citas: 300 123 4567
            </p>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                @auth
                    <a href="{{ $panel }}" class="btn btn-gold btn-lg px-4">Ir al panel</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4">Crear cuenta</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-gold btn-lg px-4">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </section>

    <div class="barber-stripe"></div>

    <footer class="footer-barber py-4 text-center text-secondary small">
        <div class="container-xxl">
            © {{ date('Y') }} BARBERLINK · ADSO — Ficha 3230746 · SENA
        </div>
    </footer>

    {{-- Navbar: transparente arriba, sólido al bajar --}}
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