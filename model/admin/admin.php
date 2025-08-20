<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>  
    <nav class="navbar navbar-expand-lg navbar-light bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="usuario.php"> Ferretería</a>
            <div class="ms-auto">
                <span class="navbar-text me-3">
                    Bienvenido administrador 
                </span>
                <a href="../../includes/cerrar.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

        <div class="container mt-5">
            <h2 class="text-center mb-3">Productos Disponibles</h2>
        <p class="text-center ">Explora nuestros productos de calidad para tu hogar y trabajo.</p>
        </div>
<div class="d-flex gap-4 m-4 justify-content-center">
        <div class="card" style="width: 18rem;">
            <img src="../../img/download-removebg-preview (3).png" class="card-img-top" alt="...">
        <div class="card-body">
        <h5 class="card-title">administrar usuarios</h5>
        <p class="card-text">aqui podras ver todos los usuarios, administrarlos como puede ser editar/eliminar</p>
            <a href="adminuser.php" class="btn btn-primary">ir</a>
</div>
</div>

        <div class="card" style="width: 18rem;">
                <img src="../../img/download.jpg" class="card-img-top" alt="...">
        <div class="card-body">
                <h5 class="card-title">administrar productos</h5>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                <a href="adminpro.php" class="btn btn-primary">ir</a>
        </div>
        </div>
</div>

</body>
</html>