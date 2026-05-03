import { useEffect, useState } from "react";
import api from "../services/api";

export default function Matches() {
    const [matches, setMatches] = useState([]);

    useEffect(() => {
        api.get("/finished-matches").then(res => setMatches(res.data));
    }, []);

    return (
        <div>
            <h1 className="fw-bold">Partidos finalizados</h1>

            {matches.map(match => (
                <div key={match.id}>
                    {match.home_team?.name} vs {match.away_team?.name}
                </div>
            ))}
        </div>
    );
}