import { useEffect, useState } from "react";
import api from "../services/api";

export default function TopAssists() {
    const [data, setData] = useState(null);

    useEffect(() => {
        api.get("/top-assists")
            .then((res) => setData(res.data))
            .catch((err) => console.error("Error cargando asistentes:", err));
    }, []);

    if (!data) {
        return <div className="fdl-card p-4">Cargando asistentes...</div>;
    }

    return (
        <div className="fdl-page">
            <header className="fdl-page-header">
                <div>
                    <span className="fdl-eyebrow">Rankings</span>
                    <h1>Top asistentes</h1>
                    <p>Consulta los jugadores con más influencia en la creación de ocasiones.</p>
                </div>
            </header>

            <div className="row g-4">
                <div className="col-lg-6">
                    <LeagueRanking title="LaLiga" players={data.laliga ?? []} statKey="assists" statLabel="Asist." />
                </div>

                <div className="col-lg-6">
                    <LeagueRanking title="Premier League" players={data.premier_league ?? []} statKey="assists" statLabel="Asist." />
                </div>
            </div>
        </div>
    );
}

function LeagueRanking({ title, players, statKey, statLabel }) {
    return (
        <section className="ranking-card">
            <div className="ranking-card-header">
                <div>
                    <span className="fdl-eyebrow">Competición</span>
                    <h2>{title}</h2>
                </div>

                <span className="fdl-pill fdl-pill-soft">Top 10</span>
            </div>

            <div className="ranking-list">
                {players.map((item, index) => (
                    <RankingRow
                        key={item.id ?? item.player_id}
                        item={item}
                        index={index}
                        stat={item[statKey] ?? 0}
                        statLabel={statLabel}
                    />
                ))}
            </div>
        </section>
    );
}

function RankingRow({ item, index, stat, statLabel }) {
    const position = index + 1;

    return (
        <div className={`ranking-row ${position <= 3 ? "ranking-row-featured" : ""}`}>
            <div className="ranking-position">{position}</div>

            <div className="ranking-player">
                <strong>{item.player?.name}</strong>

                <div className="team-inline ranking-team">
                    {item.team?.logo_url && (
                        <img
                            src={item.team.logo_url}
                            alt={item.team?.name}
                            className="team-inline-logo"
                        />
                    )}
                    <span>{item.team?.name}</span>
                </div>
            </div>

            <div className="ranking-stat">
                <strong>{stat}</strong>
                <span>{statLabel}</span>
            </div>

            <div className="ranking-minutes">
                {item.minutes ?? 0} min
            </div>
        </div>
    );
}