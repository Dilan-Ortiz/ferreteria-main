<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estiloscss/stylesheets.css">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm mt-5 p-4">
        <h2 class="text-center mb-4">Iniciar Sesión</h2>
        <form method="post" action="includes/inicio.php">
            <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email" placeholder="tu_correo@ejemplo.com">
            </div>
            <div class="mb-3">
            <label for="contrasena" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Ingresa tu contraseña">
            </div>
            <div class="d-grid">
                <input type="submit" class="btn btn-primary" name="iniciar">
                <a href="registrar.php">Registrarme?</a>
                <a href="recucontra.php">Recordar contraseña</a>
            </div>
            </form>
            </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>