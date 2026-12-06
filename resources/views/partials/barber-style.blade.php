{{-- =====================================================
     PLANTILLA BARBERLINK — REGLA 60 / 30 / 10
     60% oscuro (dominante) · 30% cálido (secundario) · 10% dorado (acento)
     Se incluye con: @include('partials.barber-style')
     ===================================================== --}}
<style>
    /* ==========================================================
       1. VARIABLES DE DISEÑO
       ========================================================== */
    :root {
        /* ========== 60% DOMINANTE · fondo, lujo, masculinidad ========== */
        --bb-dark:   #0b0f19;
        --bb-dark-2: #111827;
        --bb-dark-3: #1f2937;

        /* ========== 30% SECUNDARIO · superficies y tonos cálidos ========== */
        --bb-surface: #16202f;          /* tarjetas y paneles (capa media) */
        --bb-amber:  #c8a26b;           /* subtítulos y etiquetas cálidas */
        --bb-amber-soft: #dfc9a0;
        --bb-muted:  #9ca3af;           /* texto secundario */
        --bb-border: rgba(200, 162, 107, .18);  /* bordes cálidos */

        /* ========== 10% ACENTO · dorado de la marca ========== */
        --bb-gold: #d4af37;
        --bb-gold-soft: #e8cf7a;

        --bb-text: #e5e7eb;             /* texto principal (neutro claro) */
    }

    /* ==========================================================
       2. BASE Y ESTRUCTURA
       ========================================================== */
    html {
        scroll-behavior: smooth;
        scroll-padding-top: 5rem;
        /* los anclajes no quedan tapados por el navbar */
    }

/* ==========================================================
   TEXTURA DE SECCIONES · diagonales de barbería, parejas y sin transición
   ========================================================== */
