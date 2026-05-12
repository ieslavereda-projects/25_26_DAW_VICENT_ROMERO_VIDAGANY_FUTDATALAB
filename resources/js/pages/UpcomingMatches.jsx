import { useEffect, useState } from "react";
import api from "../services/api";
import MatchCard from "../components/MatchCard";

export default function UpcomingMatches() {
    const [matches, setMatches] = useState([]);
    const [loading, setLoading] = useState(true);
    const [selectedCompetition, setSelectedCompetition] = useState("all");

    useEffect(() => {
        api.get("/matches/upcoming")
            .then((response) => setMatches(response.data))
            .catch((error) => console.error("Error cargando partidos próximos:", error))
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
                    <span className="fdl-eyebrow">Próximos partidos</span>
                    <h1>Partidos próximos</h1>
                    <p>
                        Consulta los próximos encuentros y accede al análisis previo con estadísticas,
                        forma reciente y recomendaciones fantasy.
                    </p>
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

            {loading && (
                <div className="fdl-card p-4">
                    Cargando partidos próximos...
                </div>
            )}

            {!loading && filteredMatches.length === 0 && (
                <div className="fdl-card p-4">
                    No hay partidos próximos disponibles.
                </div>
            )}

            {!loading && filteredMatches.length > 0 && (
                <div className="row g-4">
                    {filteredMatches.map((match) => (
                        <MatchCard key={match.id} match={match} />
                    ))}
                </div>
            )}
        </div>
    );
}