import React from "react";
import ReactDOM from "react-dom/client";
import { BrowserRouter, Routes, Route } from "react-router-dom";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

import Navbar from "./components/Navbar";
import Home from "./pages/Home";
import Matches from "./pages/Matches";
import MatchDetail from "./pages/MatchDetail";
import TopScorers from "./pages/TopScorers";
import TopAssists from "./pages/TopAssists";

function App() {
    return (
        <BrowserRouter>
            <Navbar />

            <main className="container py-4">
                <Routes>
                    <Route path="/" element={<Home />} />
                    <Route path="/matches/finished" element={<Matches />} />
                    <Route path="/matches/:id" element={<MatchDetail />} />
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