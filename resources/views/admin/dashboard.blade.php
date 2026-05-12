<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --fd-dark: #101820;
            --fd-primary: #16a34a;
            --fd-muted: #64748b;
            --fd-border: #e5e7eb;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(22, 163, 74, 0.08), transparent 28%),
                linear-gradient(180deg, #f5f8fa 0%, #eef3f2 100%);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .admin-navbar {
            background: var(--fd-dark);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
        }

        .navbar-brand {
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .navbar-brand::after {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-left: 6px;
            border-radius: 999px;
            background: var(--fd-primary);
        }

        .admin-shell {
            max-width: 1180px;
        }

        .admin-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .admin-eyebrow {
            display: inline-flex;
            margin-bottom: 0.35rem;
            color: var(--fd-primary);
            font-size: 0.75rem;
            font-weight: 900;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-page-header h1 {
            margin: 0;
            color: #0f172a;
            font-size: clamp(2rem, 4vw, 2.7rem);
            font-weight: 950;
            letter-spacing: -0.05em;
        }

        .admin-page-header p {
            margin: 0.45rem 0 0;
            color: var(--fd-muted);
            font-weight: 500;
        }

        .admin-btn {
            border: 0;
            border-radius: 999px;
            background: var(--fd-dark);
            color: #ffffff;
            font-weight: 800;
            padding: 0.65rem 1rem;
            transition: all 0.2s ease;
        }

        .admin-btn:hover {
            background: var(--fd-primary);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .admin-logout-btn {
            border-radius: 999px;
            font-weight: 700;
        }

        .admin-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.07);
            overflow: hidden;
        }

        .admin-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid #edf2f7;
        }

        .admin-card-header h2 {
            margin: 0;
            color: #0f172a;
            font-size: 1.15rem;
            font-weight: 950;
            letter-spacing: -0.03em;
        }

        .admin-card-header span {
            color: var(--fd-muted);
            font-size: 0.9rem;
            font-weight: 700;
        }

        .admin-table-wrapper {
            padding: 1rem;
            overflow-x: auto;
        }

        .admin-table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0 0.45rem;
        }

        .admin-table thead th {
            padding: 0.8rem 1rem;
            border: 0;
            background: transparent;
            color: var(--fd-muted);
            font-size: 0.75rem;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .admin-table tbody tr {
            background: #ffffff;
            box-shadow: 0 1px 0 rgba(226, 232, 240, 0.9);
        }

        .admin-table tbody td {
            padding: 0.9rem 1rem;
            border-top: 1px solid #edf2f7;
            border-bottom: 1px solid #edf2f7;
            background: #ffffff;
            vertical-align: middle;
        }

        .admin-table tbody td:first-child {
            border-left: 1px solid #edf2f7;
            border-radius: 16px 0 0 16px;
        }

        .admin-table tbody td:last-child {
            border-right: 1px solid #edf2f7;
            border-radius: 0 16px 16px 0;
        }

        .admin-pill {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 0.45rem 0.7rem;
            border-radius: 999px;
            background: #f1f5f9;
            color: #0f172a;
            font-size: 0.75rem;
            font-weight: 900;
        }

        .admin-status-pill {
            background: #dcfce7;
            color: #166534;
        }

        .admin-match-name {
            color: #0f172a;
            font-weight: 850;
        }

        .admin-date {
            color: #334155;
            font-weight: 800;
            white-space: nowrap;
        }

        .alert {
            border: 0;
            border-radius: 18px;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .admin-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-btn {
                width: 100%;
                text-align: center;
            }

            .admin-card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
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
                Gestiona los partidos futuros que aparecerán en FutDataLab.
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
                <span>Listado de encuentros creados manualmente desde el panel.</span>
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