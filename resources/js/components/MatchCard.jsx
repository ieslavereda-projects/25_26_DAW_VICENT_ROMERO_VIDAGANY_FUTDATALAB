import { Link } from "react-router-dom";

export default function MatchCard({ match }) {
    const fecha = new Date(match.kickoff_at).toLocaleString("es-ES", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });

    return (
        <div className="col-md-6 col-lg-4">
            <div className="card h-100 shadow-sm">
                <div className="card-body">
                    <span className="badge bg-secondary mb-3">
                        {match.competition?.name}
                    </span>

                    <h5 className="card-title">
                        {match.home_team?.name} vs {match.away_team?.name}
                    </h5>

                    <p className="text-muted mb-2">{fecha}</p>

                    <p className="mb-3">
                        Estado: <strong>{match.status}</strong>
                    </p>

                    <Link
                        to={`/matches/${match.id}`}
                        className="btn btn-dark btn-sm"
                    >
                        Ver análisis
                    </Link>
                </div>
            </div>
        </div>
    );
}