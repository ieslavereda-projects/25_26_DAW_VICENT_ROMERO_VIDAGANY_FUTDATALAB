import React from "react";
import ReactDOM from "react-dom/client";
import { BrowserRouter, Routes, Route } from "react-router-dom";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";
import "../css/app.css";

import Navbar from "./components/Navbar";
import Home from "./pages/Home";
import UpcomingMatches from "./pages/UpcomingMatches";
import FinishedMatches from "./pages/FinishedMatches";
import MatchPreview from "./pages/MatchPreview";
import MatchSummary from "./pages/MatchSummary";
import Standings from "./pages/Standings";


import TopScorers from "./pages/TopScorers";
import TopAssists from "./pages/TopAssists";

function App() {
    return (
        <BrowserRouter>
            <Navbar />

            <main className="container py-4">
                <Routes>
                    <Route path="/" element={<Home />} />
                    <Route path="/matches/upcoming" element={<UpcomingMatches />} />
                    <Route path="/matches/finished" element={<FinishedMatches />} />
                    <Route path="/matches/upcoming/:id" element={<MatchPreview />} />
                    <Route path="/matches/finished/:id" element={<MatchSummary />} />
                    <Route path="/standings" element={<Standings />} />
                    <Route path="/top-scorers" element={<TopScorers />} />
                    <Route path="/top-assists" element={<TopAssists />} />
                </Routes>
            </main>
        </BrowserRouter>
    );
}

ReactDOM.createRoot(document.getElementById("app")).render(
    <React.StrictMode>
        <App />
    </React.StrictMode>
);