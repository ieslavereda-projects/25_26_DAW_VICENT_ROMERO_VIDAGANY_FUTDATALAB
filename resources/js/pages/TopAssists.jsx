import { useEffect, useState } from "react";
import api from "../services/api";

export default function TopAssists() {
    const [data, setData] = useState(null);

    useEffect(() => {
        api.get("/top-assists")
            .then((res) => setData(res.data))
            .catch((err) =>
                console.error("Error cargando asistentes:", err)
            );
    }, []);

    if (!data) {
        return <p>Cargando asistentes...</p>;
    }

    return (
        <div>
            <h1 className="fw-bold mb-4">Top asistentes</h1>

            <div className="row g-4">

                <div className="col-md-6">
                    <LeagueTable
                        title="LaLiga"
                        players={data.laliga ?? []}
                    />
                </div>

                <div className="col-md-6">
                    <LeagueTable
                        title="Premier League"
                        players={data.premier_league ?? []}
                    />
                </div>

            </div>
        </div>
    );
}

function LeagueTable({ title, players }) {
    return (
        <div className="card shadow-sm h-100">
            <div className="card-body">

                <h3 className="h5 mb-3 fw-bold">
                    {title}
                </h3>

                <div className="table-responsive">
                    <table className="table table-striped align-middle">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jugador</th>
                                <th>Equipo</th>
                                <th>Asistencias</th>
                                <th>Min</th>
                            </tr>
                        </thead>

                        <tbody>
                            {players.map((item, index) => (
                                <tr key={item.id ?? item.player_id}>

                                    <td>
                                        {index + 1}
                                    </td>

                                    <td className="fw-semibold">
                                        {item.player?.name}
                                    </td>

                                    <td>
                                        <div className="d-flex align-items-center gap-2">

                                            {item.team?.logo_url && (
                                                <img
                                                    src={item.team.logo_url}
                                                    alt={item.team?.name}
                                                    width="24"
                                                    height="24"
                                                    style={{ objectFit: "contain" }}
                                                />
                                            )}

                                            <span>{item.team?.name}</span>

                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            {item.assists ?? 0}
                                        </strong>
                                    </td>

                                    <td>
                                        {item.minutes ?? 0}
                                    </td>

                                </tr>
                            ))}
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    );
}