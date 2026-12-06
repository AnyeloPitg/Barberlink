<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-scissors"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing:2px; color:var(--bb-gold);">BarberLink</h1>
            <p class="text-secondary small mb-0">Clientes, barberos y administradores</p>
        </div>

        <p class="text-secondary small">
            Escribe tu correo y te enviaremos un <strong class="text-gold">código de 6 dígitos</strong> para entrar. Sin contraseñas.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.send') }}" novalidate>
            @csrf
            <div class="mb-4">
                <label for="email" class="form-label small">Correo electrónico</label>
                <div class="position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control" placeholder="usuario@correo.com" required autofocus>
                </div>
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-send me-2"></i>Enviarme código
            </button>
        </form>

        <div class="text-center mt-4 small text-secondary">
            ¿Nuevo aquí? <a href="{{ route('register') }}">Crea tu cuenta</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>