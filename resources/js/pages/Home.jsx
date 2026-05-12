import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api from "../services/api";
import MatchCard from "../components/MatchCard";

export default function Home() {
    const [matches, setMatches] = useState([]);
    const [standings, setStandings] = useState(null);
    const [scorers, setScorers] = useState(null);
    const [assists, setAssists] = useState(null);

    useEffect(() => {
        api.get("/matches/upcoming")
            .then((res) => setMatches(res.data.slice(0, 6)))
            .catch((err) => console.error("Error cargando próximos:", err));

        api.get("/standings")
            .then((res) => setStandings(res.data))
            .catch((err) => console.error("Error cargando clasificación:", err));

        api.get("/top-scorers")
            .then((res) => setScorers(res.data))
            .catch((err) => console.error("Error cargando goleadores:", err));

        api.get("/top-assists")
            .then((res) => setAssists(res.data))
            .catch((err) => console.error("Error cargando asistentes:", err));
    }, []);

    return (
        <div className="fdl-page home-page">
            <section className="home-hero">
                <span className="fdl-eyebrow">FutDataLab</span>

                <h1>Análisis futbolístico y estadísticas fantasy</h1>

                <p>
                    Consulta previas, forma reciente, resultados, clasificación y jugadores destacados
                    de LaLiga y Premier League.
                </p>

                <div className="home-hero-actions">
                    <Link to="/matches/upcoming" className="home-primary-btn">
                        Ver partidos
                    </Link>

                    <Link to="/standings" className="home-secondary-btn">
                        Ver clasificación
                    </Link>
                </div>
            </section>

            <section className="home-kpis">
                <Kpi value="2" label="Competiciones" />
                <Kpi value="5" label="Temporadas" />
                <Kpi value="Fantasy" label="Recomendaciones" />
                <Kpi value="Stats" label="Análisis avanzado" />
            </section>

            <section className="home-section">
                <div className="home-section-header">
                    <div>
                        <span className="fdl-eyebrow">Agenda</span>
                        <h2>Próximos partidos</h2>
                    </div>

                    <Link to="/matches/upcoming" className="home-small-link">
                        Ver todos
                    </Link>
                </div>

                <div className="row g-4">
                    {matches.map((match) => (
                        <MatchCard key={match.id} match={match} />
                    ))}
                </div>
            </section>

            <section className="home-section">
                <div className="home-section-header">
                    <div>
                        <span className="fdl-eyebrow">Clasificación</span>
                        <h2>Tabla actual</h2>
                    </div>

                    <Link to="/standings" className="home-small-link">
                        Ver completa
                    </Link>
                </div>

                <div className="row g-4">
                    <div className="col-lg-6">
                        <MiniStanding title="LaLiga" teams={standings?.laliga ?? []} />
                    </div>

                    <div className="col-lg-6">
                        <MiniStanding title="Premier League" teams={standings?.premier_league ?? []} />
                    </div>
                </div>
            </section>

            <section className="home-section">
                <div className="home-section-header">
                    <div>
                        <span className="fdl-eyebrow">Jugadores</span>
                        <h2>Rankings destacados</h2>
                    </div>
                </div>

                <div className="row g-4">
                    <div className="col-lg-6">
                        <MiniRanking
                            title="Top goleadores"
                            players={[
                                ...(scorers?.laliga ?? []).slice(0, 3),
                                ...(scorers?.premier_league ?? []).slice(0, 3),
                            ].slice(0, 5)}
                            statKey="goals"
                            link="/top-scorers"
                        />
                    </div>

                    <div className="col-lg-6">
                        <MiniRanking
                            title="Top asistentes"
                            players={[
                                ...(assists?.laliga ?? []).slice(0, 3),
                                ...(assists?.premier_league ?? []).slice(0, 3),
                            ].slice(0, 5)}
                            statKey="assists"
                            link="/top-assists"
                        />
                    </div>
                </div>
            </section>
        </div>
    );
}

function Kpi({ value, label }) {
    return (
        <div className="home-kpi-card">
            <strong>{value}</strong>
            <span>{label}</span>
        </div>
    );
}

function MiniStanding({ title, teams }) {
    return (
        <div className="fdl-card home-mini-card">
            <div className="home-mini-card-header">
                <h3>{title}</h3>
                <span>Top 5</span>
            </div>

            {teams.slice(0, 5).map((team, index) => (
                <div className="home-standing-row" key={team.team_id}>
                    <span>{index + 1}</span>

                    <div className="team-inline">
                        {team.logo_url && (
                            <img src={team.logo_url} alt={team.team_name} className="team-inline-logo" />
                        )}
                        <strong>{team.team_name}</strong>
                    </div>

                    <b>{team.points}</b>
                </div>
            ))}
        </div>
    );
}

function MiniRanking({ title, players, statKey, link }) {
    return (
        <div className="fdl-card home-mini-card">
            <div className="home-mini-card-header">
                <h3>{title}</h3>
                <Link to={link}>Ver ranking</Link>
            </div>

            {players.map((item, index) => (
                <div className="home-ranking-row" key={`${title}-${item.player?.id ?? index}`}>
                    <span>{index + 1}</span>

                    <div>
                        <strong>{item.player?.name}</strong>
                        <small>{item.team?.name}</small>
                    </div>

                    <b>{item[statKey] ?? 0}</b>
                </div>
            ))}
        </div>
    );
}