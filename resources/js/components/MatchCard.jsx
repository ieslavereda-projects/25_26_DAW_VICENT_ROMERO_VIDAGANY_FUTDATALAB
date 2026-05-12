import { Link } from "react-router-dom";

export default function MatchCard({ match }) {
    const fecha = new Date(match.kickoff_at).toLocaleString("es-ES", {
        day: "2-digit",
        month: "short",
        hour: "2-digit",
        minute: "2-digit",
    });

    return (
        <div className="col-md-6 col-xl-4">
            <article className="match-card h-100">
                <div className="match-card__top">
                    <span className="league-pill">{match.competition?.name}</span>
                    <span className="matchday-pill">J{match.matchday ?? "-"}</span>
                </div>

                <div className="match-card__teams">
                    <TeamBadge team={match.home_team} />

                    <div className="match-card__center">
                        <span>VS</span>
                    </div>

                    <TeamBadge team={match.away_team} />
                </div>

                {match.status === "finished" && (
                    <div className="match-result">
                        {match.home_score} - {match.away_score}
                    </div>
                )}

                <div className="match-card__footer">
                    <span className="match-date">{fecha}</span>

                <Link to={`/matches/upcoming/${match.id}`} className="match-link">
                    Ver análisis
                </Link>
                </div>
            </article>
        </div>
    );
}

function TeamBadge({ team }) {
    return (
        <div className="team-block">
            <div className="team-logo-wrap">
                {team?.logo_url && (
                    <img
                        src={team.logo_url}
                        alt={`Escudo de ${team.name}`}
                        className="team-logo"
                    />
                )}
            </div>

            <div className="team-name">{team?.name}</div>
        </div>
    );
}