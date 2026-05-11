import { useEffect, useState } from "react";
import api from "../services/api";
import MatchCard from "../components/MatchCard";

export default function Home() {
    const [matches, setMatches] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get("/upcoming-matches")
            .then((response) => {
                setMatches(response.data);
            })
            .catch((error) => {
                console.error("Error cargando partidos:", error);
            })
            .finally(() => {
                setLoading(false);git
            });
    }, []);

    return (
        <div>
            <div className="mb-4">
                <h1 className="fw-bold">Partidos próximos</h1>
                <p className="text-muted">
                    Consulta los próximos partidos y accede al análisis previo con estadísticas y recomendaciones fantasy.
                </p>
            </div>

            {loading && <p>Cargando partidos...</p>}

            {!loading && matches.length === 0 && (
                <div className="alert alert-warning">
                    No hay partidos disponibles.
                </div>
            )}

            <div className="row g-4">
                {matches.map((match) => (
                    <MatchCard key={match.id} match={match} />
                ))}
            </div>
        </div>
    );
}