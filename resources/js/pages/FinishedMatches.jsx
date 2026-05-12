import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api from "../services/api";

export default function FinishedMatches() {
    const [matches, setMatches] = useState([]);
    const [loading, setLoading] = useState(true);
    const [selectedCompetition, setSelectedCompetition] = useState("all");

    useEffect(() => {
        api.get("/matches/finished")
            .then((response) => setMatches(response.data))
            .catch((error) => console.error("Error cargando partidos finalizados:", error))
            .finally(() => setLoading(false));
    }, []);

    const competitions = [
        ...new Set(matches.map((match) => match.competition?.name).filter(Boolean)),
    ];

    const filteredMatches =
        selectedCompetition === "all"
            ? matches
            : matches.filter((match) => match.competition?.name === selectedCompetition);

    return (
        <div className="fdl-page">
            <header className="fdl-page-header">
                <div>
                    <span className="fdl-eyebrow">Resultados</span>
                    <h1>Partidos finalizados</h1>
                    <p>Consulta partidos ya disputados y accede al detalle estadístico de cada encuentro.</p>
                </div>
            </header>

            {!loading && (
                <div className="fdl-toolbar">
                    <div className="filter-tabs" role="group" aria-label="Filtro por competición">
                        <button
                            className={`btn btn-sm ${selectedCompetition === "all" ? "active" : ""}`}
                            onClick={() => setSelectedCompetition("all")}
                        >
                            Todos
                        </button>

                        {competitions.map((competition) => (
                            <button
                                key={competition}
                                className={`btn btn-sm ${selectedCompetition === competition ? "active" : ""}`}
                                onClick={() => setSelectedCompetition(competition)}
                            >
                                {competition}
                            </button>
                        ))}
                    </div>
                </div>
            )}

            {loading && <div className="fdl-card p-4">Cargando partidos...</div>}

            {!loading && filteredMatches.length === 0 && (
                <div className="fdl-card p-4">
                    No hay partidos finalizados disponibles.
                </div>
            )}

            {!loading && filteredMatches.length > 0 && (
                <section className="fdl-card">
                    <div className="fdl-table-wrapper">
                        <table className="table fdl-table align-middle">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Competición</th>
                                    <th>Jornada</th>
                                    <th>Local</th>
                                    <th className="text-center">Resultado</th>
                                    <th>Visitante</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                {filteredMatches.map((match) => (
                                    <tr key={match.id}>
                                        <td className="fdl-date">
                                            {new Date(match.kickoff_at).toLocaleDateString("es-ES")}
                                        </td>

                                        <td>
                                            <span className="fdl-pill fdl-pill-soft">
                                                {match.competition?.name}
                                            </span>
                                        </td>

                                        <td>
                                            <span className="fdl-muted">J{match.matchday ?? "-"}</span>
                                        </td>

                                        <td>
                                            <TeamName team={match.home_team} />
                                        </td>

                                        <td className="text-center">
                                            <span className="score-pill">
                                                {match.home_score} - {match.away_score}
                                            </span>
                                        </td>

                                        <td>
                                            <TeamName team={match.away_team} />
                                        </td>

                                        <td className="text-end">
                                            <Link to={`/matches/finished/${match.id}`} className="fdl-action-link">
                                                Ver detalle
                                            </Link>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </section>
            )}
        </div>
    );
}

function TeamName({ team }) {
    return (
        <div className="team-inline">
            {team?.logo_url && (
                <img
                    src={team.logo_url}
                    alt={`Escudo de ${team.name}`}
                    className="team-inline-logo"
                />
            )}

            <span>{team?.name ?? "-"}</span>
        </div>
    );
}