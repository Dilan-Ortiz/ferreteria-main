<?php
session_start();
require_once("../../config/database.php");
$db = new Database();
$con = $db->conectar();
?>
<?php
if(isset($_POST['grproducto'])){

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$stock = $_POST['stock'];
$fecha = $_POST['fecha'];


    $imagenTmp = $_FILES['imagen']['tmp_name'];
    $nombreImagen = $_FILES['imagen']['name'];
    $tipoImagen = strtolower(pathinfo($nombreImagen, PATHINFO_EXTENSION));

$sql = $con->prepare("SELECT * FROM productos WHERE id ='$id'");
$sql->execute();
$fila = $sql->fetch(mode: PDO::FETCH_ASSOC);
if($fila) {
        echo '<script>alert ("ID EXISTENTE //CAMBIELOS//");</script>';
        
    }
    else
        if ($id=="" || $nombre=="" || $descripcion=="" ||
    $stock=="" || $fecha=="" || $imagenTmp=="")
    {
        echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
    }
    else{
        $carpetaDestino = "uploads/";

        if(!file_exists($carpetaDestino)){
            mkdir($carpetaDestino, 0777, true);
        }

        $nombreArchivo = uniqid() . "." . $tipoImagen;
        $rutaFinal = $carpetaDestino . $nombreArchivo;

        $extensionesPermitidas = ['jpg', 'jpeg', 'png'];
        if (!in_array($tipoImagen, $extensionesPermitidas)) {
            echo '<script>alert("Formato de imagen no válido. Solo JPG, JPEG o PNG");</script>';
            exit;
        }

        // Mover imagen y guardar en BD
        if (move_uploaded_file($imagenTmp, $rutaFinal)) {
            $insertSQL = $con->prepare("INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `stock`, `fecha_creacion`, `imagen`) 
                                        VALUES ('$id', '$nombre', '$descripcion', '$stock', '$fecha', '$rutaFinal')");
            $insertSQL->execute();

            echo '<script>alert("Registro exitoso");</script>';
            echo '<script>window.location="adminpro.php"</script>';
        } else {
            echo '<script>alert("Error al subir la imagen");</script>';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm mt-5 p-4">
        <h2 class="text-center mb-4">Formulario para agregar productos</h2>
        <!-- enctype agregado para permitir subida de archivos -->
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="id" class="form-label">ID del producto</label>
                <input type="number" class="form-control" id="id" name="id">
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre">
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion">
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock">
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha de creación</label>
                <input type="date" class="form-control" id="fecha" name="fecha">
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">imagen a registrar</label>
                <input type="file" class="form-control" id="imagen" name="imagen">
            </div>
            <div class="d-grid">
                <input type="submit" class="btn btn-primary" name="grproducto" value="Agregar producto">
            </div>
        </form>
        </div>
    </div>
    </div>
</div>
</body>
</html>
