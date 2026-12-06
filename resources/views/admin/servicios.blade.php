<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios | BARBERLINK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.barber-style')
</head>
<body class="barber-theme">

    <div class="container py-4 py-md-5">

        {{-- Encabezado --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-uppercase mb-1" style="letter-spacing:2px; color:var(--bb-gold);">
                    <i class="bi bi-scissors me-2"></i>Catálogo de servicios
                </h1>
                <small class="text-secondary">Precios, duración, fotos y visibilidad.</small>
            </div>
            <a href="{{ route('hadmin') }}" class="btn btn-outline-gold btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Volver al panel
            </a>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small">
                <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
            </div>
        @endif

        <div class="card-barber p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-gold text-uppercase mb-0" style="letter-spacing:2px;">
                    <i class="bi bi-grid me-2"></i>Servicios publicados
                </h5>
                <span class="badge text-bg-warning text-dark">{{ $servicios->total() }} registros</span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th style="width:60px;">Foto</th>
                            <th>Servicio</th>
                            <th>Precio</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($servicios as $s)
                            <tr>
                                <td>
                                    @if ($s->imagen)
                                        <img src="{{ asset($s->imagen) }}" class="rounded"
                                             style="width:44px; height:44px; object-fit:cover; border:1px solid rgba(212,175,55,.35);">
                                    @else
                                        <span class="rounded d-inline-flex align-items-center justify-content-center"
                                              style="width:44px; height:44px; background:rgba(212,175,55,.1); color:var(--bb-gold);">
                                            <i class="bi bi-image"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold d-block">{{ $s->nombre }}</span>
                                    <small class="text-secondary">{{ Str::limit($s->descripcion, 45) }}</small>
                                </td>
                                <td class="text-gold fw-bold">${{ number_format($s->precio, 0, ',', '.') }}</td>
                                <td class="small text-secondary"><i class="bi bi-clock me-1"></i>{{ $s->duracion }} min</td>
                                <td>
                                    @if ($s->activo)
                                        <span class="badge" style="background:rgba(40,167,69,.15); color:#75d99a;">Visible</span>
                                    @else
                                        <span class="badge text-bg-secondary">Oculto</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.servicio.editar', $s->getKey()) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    <i class="bi bi-inbox me-1"></i>Sin servicios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary">
                    Mostrando {{ $servicios->firstItem() ?? 0 }}–{{ $servicios->lastItem() ?? 0 }} de {{ $servicios->total() }}
                </small>
                {{ $servicios->links('pagination.barber') }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>