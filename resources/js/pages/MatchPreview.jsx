import { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import api from "../services/api";

export default function MatchPreview() {
    const { id } = useParams();

    const [activeTab, setActiveTab] = useState("resumen");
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

    if (loading) {
        return <div className="fdl-card p-4">Cargando previa del partido...</div>;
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
        <div className="fdl-page match-preview-page">
            <Link to="/matches/upcoming" className="fdl-back-link">
                ← Volver a próximos
            </Link>

            <section className="match-hero">
                <div className="match-hero-top">
                    <span className="league-pill">{match.competition?.name}</span>
                    <span className="matchday-pill">J{match.matchday ?? "-"}</span>
                </div>

                <div className="match-hero-main">
                    <HeroTeam team={match.home_team} />

                    <div className="match-hero-center">
                        <span className="match-status-pill">Próximo</span>
                        <strong>VS</strong>
                        <span>{fecha}</span>
                    </div>

                    <HeroTeam team={match.away_team} />
                </div>

                <div className="match-hero-meta">
                    <span>Temporada: {match.season?.name ?? "-"}</span>
                    <span>Estado: {match.status}</span>
                </div>
            </section>

            <div className="fdl-tabs">
                {[
                    ["resumen", "Resumen"],
                    ["forma", "Forma reciente"],
                    ["jugadores", "Jugadores destacados"],
                    ["fantasy", "Recomendaciones fantasy"],
                    ["estadisticas", "Estadísticas"],
                ].map(([key, label]) => (
                    <button
                        key={key}
                        type="button"
                        className={activeTab === key ? "active" : ""}
                        onClick={() => setActiveTab(key)}
                    >
                        {label}
                    </button>
                ))}
            </div>

            {activeTab === "resumen" && (
                <section className="fdl-card preview-section">
                    <span className="fdl-eyebrow">Previa</span>
                    <h2>Resumen del partido</h2>
                    <p>
                        Encuentro entre <strong>{match.home_team?.name}</strong> y{" "}
                        <strong>{match.away_team?.name}</strong>. Desde esta vista puedes revisar forma reciente,
                        jugadores destacados, recomendaciones fantasy y estadísticas comparativas antes del partido.
                    </p>
                </section>
            )}

            {activeTab === "forma" && (
                <section className="preview-section">
                    <SectionTitle title="Forma reciente" subtitle="Últimos partidos disputados por cada equipo." />

                    {!form && <div className="fdl-card p-4">Cargando forma reciente...</div>}

                    {form && (
                        <div className="row g-4">
                            <RecentFormColumn team={match.home_team} matches={form.home} />
                            <RecentFormColumn team={match.away_team} matches={form.away} />
                        </div>
                    )}
                </section>
            )}

            {activeTab === "jugadores" && (
                <section className="preview-section">
                    <SectionTitle title="Jugadores destacados" subtitle="Jugadores con mejor rendimiento reciente." />

                    {!highlightedPlayers && <div className="fdl-card p-4">Cargando jugadores destacados...</div>}

                    {highlightedPlayers && (
                        <div className="row g-4">
                            <PlayersColumn team={match.home_team} players={highlightedPlayers.home} side="home" />
                            <PlayersColumn team={match.away_team} players={highlightedPlayers.away} side="away" />
                        </div>
                    )}
                </section>
            )}

            {activeTab === "fantasy" && (
                <section className="preview-section">
                    <SectionTitle title="Recomendaciones fantasy" subtitle="Opciones destacadas según datos recientes." />

                    {!fantasy && <div className="fdl-card p-4">Cargando recomendaciones...</div>}

                    {fantasy && (
                        <div className="row g-4">
                            {[fantasy.home, fantasy.away].map((teamBlock, index) => (
                                <FantasyColumn key={teamBlock.team?.id ?? index} teamBlock={teamBlock} />
                            ))}
                        </div>
                    )}
                </section>
            )}

            {activeTab === "estadisticas" && (
                <section className="preview-section">
                    <SectionTitle title="Estadísticas de equipos" subtitle="Comparativa de rendimiento reciente." />

                    {!teamStats && <div className="fdl-card p-4">Cargando estadísticas...</div>}

                    {teamStats && (
                        <div className="row g-4">
                            <div className="col-lg-6">
                                <StatsCard title={teamStats.home.team?.name} subtitle="Últimos 10 partidos" stats={teamStats.home.general} />
                                <StatsCard title={teamStats.home.team?.name} subtitle="Como local" stats={teamStats.home.home_only} />
                            </div>

                            <div className="col-lg-6">
                                <StatsCard title={teamStats.away.team?.name} subtitle="Últimos 10 partidos" stats={teamStats.away.general} />
                                <StatsCard title={teamStats.away.team?.name} subtitle="Como visitante" stats={teamStats.away.away_only} />
                            </div>
                        </div>
                    )}
                </section>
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

function SectionTitle({ title, subtitle }) {
    return (
        <div className="section-title">
            <span className="fdl-eyebrow">Análisis</span>
            <h2>{title}</h2>
            <p>{subtitle}</p>
        </div>
    );
}

function RecentFormColumn({ team, matches }) {
    return (
        <div className="col-lg-6">
            <div className="fdl-card preview-list-card">
                <h3>{team?.name}</h3>

                {matches.map((m) => (
                    <Link to={`/matches/finished/${m.id}`} key={m.id} className="recent-match-row">
                        <strong>
                            {m.home_team?.name} {m.home_score} - {m.away_score} {m.away_team?.name}
                        </strong>
                        <span>{new Date(m.kickoff_at).toLocaleDateString("es-ES")}</span>
                    </Link>
                ))}
            </div>
        </div>
    );
}

function PlayersColumn({ team, players, side }) {
    return (
        <div className="col-lg-6">
            <div className="fdl-card preview-list-card">
                <h3>{team?.name}</h3>

                {players.map((stat, index) => (
                    <div className="player-preview-row" key={`${side}-${stat.player?.id ?? stat.player_id ?? index}`}>
                        <span className="ranking-position">{index + 1}</span>

                        <div>
                            <strong>{stat.player?.name ?? "Sin datos"}</strong>
                            <small>
                                {stat.goals ?? 0} goles · {stat.assists ?? 0} asistencias · {stat.minutes ?? 0} min
                            </small>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

function FantasyColumn({ teamBlock }) {
    const recommendations = teamBlock.recommendations ?? {};

    return (
        <div className="col-lg-6">
            <div className="fdl-card fantasy-card">
                <h3>{teamBlock.team?.name}</h3>

                <FantasyItem
                    label="Jugador en racha"
                    item={recommendations.player_in_form}
                />

                <FantasyItem
                    label="Mejor asistente reciente"
                    item={recommendations.top_assistant}
                />

                <FantasyItem
                    label="Jugador más regular"
                    item={recommendations.regular_player}
                />
            </div>
        </div>
    );
}

function FantasyItem({ label, item }) {
    return (
        <div className="fantasy-item">
            <span>{label}</span>
            <strong>{item?.player?.name ?? "Sin datos"}</strong>
            <p>{item?.reason ?? "No hay información suficiente."}</p>
        </div>
    );
}

function StatsCard({ title, subtitle, stats }) {
    if (!stats) {
        return (
            <div className="fdl-card stats-preview-card">
                <h3>{title}</h3>
                <p className="mb-0 text-muted">No hay datos suficientes.</p>
            </div>
        );
    }

    return (
        <div className="fdl-card stats-preview-card">
            <div className="stats-preview-header">
                <div>
                    <h3>{title}</h3>
                    <span>{subtitle}</span>
                </div>
                <strong>{stats.matches} partidos</strong>
            </div>

            <div className="stats-grid">
                <Stat label="BTTS" value={`${stats.btts}%`} />
                <Stat label="Over 2.5" value={`${stats.over25}%`} />
                <Stat label="Goles favor" value={stats.avg_goals_for} />
                <Stat label="Goles contra" value={stats.avg_goals_against} />
                <Stat label="Remates" value={stats.avg_shots} />
                <Stat label="A puerta" value={stats.avg_shots_on_target} />
                <Stat label="Corners" value={stats.avg_corners} />
                <Stat label="Posesión" value={`${stats.avg_possession}%`} />
            </div>
        </div>
    );
}

function Stat({ label, value }) {
    return (
        <div className="stat-mini">
            <strong>{value ?? "-"}</strong>
            <span>{label}</span>
        </div>
    );
}