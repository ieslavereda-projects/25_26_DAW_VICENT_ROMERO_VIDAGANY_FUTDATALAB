import { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import api from "../services/api";

export default function MatchSummary() {
    const { id } = useParams();

    const [match, setMatch] = useState(null);
    const [summary, setSummary] = useState(null);
    const [loading, setLoading] = useState(true);
    const [activeTab, setActiveTab] = useState("teamStats");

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
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });

    return (
        <div className="fdl-page match-summary-page">
            <Link to="/matches/finished" className="fdl-back-link">
                ← Volver a finalizados
            </Link>

            <section className="match-hero match-summary-hero">
                <div className="match-hero-top">
                    <span className="league-pill">{match.competition?.name}</span>
                    <span className="matchday-pill">J{match.matchday ?? "-"}</span>
                </div>

                <div className="match-hero-main">
                    <HeroTeam team={match.home_team} />

                    <div className="match-score-center">
                        <span className="match-status-pill summary-status">Finalizado</span>
                        <strong>
                            {match.home_score} - {match.away_score}
                        </strong>
                        <span>{fecha}</span>
                    </div>

                    <HeroTeam team={match.away_team} />
                </div>

                <div className="match-hero-meta">
                    <span>Temporada: {match.season?.name ?? "-"}</span>
   
                </div>
            </section>

            {!summary && (
                <div className="fdl-card p-4">
                    No hay resumen estadístico disponible para este partido.
                </div>
            )}

            {summary && (
                <>
                    <div className="fdl-tabs">
                        <button
                            type="button"
                            className={activeTab === "teamStats" ? "active" : ""}
                            onClick={() => setActiveTab("teamStats")}
                        >
                            Estadísticas del partido
                        </button>

                        <button
                            type="button"
                            className={activeTab === "playerStats" ? "active" : ""}
                            onClick={() => setActiveTab("playerStats")}
                        >
                            Rendimiento de jugadores
                        </button>
                    </div>

                    {activeTab === "teamStats" && (
                        <TeamStatsSection stats={summary.team_stats} />
                    )}

                    {activeTab === "playerStats" && (
                        <PlayerStatsSection
                            players={summary.player_stats ?? []}
                            match={summary.match ?? match}
                        />
                    )}
                </>
            )}
        </div>
    );
}

function HeroTeam({ team }) {
    return (
        <div className="match-hero-team">
            <div className="match-hero-logo">
                {team?.logo_url && <img src={team.logo_url} alt={team.name} />}
            </div>
            <h1>{team?.name}</h1>
        </div>
    );
}

function TeamStatsSection({ stats }) {
    if (!stats || stats.length < 2) {
        return (
            <div className="fdl-card p-4">
                No hay estadísticas de equipo para este partido.
            </div>
        );
    }

    const home = stats[0];
    const away = stats[1];

    const rows = [
        {
            label: "Posesión",
            home: home.raw_stats?.stats?.overview?.ball_possession?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.ball_possession?.all?.away ?? 0,
            suffix: "%",
            type: "percent",
        },
        {
            label: "xG",
            home: home.raw_stats?.stats?.overview?.expected_goals?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.expected_goals?.all?.away ?? 0,
        },
        {
            label: "Remates",
            home: home.raw_stats?.stats?.overview?.total_shots?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.total_shots?.all?.away ?? 0,
        },
        {
            label: "Grandes ocasiones",
            home: home.raw_stats?.stats?.overview?.big_chances?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.big_chances?.all?.away ?? 0,
        },
        {
            label: "Remates dentro área",
            home: home.raw_stats?.stats?.shots?.shots_inside_box?.all?.home ?? 0,
            away: away.raw_stats?.stats?.shots?.shots_inside_box?.all?.away ?? 0,
        },
        {
            label: "Corners",
            home: home.raw_stats?.stats?.overview?.corner_kicks?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.corner_kicks?.all?.away ?? 0,
        },
        {
            label: "Paradas portero",
            home: home.raw_stats?.stats?.overview?.goalkeeper_saves?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.goalkeeper_saves?.all?.away ?? 0,
        },
        {
            label: "Faltas",
            home: home.raw_stats?.stats?.overview?.fouls?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.fouls?.all?.away ?? 0,
        },
        {
            label: "Amarillas",
            home: home.raw_stats?.stats?.overview?.yellow_cards?.all?.home ?? 0,
            away: away.raw_stats?.stats?.overview?.yellow_cards?.all?.away ?? 0,
        },
    ];

    return (
        <section className="fdl-card summary-section">
            <div className="section-title">
                <span className="fdl-eyebrow">Post partido</span>
                <h2>Estadísticas del partido</h2>
                <p>Comparativa principal entre ambos equipos.</p>
            </div>

            <div className="match-stats-list">
                {rows.map((row) => (
                    <StatCompareRow
                        key={row.label}
                        label={row.label}
                        home={row.home}
                        away={row.away}
                        suffix={row.suffix}
                        type={row.type}
                    />
                ))}
            </div>
        </section>
    );
}

