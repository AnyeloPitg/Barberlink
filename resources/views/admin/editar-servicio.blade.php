@php $esBarbero = auth()->user()->rol === 'barbero'; @endphp
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar servicio | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme auth-page">

    <div class="auth-card p-4 p-md-5" style="max-width: 34rem;">
        <div class="text-center mb-4">
            <div class="brand-icon mb-3"><i class="bi bi-scissors"></i></div>
            <h1 class="h5 fw-bold text-uppercase" style="letter-spacing:2px; color:var(--bb-gold);">
                {{ $esBarbero ? 'Cambiar foto del servicio' : 'Editar servicio' }}
            </h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        {{-- Foto actual --}}
        @if ($servicio->imagen)
            <div class="rounded-3 overflow-hidden mb-3">
                <img src="{{ asset($servicio->imagen) }}" style="width:100%; height:160px; object-fit:cover;">
            </div>
        @endif

        <form method="POST" action="{{ route('admin.servicio.update', $servicio->getKey()) }}" enctype="multipart/form-data" novalidate>
            @csrf

            @if (! $esBarbero)
                <div class="mb-3">
                    <label class="form-label small">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $servicio->nombre) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Descripción</label>
                    <textarea name="descripcion" rows="2" class="form-control">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label small">Precio</label>
                        <input type="number" name="precio" value="{{ old('precio', $servicio->precio) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Duración (min)</label>
                        <input type="number" name="duracion" value="{{ old('duracion', $servicio->duracion) }}" class="form-control" min="5" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Estado</label>
                    <select name="activo" class="form-select">
                        <option value="1" @selected(old('activo', $servicio->activo) == 1)>Visible</option>
                        <option value="0" @selected(old('activo', $servicio->activo) == 0)>Oculto</option>
                    </select>
                </div>
            @endif

            <div class="mb-4">
                <label class="form-label small">Imagen del servicio (jpg, png o webp, máx 2 MB)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <a href="{{ $esBarbero ? route('hbarbero') : route('hadmin') }}" class="btn btn-outline-gold flex-fill">Cancelar</a>
                <button type="submit" class="btn btn-gold flex-fill">Guardar</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>