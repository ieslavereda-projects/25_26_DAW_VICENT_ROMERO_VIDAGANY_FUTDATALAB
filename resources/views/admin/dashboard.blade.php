<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - FutDataLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">FutDataLab Admin</a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Cerrar sesión</button>
        </form>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Panel de administración</h1>
            <p class="text-muted mb-0">Gestión de partidos futuros.</p>
        </div>

        <a href="{{ route('admin.matches.create') }}" class="btn btn-dark">
            Añadir partido futuro
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-3">Partidos programados</h2>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Competición</th>
                            <th>Jornada</th>
                            <th>Partido</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($matches as $match)
                            <tr>
                                <td>{{ $match->competition?->name }}</td>
                                <td>{{ $match->matchday }}</td>
                                <td>
                                    {{ $match->homeTeam?->name }}
                                    vs
                                    {{ $match->awayTeam?->name }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($match->kickoff_at)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $match->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">
                                    No hay partidos programados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>