import { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import api from "../services/api";

export default function MatchSummary() {
    const { id } = useParams();

    const [match, setMatch] = useState(null);
    const [summary, setSummary] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        Promise.all([
            api.get(`/matches/${id}`),
            api.get(`/matches/${id}/summary`),
        ])
            .then(([matchResponse, summaryResponse]) => {
                setMatch(matchResponse.data);
                setSummary(summaryResponse.data);
            })
            .catch((error) => console.error("Error cargando resumen:", error))
            .finally(() => setLoading(false));
    }, [id]);

    if (loading) {
        return <div className="fdl-card p-4">Cargando resumen del partido...</div>;
    }

    if (!match) {
        return <div className="fdl-card p-4">No se ha encontrado el partido.</div>;
    }

    const fecha = new Date(match.kickoff_at).toLocaleString("es-ES", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });

    return (
        <div>
            <Link to="/matches/finished" className="btn btn-outline-secondary btn-sm mb-4">
                ← Volver a finalizados
            </Link>

            <div className="card shadow-sm mb-4">
                <div className="card-body">

                    <div className="text-center mb-3">
                        <span className="badge bg-secondary">
                            {match.competition?.name}
                        </span>
                    </div>

                    <div className="row align-items-center text-center">

                        <div className="col-4">
                            {match.home_team?.logo_url && (
                                <img
                                    src={match.home_team.logo_url}
                                    alt={match.home_team?.name}
                                    width="90"
                                    height="90"
                                    style={{ objectFit: "contain" }}
                                    className="mb-3"
                                />
                            )}

                            <h2 className="h5 fw-bold">
                                {match.home_team?.name}
                            </h2>
                        </div>

                        <div className="col-4">
                            <div className="display-5 fw-bold mb-2">
                                {match.home_score} - {match.away_score}
                            </div>

                            <p className="mb-1">
                                <strong>Fecha:</strong> {fecha}
                            </p>

                            <p className="mb-1">
                                <strong>Jornada:</strong> {match.matchday}
                            </p>

                            <p className="mb-0">
                                <strong>Temporada:</strong> {match.season?.name}
                            </p>
                        </div>

                        <div className="col-4">
                            {match.away_team?.logo_url && (
                                <img
                                    src={match.away_team.logo_url}
                                    alt={match.away_team?.name}
                                    width="90"
                                    height="90"
                                    style={{ objectFit: "contain" }}
                                    className="mb-3"
                                />
                            )}

                            <h2 className="h5 fw-bold">
                                {match.away_team?.name}
                            </h2>
                        </div>

                    </div>

                </div>
            </div>

            {loading && <p>Cargando estadísticas del partido...</p>}

        {!loading && summary && (
            <>
                <ul className="nav nav-tabs mb-4" role="tablist">
                    <li className="nav-item" role="presentation">
                        <button
                            className="nav-link active"
                            data-bs-toggle="tab"
                            data-bs-target="#teamStats"
                            type="button"
                            role="tab"
                        >
                            Estadísticas del partido
                        </button>
                    </li>

                    <li className="nav-item" role="presentation">
                        <button
                            className="nav-link"
                            data-bs-toggle="tab"
                            data-bs-target="#playerStats"
                            type="button"
                            role="tab"
                        >
                            Rendimiento de jugadores
                        </button>
                    </li>
                </ul>

                <div className="tab-content">
                    <div
                        className="tab-pane fade show active"
                        id="teamStats"
                        role="tabpanel"
                    >
                        <TeamStatsSection stats={summary.team_stats} />
                    </div>

                    <div
                        className="tab-pane fade"
                        id="playerStats"
                        role="tabpanel"
                    >
                        <PlayerStatsSection
                            players={summary.player_stats}
                            match={summary.match}
                        />
                    </div>
                </div>
            </>
        )}
        </div>
    );
}

