<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --fd-dark: #101820;
            --fd-primary: #16a34a;
            --fd-border: #e5e7eb;
            --fd-muted: #64748b;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(22, 163, 74, 0.08), transparent 28%),
                linear-gradient(180deg, #f5f8fa 0%, #eef3f2 100%);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .admin-navbar {
            background: var(--fd-dark);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
        }

        .navbar-brand {
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .navbar-brand::after {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-left: 6px;
            border-radius: 999px;
            background: var(--fd-primary);
        }

        .admin-wrapper {
            min-height: calc(100vh - 72px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .admin-login-card {
            width: 100%;
            max-width: 430px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 28px;
            background:
                radial-gradient(circle at top right, rgba(22, 163, 74, 0.10), transparent 34%),
                rgba(255,255,255,0.96);
            box-shadow: 0 22px 45px rgba(15, 23, 42, 0.10);
            overflow: hidden;
        }

        .admin-login-body {
            padding: 2rem;
        }

        .admin-eyebrow {
            display: inline-flex;
            margin-bottom: 0.45rem;
            color: var(--fd-primary);
            font-size: 0.72rem;
            font-weight: 900;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-title {
            margin-bottom: 0.6rem;
            color: #0f172a;
            font-size: 2rem;
            font-weight: 950;
            letter-spacing: -0.05em;
        }

        .admin-subtitle {
            margin-bottom: 1.8rem;
            color: var(--fd-muted);
            font-weight: 500;
        }

        .form-label {
            color: #0f172a;
            font-size: 0.9rem;
            font-weight: 800;
        }

        .form-control {
            height: 52px;
            border: 1px solid #dbe3ea;
            border-radius: 16px;
            padding: 0 1rem;
            font-weight: 600;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--fd-primary);
        }

        .admin-btn {
            height: 52px;
            border: 0;
            border-radius: 999px;
            background: var(--fd-dark);
            font-weight: 800;
            transition: all 0.2s ease;
        }

        .admin-btn:hover {
            background: var(--fd-primary);
            transform: translateY(-1px);
        }

        .admin-back-btn {
            border-radius: 999px;
            font-weight: 700;
        }

        .alert {
            border-radius: 18px;
            border: 0;
            font-weight: 600;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark admin-navbar py-3">
    <div class="container">
        <a class="navbar-brand" href="/">
            FutDataLab Admin
        </a>

        <a href="/" class="btn btn-outline-light btn-sm admin-back-btn">
            Volver a la web
        </a>
    </div>
</nav>

<div class="admin-wrapper">
    <div class="admin-login-card">

        <div class="admin-login-body">

            <span class="admin-eyebrow">
                Panel administración
            </span>

            <h1 class="admin-title">
                Iniciar sesión
            </h1>

            <p class="admin-subtitle">
                Accede al panel de gestión de partidos y contenido de FutDataLab.
            </p>

            <form method="POST" action="/admin/login">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="admin@futdatalab.com"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button class="btn btn-dark w-100 admin-btn">
                    Entrar al panel
                </button>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger mt-4 mb-0">
                    Credenciales incorrectas. Inténtalo de nuevo.
                </div>
            @endif

        </div>
    </div>
</div>

</body>
</html>