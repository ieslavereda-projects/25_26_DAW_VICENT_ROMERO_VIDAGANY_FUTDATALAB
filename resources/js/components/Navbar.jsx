import { Link } from "react-router-dom";

export default function Navbar() {
    return (
        <nav className="navbar navbar-dark bg-dark">
            <div className="container">
                <Link className="navbar-brand" to="/">
                    FutDataLab
                </Link>

                <div>
                    <Link className="text-white me-3" to="/">Dashboard</Link>
                    <Link className="text-white" to="/matches">Partidos</Link>
                </div>
            </div>
        </nav>
    );
}