.section-texture {
    background:
        repeating-linear-gradient(135deg,
            rgba(200, 162, 107, .028) 0 2px,
            transparent 2px 16px);
}
    /* ---------- 60%: fondo dominante ---------- */
    body.barber-theme {
        background:
            radial-gradient(circle at top right, rgba(212,175,55,.10), transparent 25%),
            radial-gradient(circle at bottom left, rgba(200,162,107,.07), transparent 20%),
            linear-gradient(135deg, var(--bb-dark), var(--bb-dark-2) 50%, var(--bb-dark-3));
        color: var(--bb-text);
    }

    .barber-page { min-height: 100vh; display: flex; flex-direction: column; }

    .auth-page {
        min-height: 100vh;
        display: flex; align-items: center; justify-content: center;
        padding: 1.5rem;
    }

    /* Franja de barbería: acento pequeño (10%) con identidad */
    .barber-stripe {
        height: 6px;
        background: repeating-linear-gradient(135deg,
            var(--bb-gold) 0 14px,
            var(--bb-dark-2) 14px 28px,
            #f8fafc 28px 42px);
        opacity: .75;
    }

    .footer-barber { border-top: 1px solid rgba(148,163,184,.15); }

    /* ---------- Links: acento dorado (10%) ---------- */
    a { color: var(--bb-gold); text-decoration: none; }
    a:hover { color: var(--bb-gold-soft); }

    /* ==========================================================
       3. MARCA Y TIPOGRAFÍA
       ========================================================== */
    .navbar-brand { font-weight: 800; letter-spacing: 2px; text-transform: uppercase; }
    .navbar-brand span { color: var(--bb-gold); }        /* 10% */
    .text-gold { color: var(--bb-gold) !important; }     /* 10% */
    .text-amber { color: var(--bb-amber) !important; }   /* 30% */

    .brand-icon {
        width: 64px; height: 64px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(212,175,55,.12);
        border: 1px solid rgba(212,175,55,.35);
        color: var(--bb-gold); font-size: 1.8rem;
    }

    .section-title {
        font-weight: 800;
        text-transform: uppercase;
    }

    .hero-badge { letter-spacing: .35em; color: var(--bb-amber); font-size: .8rem; } /* 30% */

    .stars { color: var(--bb-gold); font-size: .9rem; letter-spacing: 2px; }

    /* ==========================================================
       4. BOTONES
       ========================================================== */
    /* ---------- Botones: el CTA lleva el 10% dorado ---------- */
    .btn-gold {
        background: linear-gradient(135deg, var(--bb-gold), #b8860b);
        border: none; color: #111827; font-weight: 700;
        transition: all .25s ease;
    }
    .btn-gold:hover {
        background: linear-gradient(135deg, var(--bb-gold-soft), var(--bb-gold));
        color: #111827; transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(212,175,55,.22);
    }

    .btn-outline-gold {
        border: 1px solid rgba(212,175,55,.45);
        color: var(--bb-gold); font-weight: 700;
        transition: all .25s ease;
    }
    .btn-outline-gold:hover { background: rgba(212,175,55,.12); color: var(--bb-gold-soft); }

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

    .btn-hero:hover {
        background: var(--bb-gold);
        color: #111827;
    }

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

    .btn-hero-outline:hover {
        border-color: var(--bb-gold);
        color: var(--bb-gold);
    }

    /* ==========================================================
       5. TARJETAS Y COMPONENTES
       ========================================================== */
    /* ---------- 30%: tarjetas en superficie media cálida ---------- */
    .card-barber {
        background: rgba(22, 32, 47, .88);   /* --bb-surface con alpha */
        border: 1px solid var(--bb-border);
        border-radius: 1rem;
        height: 100%;
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    }
    .card-barber:hover {
        transform: translateY(-6px);
        border-color: rgba(212,175,55,.45);  /* el hover sí usa el 10% */
        box-shadow: 0 15px 35px rgba(0,0,0,.45);
    }

    /* Icono: fondo 30%, glifo 10% */
    .feature-icon {
        width: 3.5rem; height: 3.5rem;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: .9rem;
        background: rgba(200,162,107,.12);
        border: 1px solid rgba(200,162,107,.22);
        color: var(--bb-gold); font-size: 1.6rem;
    }

    .avatar {
        width: 72px; height: 72px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(200,162,107,.12);
        border: 2px solid rgba(212,175,55,.35);
        color: var(--bb-gold); font-weight: 700; font-size: 1.1rem;
    }

    /* ---------- Micro-acentos funcionales (dentro del 10%) ---------- */
    .badge-urgency {
        background: rgba(231,76,60,.15); color: #e74c3c;
        font-weight: 600; font-size: .7rem; letter-spacing: .06em;
    }
    .badge-available {
        background: rgba(46,204,113,.15); color: #2ecc71;
        font-weight: 600; font-size: .7rem;
    }

    /* ---------- Números en blanco (neutro del 60%) con micro-línea dorada (10%) ---------- */
    .stat-number {
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
    }

    .stat-number::after {
        content: '';
        display: block;
        width: 28px;
        height: 3px;
        background: var(--bb-gold);
        margin: .5rem auto 0;
        border-radius: 2px;
    }

    /* ==========================================================
       6. CARTAS CON FOTO (servicios y barberos)
       NOTA: el bloque B refina al bloque A en cascada;
       por eso A va primero y B después, tal como nacieron.
       ========================================================== */

    /* ---------- Bloque A ---------- */
    /* ---------- Fondo del servicio: sutil en reposo, protagonista en hover ---------- */
    .card-servicio-bg {
        opacity: .16;
        transition: opacity .4s ease, transform .6s ease;
    }

    a:hover .card-servicio-bg {
        opacity: .55;               /* el corte se ve claro al pasar el ratón */
        transform: scale(1.05);
    }

    /* ---------- La información se despide en hover; el botón se queda ---------- */
    .card-servicio-info {
        transition: opacity .3s ease, transform .3s ease;
    }

    a:hover .card-servicio-info {
        opacity: 0;
        transform: translateY(-12px);
        pointer-events: none;
    }

    /* ---------- Botón fantasma en hover ---------- */
    .card-servicio-btn {
        transition: opacity .2s ease;
    }

    a:hover .card-servicio-btn {
        opacity: .40;                 /* baja bastante: la carta queda como vitrina */
    }

    /* Pero si el ratón apunta al botón, revive para el clic */
    a:hover .card-servicio-btn:hover {
        opacity: 1;
    }

    /* ---------- Descripción con más contraste ---------- */
    .card-servicio-desc {
        color: #cbd0d6;             /* gris claro legible sobre el fondo oscuro */
    }

    /* ---------- Bloque B (fuente única) ---------- */
    /* Reposo: la foto susurra */
    .card-servicio-bg {
        opacity: .16;
    }

    /* Transiciones suaves */
    .card-servicio-bg,
    .card-servicio-info,
    .card-servicio-btn {
        transition: opacity .35s ease, transform .5s ease;
    }

    /* Hover SOLO en cartas con foto: la foto se revela */
    .carta-con-foto:hover .card-servicio-bg {
        opacity: .55;
        transform: scale(1.05);
    }

    /* El texto se despide hacia arriba */
    .carta-con-foto:hover .card-servicio-info {
        opacity: 0;
        transform: translateY(-12px);
        pointer-events: none;
    }

    /* Botón fantasma (servicios); revive al apuntarlo */
    .carta-con-foto:hover .card-servicio-btn {
        opacity: .22;
    }

    .carta-con-foto:hover .card-servicio-btn:hover {
        opacity: 1;
    }

    /* Descripción con contraste */
    .card-servicio-desc {
        color: #d6dce6;
    }

      /* ==========================================================
   MENÚ DE SERVICIOS (lista editorial, reposo calmado)
   ========================================================== */
.menu-servicios {
    max-width: 52rem;
    margin: 0 auto;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 1.1rem;
    padding: 1.15rem .9rem;
    border-bottom: 1px solid rgba(200, 162, 107, .14);
    border-radius: .8rem;
    transition: background .25s ease, transform .25s ease;
}

.menu-item:hover {
    background: rgba(22, 32, 47, .55);
    transform: translateX(6px);
}

/* Miniatura: la foto vive aquí, no tiñendo toda la carta */
.menu-thumb {
    width: 62px; height: 62px;
    flex-shrink: 0;
    border-radius: .9rem;
    overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center;
    background: rgba(200, 162, 107, .10);
    border: 1px solid rgba(200, 162, 107, .18);
    color: var(--bb-gold);
    font-size: 1.3rem;
    transition: border-color .25s ease;
}

.menu-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.menu-item:hover .menu-thumb img { transform: scale(1.12); }
.menu-item:hover .menu-thumb { border-color: rgba(212, 175, 55, .45); }

.menu-body { flex: 1; min-width: 0; }

/* Nombre · línea de puntos · precio (identidad de carta de barbería) */
.menu-linea {
    display: flex;
    align-items: baseline;
    gap: .6rem;
}

.menu-nombre {
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    font-size: .95rem;
    color: var(--bb-text);
    transition: color .25s ease;
}

.menu-item:hover .menu-nombre { color: var(--bb-gold); }

.menu-puntos {
    flex: 1;
    border-bottom: 2px dotted rgba(200, 162, 107, .35);
    transform: translateY(-4px);
}

.menu-precio {
    font-weight: 800;
    color: var(--bb-gold);
    font-size: 1.05rem;
    white-space: nowrap;
}

.menu-desc {
    margin: .25rem 0 0;
    color: var(--bb-muted);
    font-size: .82rem;
}

.menu-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: .35rem;
    flex-shrink: 0;
}

.menu-duracion {
    font-size: .7rem;
    letter-spacing: .08em;
    color: var(--bb-muted);
    border: 1px solid rgba(148, 163, 184, .25);
    border-radius: 999px;
    padding: .18rem .6rem;
}

.menu-reservar {
    font-size: .8rem;
    font-weight: 700;
    color: var(--bb-gold);
    display: inline-flex;
    align-items: center;
    gap: .35rem;
}

.menu-reservar i { transition: transform .25s ease; }
.menu-item:hover .menu-reservar i { transform: translateX(4px); }

/* Móvil: la meta baja a una fila propia */
@media (max-width: 575.98px) {
    .menu-item { flex-wrap: wrap; }
    .menu-meta {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding-left: calc(62px + 1.1rem);
    }
}

    /* ==========================================================
       7. AUTENTICACIÓN Y FORMULARIOS
       ========================================================== */
    .auth-card {
        width: 100%; max-width: 28.75rem;
        background: rgba(22, 32, 47, .92);   /* 30% superficie */
        border: 1px solid rgba(212,175,55,.2);
        border-radius: 1.2rem;
        box-shadow: 0 25px 60px rgba(0,0,0,.5);
    }

    .form-label { color: var(--bb-text); }
    .form-control {
        background: var(--bb-dark-3); border: 1px solid #374151;
        color: var(--bb-text); padding: .8rem 2.6rem; border-radius: .8rem;
    }
    .form-control:focus {
        background: var(--bb-dark-3); border-color: var(--bb-gold);
        color: var(--bb-text); box-shadow: 0 0 0 .25rem rgba(212,175,55,.15);
    }
    .form-control::placeholder { color: #6b7280; }

    .form-check-input { background-color: var(--bb-dark-3); border-color: #4b5563; }
    .form-check-input:checked { background-color: var(--bb-gold); border-color: var(--bb-gold); }
    .form-check-input:focus { box-shadow: 0 0 0 .25rem rgba(212,175,55,.15); border-color: var(--bb-gold); }

    .input-icon {
        position: absolute; left: .9rem; top: 50%;
        transform: translateY(-50%); color: var(--bb-muted);
    }

    .password-toggle {
        position: absolute; right: .4rem; top: 50%;
        transform: translateY(-50%); color: var(--bb-muted);
        border: none; background: transparent; padding: .45rem .7rem;
    }
    .password-toggle:hover { color: var(--bb-gold); }

    /* ==========================================================
       8. HERO Y NAVBAR DEL INDEX
       ========================================================== */
    .hero-full {
        min-height: 100vh;
        background:
            linear-gradient(rgba(11, 15, 25, .55), rgba(11, 15, 25, .92)),
            url('{{ asset('images/background-index.jpg') }}');
        background-position: center;
        background-size: cover;
        display: flex;
        flex-direction: column;
    }

    /* ---------- Navbar ---------- */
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
    .nav-link-hero.active {
        color: var(--bb-gold);
    }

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

    .scroll-down {
        width: 52px;
        height: 52px;
        border: 1px solid rgba(255, 255, 255, .4);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin: 0 auto 2rem;
        animation: float 2.2s ease-in-out infinite;
    }

    .scroll-down:hover {
        border-color: var(--bb-gold);
        color: var(--bb-gold);
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(8px);
        }
    }

    /* ==========================================================
       9. PAGINACIÓN DORADA
       ========================================================== */
    .pagination {
        --bs-pagination-bg: #111827;
        --bs-pagination-border-color: rgba(212,175,55,.25);
        --bs-pagination-color: var(--bb-gold);
        --bs-pagination-hover-bg: rgba(212,175,55,.12);
        --bs-pagination-hover-color: var(--bb-gold);
        --bs-pagination-hover-border-color: rgba(212,175,55,.4);
        --bs-pagination-active-bg: var(--bb-gold);
        --bs-pagination-active-border-color: var(--bb-gold);
        --bs-pagination-active-color: #0b0f19;
        --bs-pagination-disabled-bg: #0b0f19;
        --bs-pagination-disabled-color: #6b7280;
        --bs-pagination-disabled-border-color: rgba(212,175,55,.15);
    }

    /* ==========================================================
       10. RESPONSIVE Y PANTALLAS GRANDES
       ========================================================== */
    /* ---------- Navbar de escritorio: menú al centro verdadero, botones a la derecha ---------- */
    @media (min-width: 992px) {

        /* El colapso crece hasta llenar el navbar y manda su contenido al extremo derecho */
        #navHero {
            flex-grow: 1;
            justify-content: flex-end;
        }

        /* El menú se ancla al 50% exacto de la pantalla (centro horizontal y vertical) */
        #navbarHero .navbar-nav {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            margin: 0;
        }
    }

    @media (min-width: 1920px) {
        html { font-size: 18px; }
        .container, .container-xxl { max-width: 1720px; }
    }

    @media (min-width: 2560px) {
        html { font-size: 22px; }
        .container, .container-xxl { max-width: 2300px; }
        .auth-card { max-width: 34rem; }
    }

    @media (min-width: 3840px) {
        html { font-size: 30px; }
        .container, .container-xxl { max-width: 3450px; }
        .auth-card { max-width: 36rem; }
    }

  
</style>