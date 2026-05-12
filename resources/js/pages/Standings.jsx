import { useEffect, useState } from "react";
import api from "../services/api";

export default function Standings() {
    const [standings, setStandings] = useState(null);

    useEffect(() => {
        api.get("/standings")
            .then((res) => setStandings(res.data))
            .catch((err) => console.error("Error cargando clasificaciones:", err));
    }, []);

    if (!standings) {
        return <div className="fdl-card p-4">Cargando clasificaciones...</div>;
    }

    return (
        <div className="fdl-page">
            <header className="fdl-page-header">
                <div>
                    <span className="fdl-eyebrow">Clasificaciones</span>
                    <h1>Tabla de ligas</h1>
                    <p>
                        Consulta la clasificación actual calculada a partir de los partidos finalizados.
                    </p>
                </div>
            </header>

            <div className="row g-4">
                <div className="col-lg-6">
                    <LeagueStanding title="LaLiga" teams={standings.laliga ?? []} />
                </div>

                <div className="col-lg-6">
                    <LeagueStanding title="Premier League" teams={standings.premier_league ?? []} />
                </div>
            </div>
        </div>
    );
}

function LeagueStanding({ title, teams }) {
    return (
        <section className="ranking-card">
            <div className="ranking-card-header">
                <div>
                    <span className="fdl-eyebrow">Competición</span>
                    <h2>{title}</h2>
                </div>

                <span className="fdl-pill fdl-pill-soft">
                    {teams.length} equipos
                </span>
            </div>

            <div className="standing-table-wrapper">
                <table className="table standing-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Equipo</th>
                            <th>PJ</th>
                            <th>DG</th>
                            <th>PTS</th>
                        </tr>
                    </thead>

                    <tbody>
                        {teams.map((team, index) => (
                            <tr key={team.team_id}>
                                <td className="standing-position">
                                    {index + 1}
                                </td>

                                <td>
                                    <div className="team-inline">
                                        {team.logo_url && (
                                            <img
                                                src={team.logo_url}
                                                alt={team.team_name}
                                                className="team-inline-logo"
                                            />
                                        )}

                                        <span>{team.team_name}</span>
                                    </div>
                                </td>

                                <td>{team.played}</td>

                                <td className={team.goal_difference >= 0 ? "text-success fw-bold" : "text-danger fw-bold"}>
                                    {team.goal_difference > 0 ? "+" : ""}
                                    {team.goal_difference}
                                </td>

                                <td>
                                    <span className="standing-points">
                                        {team.points}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </section>
    );
}