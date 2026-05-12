import { useEffect, useState } from "react";
import api from "../services/api";
import MatchCard from "../components/MatchCard";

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
                    Consulta partidos ya disputados y accede a sus estadísticas completas.
                </p>
            </div>

            {!loading && (
                <div className="mb-4">
                    <div className="btn-group flex-wrap" role="group">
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

            <div className="row g-4">
                {filteredMatches.map((match) => (
                    <MatchCard key={match.id} match={match} />
                ))}
            </div>
        </div>
    );
}