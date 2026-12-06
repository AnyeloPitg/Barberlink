<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios y barberos | BARBERLINK</title>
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
                    <i class="bi bi-people me-2"></i>Usuarios y barberos
                </h1>
                <small class="text-secondary">Gestiona las cuentas y perfiles del sistema.</small>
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

        {{-- ========== Clientes y administradores ========== --}}
        <div class="card-barber p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-gold text-uppercase mb-0" style="letter-spacing:2px;">
                    <i class="bi bi-person-badge me-2"></i>Clientes y administradores
                </h5>
                <span class="badge text-bg-warning text-dark">{{ $usuarios->total() }} registros</span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th style="width:50px;">#</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $u)
                            <tr>
                                <td class="text-secondary">{{ $u->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                              style="width:34px; height:34px; background:rgba(212,175,55,.15); color:var(--bb-gold); font-size:.8rem;">
                                            {{ Str::upper(Str::substr($u->nombre, 0, 1)) }}{{ Str::upper(Str::substr($u->apellido, 0, 1)) }}
                                        </span>
                                        <span class="fw-semibold">{{ $u->nombre }} {{ $u->apellido }}</span>
                                    </div>
                                </td>
                                <td class="small text-secondary">{{ $u->email }}</td>
                                                         <td>
    <span class="badge bg-warning border-secondary  text-capitalize text-dark">
        {{ $u->rol }}
    </span>
</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.usuario.editar', $u->getKey()) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    <i class="bi bi-inbox me-1"></i>Sin usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary">
                    Mostrando {{ $usuarios->firstItem() ?? 0 }}–{{ $usuarios->lastItem() ?? 0 }} de {{ $usuarios->total() }}
                </small>
                {{ $usuarios->links('pagination.barber') }}
            </div>
        </div>

        {{-- ========== Barberos ========== --}}
        <div class="card-barber p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-gold text-uppercase mb-0" style="letter-spacing:2px;">
                    <i class="bi bi-scissors me-2"></i>Barberos
                </h5>
                <span class="badge text-bg-warning text-dark">{{ $barberos->total() }} registros</span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th style="width:50px;">#</th>
                            <th>Barbero</th>
                            <th>Teléfono</th>
                            <th>Perfil</th>
                            <th>Estado</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barberos as $b)
                            <tr>
                                <td class="text-secondary">{{ $b->idbarbero }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                              style="width:34px; height:34px; background:rgba(212,175,55,.15); color:var(--bb-gold); font-size:.8rem;">
                                            {{ Str::upper(Str::substr($b->nombre, 0, 1)) }}{{ Str::upper(Str::substr($b->apellido, 0, 1)) }}
                                        </span>
                                        <span class="fw-semibold">{{ $b->nombre }} {{ $b->apellido }}</span>
                                    </div>
                                </td>
                                <td class="small text-secondary">{{ $b->telefono }}</td>
                                <td class="small">{{ $b->perfil }}</td>
                                <td>
                                    @if ($b->activo)
                                        <span class="badge" style="background:rgba(40,167,69,.15); color:#75d99a;">Visible</span>
                                    @else
                                        <span class="badge text-bg-secondary">Oculto</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.barbero.editar', $b->getKey()) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    <i class="bi bi-inbox me-1"></i>Sin barberos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary">
                    Mostrando {{ $barberos->firstItem() ?? 0 }}–{{ $barberos->lastItem() ?? 0 }} de {{ $barberos->total() }}
                </small>
                {{ $barberos->links('pagination.barber') }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>