function StatCompareRow({ label, home, away, suffix = "", type = "number" }) {
    const homeNumber = Number(home) || 0;
    const awayNumber = Number(away) || 0;

    let homePercent = 50;
    let awayPercent = 50;

    if (type === "percent") {
        homePercent = homeNumber;
        awayPercent = awayNumber;
    } else {
        const total = homeNumber + awayNumber;
        homePercent = total > 0 ? (homeNumber / total) * 100 : 50;
        awayPercent = total > 0 ? (awayNumber / total) * 100 : 50;
    }

    return (
        <div className="stat-compare-row">
            <div className="stat-compare-values">
                <strong>{home}{suffix}</strong>
                <span>{label}</span>
                <strong>{away}{suffix}</strong>
            </div>

            <div className="stat-compare-bars">
                <div className="stat-bar stat-bar-home">
                    <span style={{ width: `${homePercent}%` }}></span>
                </div>

                <div className="stat-bar stat-bar-away">
                    <span style={{ width: `${awayPercent}%` }}></span>
                </div>
            </div>
        </div>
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
        <section className="summary-section">
            <div className="section-title">
                <span className="fdl-eyebrow">Jugadores</span>
                <h2>Rendimiento de jugadores</h2>
                <p>Minutos, goles, asistencias, remates y valoración individual.</p>
            </div>

            <div className="row g-4">
                <div className="col-lg-6">
                    <PlayerTable
                        title={match.home_team?.name}
                        players={homePlayers}
                    />
                </div>

                <div className="col-lg-6">
                    <PlayerTable
                        title={match.away_team?.name}
                        players={awayPlayers}
                    />
                </div>
            </div>
        </section>
    );
}

function PlayerTable({ title, players }) {
    return (
        <div className="fdl-card player-table-card">
            <h3>{title}</h3>

            {players.length === 0 && (
                <p className="mb-0 text-muted">No hay datos de jugadores disponibles.</p>
            )}

            {players.length > 0 && (
                <div className="player-stats-list">
                    {players.map((stat) => (
                        <div className="player-stat-row" key={stat.id}>
                            <div className="player-stat-name">
                                <strong>{stat.player?.name}</strong>
                                <span>{stat.minutes ?? 0} min</span>
                            </div>

                            <div className="player-stat-metrics">
                                <Metric label="G" value={stat.goals ?? 0} />
                                <Metric label="A" value={stat.assists ?? 0} />
                                <Metric label="REM" value={stat.shots ?? 0} />
                                <Metric
                                    label="RAT"
                                    value={stat.rating ? Number(stat.rating).toFixed(2) : "-"}
                                    highlight
                                />
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}

function Metric({ label, value, highlight = false }) {
    return (
        <div className={`player-metric ${highlight ? "player-metric-highlight" : ""}`}>
            <strong>{value}</strong>
            <span>{label}</span>
        </div>
    );
}