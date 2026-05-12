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
                    
                    <p className="mb-2">
                        JORNADA <strong>{match.matchday ?? "-"}</strong>
                    </p>


                    <div className="d-flex align-items-center justify-content-between mb-3">
                        <TeamBadge team={match.home_team} />
                        <span className="fw-bold mx-2">vs</span>
                        <TeamBadge team={match.away_team} />
                    </div>
                    
                    {match.status === "finished" && (
                        <p className="mb-3">
                            Resultado: <strong>{match.home_score} - {match.away_score}</strong>
                        </p>
                    )}

                    <p className="text-muted mb-2">{fecha}</p>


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

function TeamBadge({ team }) {
    return (
        <div className="text-center flex-fill">
            {team?.logo_url && (
                <img
                    src={team.logo_url}
                    alt={`Escudo de ${team.name}`}
                    width="34"
                    height="34"
                    className="mb-2"
                    style={{ objectFit: "contain" }}
                />
            )}

            <div className="fw-semibold">
                {team?.name}
            </div>
        </div>
    );
}