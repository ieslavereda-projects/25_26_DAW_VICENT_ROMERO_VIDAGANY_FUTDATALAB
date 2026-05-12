import { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import api from "../services/api";

export default function MatchDetail() {
    const { id } = useParams();
    const [match, setMatch] = useState(null);
    const [loading, setLoading] = useState(true);
    const [form, setForm] = useState(null);
    const [highlightedPlayers, setHighlightedPlayers] = useState(null);
    const [fantasy, setFantasy] = useState(null);
    const [teamStats, setTeamStats] = useState(null);

    useEffect(() => {
        api.get(`/matches/${id}`)
            .then((response) => setMatch(response.data))
            .catch((error) => console.error("Error cargando partido:", error))
            .finally(() => setLoading(false));

        api.get(`/matches/${id}/form`)
            .then((response) => setForm(response.data))
            .catch((error) => console.error("Error cargando forma reciente:", error));

        api.get(`/matches/${id}/highlighted-players`)
        .then((response) => setHighlightedPlayers(response.data))
        .catch((error) => console.error("Error cargando jugadores destacados:", error));    
        
        api.get(`/matches/${id}/fantasy`)
        .then((response) => setFantasy(response.data))
        .catch((error) => console.error("Error cargando recomendaciones:", error));

        api.get(`/matches/${id}/team-stats`)
        .then((response) => setTeamStats(response.data))
        .catch((error) => console.error("Error cargando estadísticas:", error));

    }, [id]);

    if (loading) return <p>Cargando partido...</p>;

    if (!match) {
        return <div className="alert alert-danger">No se ha encontrado el partido.</div>;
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
            <Link to="/" className="btn btn-outline-secondary btn-sm mb-4">
                ← Volver
            </Link>

            <div className="card shadow-sm mb-4">
                <div className="card-body">
                    <span className="badge bg-secondary mb-3">
                        {match.competition?.name}
                    </span>

                    <h1 className="fw-bold mb-3">
                        {match.home_team?.name} vs {match.away_team?.name}
                    </h1>

                    <p className="mb-1"><strong>Fecha:</strong> {fecha}</p>
                    <p className="mb-1"><strong>Temporada:</strong> {match.season?.name}</p>
                    <p className="mb-1"><strong>Estado:</strong> {match.status}</p>

                    {match.status === "finished" && (
                        <p className="mb-0">
                            <strong>Marcador:</strong> {match.home_score} - {match.away_score}
                        </p>
                    )}
                </div>
            </div>

            <ul className="nav nav-tabs mb-4">
                <li className="nav-item">
                    <button className="nav-link active" data-bs-toggle="tab" data-bs-target="#resumen">
                        Resumen
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#forma">
                        Forma reciente
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#jugadores">
                        Jugadores destacados
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#fantasy">
                        Recomendaciones fantasy
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#estadisticas">
                        Estadísticas
                    </button>
                </li>
            </ul>

            <div className="tab-content">
                <div className="tab-pane fade show active" id="resumen">
                    <h3>Resumen del partido</h3>
                    <p>Información general del encuentro y contexto de la previa.</p>
                </div>

                <div className="tab-pane fade" id="forma">
                <h3 className="mb-3">Forma reciente</h3>

                {!form && <p>Cargando...</p>}

                {form && (
                    <div className="row">
                        <div className="col-md-6">
                            <h5>{match.home_team?.name}</h5>
                            {form.home.map((m) => (
                                <Link to={`/matches/${m.id}`} key={m.id} className="text-decoration-none">
                                    <div className="card mb-2 hover-shadow">
                                        <div className="card-body py-2">
                                            <div>
                                                <strong>
                                                    {m.home_team?.name} {m.home_score} - {m.away_score} {m.away_team?.name}
                                                </strong>
                                            </div>
                                            <small className="text-muted">
                                                {new Date(m.kickoff_at).toLocaleDateString("es-ES")}
                                            </small>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>

                        <div className="col-md-6">
                            <h5>{match.away_team?.name}</h5>
                            {form.away.map((m) => (
                                <Link to={`/matches/${m.id}`} key={m.id} className="text-decoration-none">
                                <div className="card mb-2 hover-shadow" key={m.id}>
                                    <div className="card-body py-2">
                                        <div>
                                            <strong>
                                                {m.home_team?.name} {m.home_score} - {m.away_score} {m.away_team?.name}
                                            </strong>
                                        </div>
                                        <small className="text-muted">
                                            {new Date(m.kickoff_at).toLocaleDateString("es-ES")}
                                        </small>
                                    </div>
                                </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </div>

                <div className="tab-pane fade" id="jugadores">
                    <h3 className="mb-3">Jugadores destacados</h3>

                    {!highlightedPlayers && <p>Cargando jugadores destacados...</p>}

                    {highlightedPlayers && (
                        <div className="row">
                            <div className="col-md-6">
                                <h5>{match.home_team?.name}</h5>

                                {highlightedPlayers.home.map((stat, index) => (
                                    <div className="card mb-2" key={`home-${stat.player?.id ?? stat.player_id ?? index}`}>
                                        <div className="card-body py-2">
                                            <strong>
                                                #{index + 1} {stat.player?.name}
                                            </strong>
                                            <div className="text-muted small">
                                                {stat.goals ?? 0} goles · {stat.assists ?? 0} asistencias · {stat.minutes ?? 0} min
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>

                            <div className="col-md-6">
                                <h5>{match.away_team?.name}</h5>

                                {highlightedPlayers.away.map((stat, index) => (
                                    <div className="card mb-2" key={`away-${stat.player?.id ?? stat.player_id ?? index}`}>
                                        <div className="card-body py-2">
                                            <strong>
                                                #{index + 1} {stat.player?.name}
                                            </strong>
                                            <div className="text-muted small">
                                                {stat.goals ?? 0} goles · {stat.assists ?? 0} asistencias · {stat.minutes ?? 0} min
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>

            <div className="tab-pane fade" id="fantasy">
                <h3 className="mb-3">Recomendaciones fantasy</h3>

                {!fantasy && <p>Cargando recomendaciones...</p>}

                {fantasy && (
                    <div className="row g-3">
                        {[fantasy.home, fantasy.away].map((teamBlock) => (
                            <div className="col-md-6" key={teamBlock.team?.id}>
                                <h5>{teamBlock.team?.name}</h5>

                                <div className="card mb-2">
                                    <div className="card-body">
                                        <h6>Jugador en racha</h6>
                                        <strong>
                                            {teamBlock.recommendations.player_in_form.player?.name ?? "Sin datos"}
                                        </strong>
                                        <p className="mb-0 mt-2">
                                            {teamBlock.recommendations.player_in_form.reason}
                                        </p>
                                    </div>
                                </div>

                                <div className="card mb-2">
                                    <div className="card-body">
                                        <h6>Mejor asistente reciente</h6>
                                        <strong>
                                            {teamBlock.recommendations.top_assistant.player?.name ?? "Sin datos"}
                                        </strong>
                                        <p className="mb-0 mt-2">
                                            {teamBlock.recommendations.top_assistant.reason}
                                        </p>
                                    </div>
                                </div>

                                <div className="card mb-2">
                                    <div className="card-body">
                                        <h6>Jugador más regular</h6>
                                        <strong>
                                            {teamBlock.recommendations.regular_player.player?.name ?? "Sin datos"}
                                        </strong>
                                        <p className="mb-0 mt-2">
                                            {teamBlock.recommendations.regular_player.reason}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            <div className="tab-pane fade" id="estadisticas">
                <h3 className="mb-3">Estadísticas de equipos</h3>

                {!teamStats && <p>Cargando estadísticas...</p>}

                {teamStats && (
                    <div className="row g-4">
                        <div className="col-md-6">
                            <h5>{teamStats.home.team?.name}</h5>

                            <StatsCard title="Últimos 10 partidos" stats={teamStats.home.general} />
                            <StatsCard title="Como local" stats={teamStats.home.home_only} />
                        </div>

                        <div className="col-md-6">
                            <h5>{teamStats.away.team?.name}</h5>

                            <StatsCard title="Últimos 10 partidos" stats={teamStats.away.general} />
                            <StatsCard title="Como visitante" stats={teamStats.away.away_only} />
                        </div>
                    </div>
                )}
            </div>

            </div>
        </div>
    );
}

function StatsCard({ title, stats }) {
    if (!stats) {
        return (
            <div className="card mb-3">
                <div className="card-body">
                    <h6>{title}</h6>
                    <p className="mb-0 text-muted">No hay datos suficientes.</p>
                </div>
            </div>
        );
    }

    return (
        <div className="card mb-3">
            <div className="card-body">
                <h6>{title}</h6>
                <p><strong>Partidos analizados:</strong> {stats.matches}</p>
                <p><strong>BTTS:</strong> {stats.btts}%</p>
                <p><strong>Over 2.5:</strong> {stats.over25}%</p>
                <p><strong>Media goles a favor:</strong> {stats.avg_goals_for}</p>
                <p><strong>Media goles en contra:</strong> {stats.avg_goals_against}</p>
                <p><strong>Media remates:</strong> {stats.avg_shots}</p>
                <p><strong>Media remates a puerta:</strong> {stats.avg_shots_on_target}</p>
                <p><strong>Media corners:</strong> {stats.avg_corners}</p>
                <p className="mb-0"><strong>Posesión media:</strong> {stats.avg_possession}%</p>
            </div>
        </div>
    );
}