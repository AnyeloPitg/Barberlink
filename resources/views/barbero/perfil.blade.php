<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5" style="max-width: 34rem;">

        <div class="text-center mb-4">
            {{-- Foto actual o iniciales --}}
            @if ($barbero->foto)
                <img src="{{ asset($barbero->foto) }}" class="rounded-circle mb-3"
                     style="width: 110px; height: 110px; object-fit: cover; border: 3px solid var(--bb-gold);">
            @else
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold mb-3"
                     style="width: 110px; height: 110px; border: 3px solid var(--bb-gold);
                            background: rgba(212,175,55,.15); color: var(--bb-gold); font-size: 2.2rem;">
                    {{ Str::upper(Str::substr($barbero->nombre, 0, 1)) }}{{ Str::upper(Str::substr($barbero->apellido, 0, 1)) }}
                </div>
            @endif

            <h1 class="h5 fw-bold text-uppercase" style="letter-spacing:2px; color:var(--bb-gold);">
                Mi perfil de barbero
            </h1>
            <small class="text-secondary">Tu foto y especialidad se muestran en la página principal.</small>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small">
                <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('barbero.perfil.update') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label small">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $barbero->nombre) }}" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label small">Apellido</label>
                    <input type="text" name="apellido" value="{{ old('apellido', $barbero->apellido) }}" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small">Teléfono</label>
                <input type="tel" name="telefono" value="{{ old('telefono', $barbero->telefono) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Especialidad</label>
                <input type="text" name="perfil" value="{{ old('perfil', $barbero->perfil) }}"
                       class="form-control" placeholder="Ej: Degradados y diseños">
            </div>

            <div class="mb-4">
                <label class="form-label small">Mi foto (jpg, png o webp, máx 2 MB)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('hbarbero') }}" class="btn btn-outline-gold flex-fill">Cancelar</a>
                <button type="submit" class="btn btn-gold flex-fill">Guardar cambios</button>
            </div>
        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>