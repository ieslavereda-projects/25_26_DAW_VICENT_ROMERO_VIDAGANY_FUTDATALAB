<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - FutDataLab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite('resources/css/admin/login.css')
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