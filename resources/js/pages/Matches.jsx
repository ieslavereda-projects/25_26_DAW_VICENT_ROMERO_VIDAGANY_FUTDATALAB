import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api from "../services/api";

export default function Matches() {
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
        <div>
            <div className="mb-4">
                <h1 className="fw-bold">Partidos finalizados</h1>
                <p className="text-muted">
                    Consulta partidos ya disputados y accede al detalle estadístico de cada encuentro.
                </p>
            </div>

            {!loading && (
                <div className="mb-4">
                    <div className="btn-group flex-wrap" role="group" aria-label="Filtro por competición">
                        <button
                            className={`btn btn-sm ${selectedCompetition === "all" ? "btn-dark" : "btn-outline-dark"}`}
                            onClick={() => setSelectedCompetition("all")}
                        >
                            Todos
                        </button>

                        {competitions.map((competition) => (
                            <button
                                key={competition}
                                className={`btn btn-sm ${selectedCompetition === competition ? "btn-dark" : "btn-outline-dark"}`}
                                onClick={() => setSelectedCompetition(competition)}
                            >
                                {competition}
                            </button>
                        ))}
                    </div>
                </div>
            )}

            {loading && <p>Cargando partidos...</p>}

            {!loading && filteredMatches.length === 0 && (
                <div className="alert alert-warning">
                    No hay partidos finalizados disponibles.
                </div>
            )}

            {!loading && filteredMatches.length > 0 && (
                <div className="card shadow-sm">
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Competición</th>
                                        <th>Jornada</th>
                                        <th>Local</th>
                                        <th>Resultado</th>
                                        <th>Visitante</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {filteredMatches.map((match) => (
                                        <tr key={match.id}>
                                            <td>
                                                {new Date(match.kickoff_at).toLocaleDateString("es-ES")}
                                            </td>

                                            <td>
                                                <span className="badge bg-secondary">
                                                    {match.competition?.name}
                                                </span>
                                            </td>

                                            <td>{match.matchday ?? "-"}</td>

                                            <td>
                                                <TeamName team={match.home_team} />
                                            </td>

                                            <td>
                                                <strong>
                                                    {match.home_score} - {match.away_score}
                                                </strong>
                                            </td>

                                            <td>
                                                <TeamName team={match.away_team} />
                                            </td>

                                            <td className="text-end">
                                                <Link
                                                    to={`/matches/${match.id}`}
                                                    className="btn btn-dark btn-sm"
                                                >
                                                    Ver detalle
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

function TeamName({ team }) {
    return (
        <div className="d-flex align-items-center gap-2">
            {team?.logo_url && (
                <img
                    src={team.logo_url}
                    alt={`Escudo de ${team.name}`}
                    width="24"
                    height="24"
                    style={{ objectFit: "contain" }}
                />
            )}

            <span>{team?.name ?? "-"}</span>
        </div>
    );
}