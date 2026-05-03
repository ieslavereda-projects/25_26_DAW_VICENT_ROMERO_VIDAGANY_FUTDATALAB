import { Link } from "react-router-dom";

export default function Navbar() {
    return (
        <nav className="navbar navbar-expand-lg navbar-dark bg-dark">
            <div className="container">
                <Link className="navbar-brand fw-bold" to="/">
                    FutDataLab
                </Link>

                <div className="navbar-nav">
                    <Link className="nav-link" to="/matches">Partidos</Link>
                    <Link className="nav-link" to="/top-scorers">Top goleadores</Link>
                    <Link className="nav-link" to="/top-assists">Top asistentes</Link>
                    <Link className="nav-link" to="/login">Admin</Link>
                </div>
            </div>
        </nav>
    );
}