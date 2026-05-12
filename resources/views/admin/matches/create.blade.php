<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear partido - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --fd-dark: #101820;
            --fd-primary: #16a34a;
            --fd-muted: #64748b;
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
            max-width: 980px;
        }

        .fdl-back-link {
            display: inline-flex;
            margin-bottom: 1.25rem;
            padding: 0.5rem 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            color: #334155;
            font-size: 0.86rem;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .fdl-back-link:hover {
            background: #0f172a;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .admin-page-header {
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
            font-size: clamp(2rem, 4vw, 2.6rem);
            font-weight: 950;
            letter-spacing: -0.05em;
        }

        .admin-page-header p {
            margin: 0.45rem 0 0;
            color: var(--fd-muted);
            font-weight: 500;
        }

        .admin-form-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 28px;
            background:
                radial-gradient(circle at top right, rgba(22, 163, 74, 0.08), transparent 34%),
                rgba(255,255,255,0.96);
            box-shadow: 0 20px 42px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .admin-form-body {
            padding: 1.8rem;
        }

        .form-label {
            color: #0f172a;
            font-size: 0.9rem;
            font-weight: 850;
        }

        .form-control,
        .form-select {
            height: 52px;
            border: 1px solid #dbe3ea;
            border-radius: 16px;
            padding-left: 1rem;
            font-weight: 600;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--fd-primary);
        }

        .admin-submit-btn {
            min-width: 220px;
            height: 52px;
            border: 0;
            border-radius: 999px;
            background: var(--fd-dark);
            color: #ffffff;
            font-weight: 850;
            transition: all 0.2s ease;
        }

        .admin-submit-btn:hover {
            background: var(--fd-primary);
            transform: translateY(-1px);
        }

        .alert {
            border: 0;
            border-radius: 18px;
            font-weight: 700;
        }

        .text-danger.small {
            margin-top: 0.35rem;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .admin-form-body {
                padding: 1.25rem;
            }

            .admin-submit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark admin-navbar py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            FutDataLab Admin
        </a>
    </div>
</nav>

<main class="container admin-shell py-4">

    <a href="{{ route('admin.dashboard') }}" class="fdl-back-link">
        ← Volver al panel
    </a>

    <header class="admin-page-header">
        <span class="admin-eyebrow">
            Gestión manual
        </span>

        <h1>
            Añadir partido futuro
        </h1>

        <p>
            Crea manualmente un nuevo encuentro para mostrarlo en la sección de próximos partidos.
        </p>
    </header>

    <section class="admin-form-card">
        <div class="admin-form-body">

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    Revisa los campos del formulario.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.matches.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Competición
                        </label>

                        <select name="competition_id" class="form-select" required>
                            <option value="">Selecciona competición</option>

                            @foreach($competitions as $competition)
                                <option value="{{ $competition->id }}" @selected(old('competition_id') == $competition->id)>
                                    {{ $competition->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('competition_id')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Temporada
                        </label>

                        <select name="season_id" class="form-select" required>
                            <option value="">Selecciona temporada</option>

                            @foreach($seasons as $season)
                                <option value="{{ $season->id }}" @selected(old('season_id') == $season->id)>
                                    {{ $season->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('season_id')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Jornada
                    </label>

                    <input
                        type="number"
                        name="matchday"
                        class="form-control"
                        min="1"
                        max="38"
                        value="{{ old('matchday') }}"
                        required
                    >

                    @error('matchday')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Equipo local
                        </label>

                        <select name="home_team_id" class="form-select" required>
                            <option value="">Selecciona local</option>

                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" @selected(old('home_team_id') == $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('home_team_id')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Equipo visitante
                        </label>

                        <select name="away_team_id" class="form-select" required>
                            <option value="">Selecciona visitante</option>

                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" @selected(old('away_team_id') == $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('away_team_id')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Fecha y hora
                    </label>

                    <input
                        type="datetime-local"
                        name="kickoff_at"
                        class="form-control"
                        value="{{ old('kickoff_at') }}"
                        required
                    >

                    @error('kickoff_at')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button class="btn admin-submit-btn">
                    Guardar partido
                </button>

            </form>
        </div>
    </section>
</main>

</body>
</html>