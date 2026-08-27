{{-- =====================================================
     PLANTILLA BARBERLINK — REGLA 60 / 30 / 10
     60% oscuro (dominante) · 30% cálido (secundario) · 10% dorado (acento)
     Se incluye con: @include('partials.barber-style')
     ===================================================== --}}
<style>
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

    /* ---------- Links: acento dorado (10%) ---------- */
    a { color: var(--bb-gold); text-decoration: none; }
    a:hover { color: var(--bb-gold-soft); }

    /* ---------- Marca ---------- */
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

    .hero-badge { letter-spacing: .35em; color: var(--bb-amber); font-size: .8rem; } /* 30% */
    .footer-barber { border-top: 1px solid rgba(148,163,184,.15); }

    /* ---------- Auth ---------- */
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

    /* ---------- Micro-acentos funcionales (dentro del 10%) ---------- */
    .badge-urgency {
        background: rgba(231,76,60,.15); color: #e74c3c;
        font-weight: 600; font-size: .7rem; letter-spacing: .06em;
    }
    .badge-available {
        background: rgba(46,204,113,.15); color: #2ecc71;
        font-weight: 600; font-size: .7rem;
    }

    .stars { color: var(--bb-gold); font-size: .9rem; letter-spacing: 2px; }

    .avatar {
        width: 72px; height: 72px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(200,162,107,.12);
        border: 2px solid rgba(212,175,55,.35);
        color: var(--bb-gold); font-weight: 700; font-size: 1.1rem;
    }

    /* ---------- Responsive pantallas grandes ---------- */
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