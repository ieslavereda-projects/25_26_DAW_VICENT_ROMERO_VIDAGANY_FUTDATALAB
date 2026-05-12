import { Link, NavLink } from "react-router-dom";

export default function Navbar() {
    return (
        <nav className="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div className="container">

                <Link className="navbar-brand fw-bold" to="/">
                    FutDataLab
                </Link>

                <button
                    className="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span className="navbar-toggler-icon"></span>
                </button>

                <div className="collapse navbar-collapse" id="mainNavbar">

                    <div className="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                        <NavLink className="nav-link" to="/matches/upcoming">
                            Próximos
                        </NavLink>

                        <NavLink className="nav-link" to="/matches/finished">
                            Finalizados
                        </NavLink>
                        <Link className="nav-link" to="/standings">
                            Clasificación
                        </Link>

                        <NavLink
                            className="nav-link"
                            to="/top-scorers"
                        >
                            Top goleadores
                        </NavLink>

                        <NavLink
                            className="nav-link"
                            to="/top-assists"
                        >
                            Top asistencias
                        </NavLink>

                        <a
                            className="btn btn-outline-light btn-sm ms-lg-3 mt-2 mt-lg-0"
                            href="/admin"
                        >
                            Panel admin
                        </a>

                    </div>
                </div>
            </div>
        </nav>
    );
}