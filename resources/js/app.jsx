import React from 'react';
import ReactDOM from 'react-dom/client';
import 'bootstrap/dist/css/bootstrap.min.css';


function App() {
    return (
        <div className="container py-4">
            <h1>FutDataLab</h1>
            <p>Frontend React funcionando correctamente.</p>
        </div>
    );
}

ReactDOM.createRoot(document.getElementById('app')).render(
    <React.StrictMode>
        <App />
    </React.StrictMode>
);