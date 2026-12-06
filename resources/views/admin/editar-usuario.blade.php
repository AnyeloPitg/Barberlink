<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5" style="max-width: 32rem;">
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-person-gear"></i></div>
            <h1 class="h5 fw-bold text-uppercase" style="letter-spacing:2px; color:var(--bb-gold);">Editar usuario</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.usuario.update', $usuario->getKey()) }}" novalidate>
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label small">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label small">Apellido</label>
                    <input type="text" name="apellido" value="{{ old('apellido', $usuario->apellido) }}" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small">Teléfono</label>
                <input type="tel" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Correo</label>
                <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label small">Rol</label>
                <select name="rol" class="form-select">
                    <option value="cliente" @selected(old('rol', $usuario->rol) === 'cliente')>Cliente</option>
                    <option value="barbero" @selected(old('rol', $usuario->rol) === 'barbero')>Barbero</option>
                    <option value="administrador" @selected(old('rol', $usuario->rol) === 'administrador')>Administrador</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('hadmin') }}" class="btn btn-outline-gold flex-fill">Cancelar</a>
                <button type="submit" class="btn btn-gold flex-fill">Guardar</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>