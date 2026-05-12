import { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import api from "../services/api";

import MatchPreview from "./MatchPreview";
import MatchSummary from "./MatchSummary";

export default function MatchDetail() {
    const { id } = useParams();

    const [match, setMatch] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get(`/matches/${id}`)
            .then((response) => setMatch(response.data))
            .catch((error) => console.error("Error cargando partido:", error))
            .finally(() => setLoading(false));
    }, [id]);

    if (loading) return <p>Cargando partido...</p>;

    if (!match) {
        return (
            <div className="alert alert-danger">
                No se ha encontrado el partido.
            </div>
        );
    }

    if (match.status === "finished") {
        return <MatchSummary match={match} />;
    }

    return <MatchPreview match={match} />;
}