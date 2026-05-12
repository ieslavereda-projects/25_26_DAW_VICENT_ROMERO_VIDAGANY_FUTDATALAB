<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login admin - FutDataLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            FutDataLab Admin 
        </a>

        <a href="/" class="btn btn-outline-light btn-sm">
            Volver a la web
        </a>
    </div>
</nav>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 mb-4">Login administrador</h1>

                    <form method="POST" action="/admin/login">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button class="btn btn-dark w-100">
                            Entrar
                        </button>
                    </form>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-3 mb-0">
                            Credenciales incorrectas.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>