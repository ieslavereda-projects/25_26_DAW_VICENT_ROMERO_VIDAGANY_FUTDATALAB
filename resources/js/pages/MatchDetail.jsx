import { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import api from "../services/api";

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
        return <div className="alert alert-danger">No se ha encontrado el partido.</div>;
    }

    const fecha = new Date(match.kickoff_at).toLocaleString("es-ES", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });

    return (
        <div>
            <Link to="/" className="btn btn-outline-secondary btn-sm mb-4">
                ← Volver
            </Link>

            <div className="card shadow-sm mb-4">
                <div className="card-body">
                    <span className="badge bg-secondary mb-3">
                        {match.competition?.name}
                    </span>

                    <h1 className="fw-bold mb-3">
                        {match.home_team?.name} vs {match.away_team?.name}
                    </h1>

                    <p className="mb-1"><strong>Fecha:</strong> {fecha}</p>
                    <p className="mb-1"><strong>Temporada:</strong> {match.season?.name}</p>
                    <p className="mb-1"><strong>Estado:</strong> {match.status}</p>

                    {match.status === "finished" && (
                        <p className="mb-0">
                            <strong>Marcador:</strong> {match.home_score} - {match.away_score}
                        </p>
                    )}
                </div>
            </div>

            <ul className="nav nav-tabs mb-4">
                <li className="nav-item">
                    <button className="nav-link active" data-bs-toggle="tab" data-bs-target="#resumen">
                        Resumen
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#forma">
                        Forma reciente
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#jugadores">
                        Jugadores destacados
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#fantasy">
                        Recomendaciones fantasy
                    </button>
                </li>
                <li className="nav-item">
                    <button className="nav-link" data-bs-toggle="tab" data-bs-target="#estadisticas">
                        Estadísticas
                    </button>
                </li>
            </ul>

            <div className="tab-content">
                <div className="tab-pane fade show active" id="resumen">
                    <h3>Resumen del partido</h3>
                    <p>Información general del encuentro y contexto de la previa.</p>
                </div>

                <div className="tab-pane fade" id="forma">
                    <h3>Forma reciente</h3>
                    <p>Últimos 5 partidos de cada equipo.</p>
                </div>

                <div className="tab-pane fade" id="jugadores">
                    <h3>Jugadores destacados</h3>
                    <p>Top 5 jugadores de cada equipo según rendimiento.</p>
                </div>

                <div className="tab-pane fade" id="fantasy">
                    <h3>Recomendaciones fantasy</h3>
                    <p>Recomendaciones generadas mediante reglas simples.</p>
                </div>

                <div className="tab-pane fade" id="estadisticas">
                    <h3>Estadísticas de equipos</h3>
                    <p>BTTS, Over 2.5, goles a favor y goles en contra.</p>
                </div>
            </div>
        </div>
    );
}