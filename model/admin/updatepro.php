<?php
session_start();
require_once("../../config/database.php");
$db = new Database();
$con = $db->conectar();

$id = $_GET['id'];

$sql = $con -> prepare (query: "SELECT * FROM productos WHERE id = '$id'");
$sql -> execute();
$producto= $sql-> fetch();

?>


<?php

if(isset($_POST['update'])){
    $identificador = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $stock = $_POST['stock'];
    $fecha = $_POST['fecha'];

$imagenTmp = $_FILES['imagen']['tmp_name'];
$nombreImagen = $_FILES['imagen']['name'];
$tipoImagen = strtolower(pathinfo($nombreImagen, PATHINFO_EXTENSION));

$carpetaDestino = "uploads/";

 if(!file_exists($carpetaDestino)){
    mkdir($carpetaDestino, 0777, true);
}

$nombreArchivo = uniqid() . "." . $tipoImagen;
$rutaFinal = $carpetaDestino . $nombreArchivo;

$extensionesPermitidas = ['jpg', 'jpeg', 'png'];

if ($imagenTmp != "") {
    if (!in_array($tipoImagen, $extensionesPermitidas)) {
        echo '<script>alert("Formato de imagen no válido. Solo JPG, JPEG o PNG");</script>';
        exit;
    }

    if (move_uploaded_file($imagenTmp, $rutaFinal)) {
        $insertSQL = $con->prepare("UPDATE productos SET
            nombre = '$nombre',
            descripcion = '$descripcion',
            stock = '$stock',
            fecha_creacion = '$fecha',
            imagen = '$rutaFinal'
            WHERE id = '$id'");
    } else {
        echo '<script>alert("Error al subir la imagen");</script>';
        exit;
    }
} else {
    // Si no se sube imagen, actualiza solo los demás campos
    $insertSQL = $con->prepare("UPDATE productos SET
        nombre = '$nombre',
        descripcion = '$descripcion',
        stock = '$stock',
        fecha_creacion = '$fecha'
        WHERE id = '$id'");
}

$insertSQL->execute();
echo "<script> window.opener.location.reload(); window.close(); </script>";
exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <script>
        function centrar(){
            iz=(screen.width-document.body.clientWidth) /2;
            de=(screen.height-document.body.clientHeight) /2;
            moveTo(iz,de);
        }
    </script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="centrar();">
        <div class="justify-content-center">
                <div class=" p-2">
                    <h3 class="mb-4">editar producto</h3>
                    <form method="post" action="" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="documento" class="form-label">id del producto</label>
                            <input type="number"  class="form-control" name="id" id="id" required
                            value="<?php echo $producto['id'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ingresa el nombre del producto" required
                            value="<?php echo $producto['nombre'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion</label>
                            <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="descripcion del producto" required 
                            value="<?php echo $producto['descripcion'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="usuario" class="form-label">stock</label>
                            <input type="nimber" class="form-control" name="stock" id="stock" placeholder="agrega el stock del producto" required 
                            value="<?php echo $producto['stock'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="fecha" class="form-label">fecha</label>
                            <input type="date" class="form-control" name="fecha" id="fecha" placeholder="agrega la fecha del producto" required 
                            value="<?php echo $producto['fecha_creacion'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="imagen" class="form-label">imagen a registrar</label>
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="d-grid gap-2">
                            <td><input type="submit" class="btn btn-warning" name="update" value="Actualizar"></td>
                        </div>
                    </form>
                </div>
        </div>
</body>
</html>