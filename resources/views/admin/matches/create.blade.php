<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear partido - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

@vite('resources/css/admin/create-match.css')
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
            Añade los partidos de las próximas jornadas.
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

                        <select name="competition_id" id="competition_id" class="form-select" required>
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

                        <select name="season_id" id="season_id" class="form-select" required>
                            <option value="">Selecciona temporada</option>

                            @foreach($seasons as $season)
                                <option
                                    value="{{ $season->id }}"
                                    data-competition="{{ $season->competition_id }}"
                                    @selected(old('season_id') == $season->id)
                                >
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

                        <select name="home_team_id" class="form-select team-select" required>
                            <option value="">Selecciona local</option>

                            @foreach($teams as $team)
                                <option
                                    value="{{ $team->id }}"
                                    data-competitions="{{ $team->seasons->pluck('competition_id')->unique()->implode(',') }}"
                                    @selected(old('home_team_id') == $team->id)
                                >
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

                        <select name="away_team_id" class="form-select team-select" required>
                            <option value="">Selecciona visitante</option>

                            @foreach($teams as $team)
                                <option
                                    value="{{ $team->id }}"
                                    data-competitions="{{ $team->seasons->pluck('competition_id')->unique()->implode(',') }}"
                                    @selected(old('away_team_id') == $team->id)
                                >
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

<script>
    const competitionSelect = document.getElementById('competition_id');
    const seasonSelect = document.getElementById('season_id');
    const teamSelects = document.querySelectorAll('.team-select');

    function filterSeasonsByCompetition() {
        const selectedCompetition = competitionSelect.value;
        const options = seasonSelect.querySelectorAll('option');

        options.forEach((option) => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = selectedCompetition
                ? option.dataset.competition !== selectedCompetition
                : false;
        });

        if (seasonSelect.selectedOptions[0]?.hidden) {
            seasonSelect.value = '';
        }
    }

    function filterTeamsByCompetition() {
        const selectedCompetition = competitionSelect.value;

        teamSelects.forEach((select) => {
            const options = select.querySelectorAll('option');

            options.forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const competitions = option.dataset.competitions?.split(',') ?? [];

                option.hidden = selectedCompetition
                    ? !competitions.includes(selectedCompetition)
                    : false;
            });

            if (select.selectedOptions[0]?.hidden) {
                select.value = '';
            }
        });
    }

    function filterFormByCompetition() {
        filterSeasonsByCompetition();
        filterTeamsByCompetition();
    }

    competitionSelect.addEventListener('change', filterFormByCompetition);

    filterFormByCompetition();
</script>
</body>
</html>