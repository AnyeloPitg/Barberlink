<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica tu código | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-shield-check"></i></div>
            <h1 class="h4 fw-bold text-uppercase" style="letter-spacing:2px; color:var(--bb-gold);">BarberLink</h1>
            <p class="text-secondary small mb-0">Escribe el código que te enviamos</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.verify.check') }}" novalidate>
            @csrf

            <input type="hidden" name="email" value="{{ request('email', old('email')) }}">

            <div class="mb-4">
                <label for="codigo" class="form-label small">Código de 6 dígitos</label>
                <div class="position-relative">
                    <i class="bi bi-hash input-icon"></i>
                    <input type="text" name="codigo" id="codigo" maxlength="6"
                           class="form-control text-center fs-4" style="letter-spacing:10px;"
                           placeholder="000000" required autofocus inputmode="numeric">
                </div>
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
            </button>
        </form>

        <div class="text-center mt-4 small text-secondary">
            ¿No llegó? <a href="{{ route('login') }}">Solicitar otro código</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>