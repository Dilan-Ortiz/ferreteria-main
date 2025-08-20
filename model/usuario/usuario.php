<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$con = $db->conectar();

$sql = $con->prepare("SELECT * FROM productos");
$sql->execute();
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);
$email = $_SESSION['email'];

?>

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
                    Bienvenido, <?php echo  $email ?>
                </span>
                <a href="../../index.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container m-5">
        <h2 class="text-center mb-4">Productos Disponibles</h2>
        <p class="text-center">Explora nuestros productos de calidad para tu hogar y trabajo.</p>

        <div class="d-flex flex-wrap justify-content-center gap-4">
            <?php
            $sql = $con->prepare("SELECT * FROM productos");
            $sql->execute();
            $resultado12 = $sql->fetchAll(PDO::FETCH_ASSOC);
            foreach ($resultado12 as $resultado) {
            ?>
                <div class="card" style="width: 18rem;">
                    <img src="/ferreteria-main/model/admin/<?php echo $resultado['imagen']; ?>" class="card-img-top" width="50" height="200" alt="Imagen del producto">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $resultado['nombre']; ?></h5>
                        <p class="card-text"><?php echo $resultado['descripcion']; ?></p>
                        <a href="adminpro.php" class="btn btn-primary">Ir</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>



    <footer class="footer mt-auto py-3 bg-primary">
        <div class="container text-center">
            <p class="mb-0"> Ferretería. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>

</html>