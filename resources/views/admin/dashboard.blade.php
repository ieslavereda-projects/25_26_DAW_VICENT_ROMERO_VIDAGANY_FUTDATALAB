<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

@vite('resources/css/admin/dashboard.css')
</head>

<body>

<nav class="navbar navbar-dark admin-navbar py-3">
    <div class="container">
        <a class="navbar-brand" href="/">
            FutDataLab Admin
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm admin-logout-btn">
                Cerrar sesión
            </button>
        </form>
    </div>
</nav>

<main class="container admin-shell py-4">
    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">
                Panel privado
            </span>

            <h1>
                Panel de administración
            </h1>

            <p>
                Gestiona los partidos futuros.
            </p>
        </div>

        <a href="{{ route('admin.matches.create') }}" class="btn admin-btn">
            Añadir partido futuro
        </a>
    </header>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Partidos programados</h2>
                <span>Listado de encuentros futuros.</span>
            </div>

            <span class="admin-pill">
                {{ $matches->count() }} partidos
            </span>
        </div>

        <div class="admin-table-wrapper">
            <table class="table admin-table align-middle">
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
                            <td>
                                <span class="admin-pill">
                                    {{ $match->competition?->name }}
                                </span>
                            </td>

                            <td>
                                <span class="text-muted fw-bold">
                                    J{{ $match->matchday }}
                                </span>
                            </td>

                            <td class="admin-match-name">
                                {{ $match->homeTeam?->name }}
                                <span class="text-muted">vs</span>
                                {{ $match->awayTeam?->name }}
                            </td>

                            <td class="admin-date">
                                {{ \Carbon\Carbon::parse($match->kickoff_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <span class="admin-pill admin-status-pill">
                                    {{ $match->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted fw-bold">
                                No hay partidos programados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>