function TeamStatsSection({ stats }) {
    if (!stats || stats.length < 2) {
        return (
            <div className="alert alert-warning">
                No hay estadísticas de equipo para este partido.
            </div>
        );
    }

    const home = stats[0];
    const away = stats[1];

    return (
        <div className="card shadow-sm mb-4">
            <div className="card-body">
                <h2 className="h5 fw-bold mb-3">Estadísticas del partido</h2>

                <table className="table align-middle">
                    <tbody>

                        <StatRow
                            label="Posesión"
                            home={`${home.raw_stats?.stats?.overview?.ball_possession?.all?.home ?? 0}%`}
                            away={`${away.raw_stats?.stats?.overview?.ball_possession?.all?.away ?? 0}%`}
                        />

                        <StatRow
                            label="xG"
                            home={home.raw_stats?.stats?.overview?.expected_goals?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.expected_goals?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Remates"
                            home={home.raw_stats?.stats?.overview?.total_shots?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.total_shots?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Grandes ocasiones"
                            home={home.raw_stats?.stats?.overview?.big_chances?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.big_chances?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Remates dentro área"
                            home={home.raw_stats?.stats?.shots?.shots_inside_box?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.shots?.shots_inside_box?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Corners"
                            home={home.raw_stats?.stats?.overview?.corner_kicks?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.corner_kicks?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Paradas portero"
                            home={home.raw_stats?.stats?.overview?.goalkeeper_saves?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.goalkeeper_saves?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Faltas"
                            home={home.raw_stats?.stats?.overview?.fouls?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.fouls?.all?.away ?? 0}
                        />

                        <StatRow
                            label="Amarillas"
                            home={home.raw_stats?.stats?.overview?.yellow_cards?.all?.home ?? 0}
                            away={away.raw_stats?.stats?.overview?.yellow_cards?.all?.away ?? 0}
                        />

                    </tbody>
                </table>
            </div>
        </div>
    );
}

function StatRow({ label, home, away }) {
    return (
        <tr>
            <td className="fw-bold text-start">{home ?? "-"}</td>
            <td className="text-center text-muted">{label}</td>
            <td className="fw-bold text-end">{away ?? "-"}</td>
        </tr>
    );
}

function PlayerStatsSection({ players, match }) {
    const playedPlayers = players.filter((stat) => Number(stat.minutes) > 0);

    const homePlayers = playedPlayers.filter(
        (stat) => stat.team_id === match.home_team_id
    );

    const awayPlayers = playedPlayers.filter(
        (stat) => stat.team_id === match.away_team_id
    );

    return (
        <div className="card shadow-sm">
            <div className="card-body">
                <h2 className="h5 fw-bold mb-4">Rendimiento de jugadores</h2>

                <div className="row g-4">
                    <div className="col-md-6">
                        <PlayerTable
                            title={match.home_team?.name}
                            players={homePlayers}
                        />
                    </div>

                    <div className="col-md-6">
                        <PlayerTable
                            title={match.away_team?.name}
                            players={awayPlayers}
                        />
                    </div>
                </div>
            </div>
        </div>
    );
}
function PlayerTable({ title, players }) {
    return (
        <div>
            <h3 className="h6 fw-bold mb-3">{title}</h3>

            <div className="table-responsive">
                <table className="table table-sm table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Jugador</th>
                            <th>Min</th>
                            <th>G</th>
                            <th>A</th>
                            <th>Remates</th>
                            <th>Rating</th>
                        </tr>
                    </thead>

                    <tbody>
                        {players.map((stat) => (
                            <tr key={stat.id}>
                                <td className="fw-semibold">
                                    {stat.player?.name}
                                </td>
                                <td>{stat.minutes ?? 0}</td>
                                <td>{stat.goals ?? 0}</td>
                                <td>{stat.assists ?? 0}</td>
                                <td>{stat.shots ?? 0}</td>
                                <td>
                                    <strong>
                                        {stat.rating ? Number(stat.rating).toFixed(2) : "-"}
                                    </strong>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}