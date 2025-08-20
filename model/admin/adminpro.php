<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$con = $db->conectar();

$sql = $con->prepare("SELECT * FROM productos");
$sql->execute();
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);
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

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h2>Gestión de Productos</h2>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripcion</th>
                                <th>Stock</th>
                                <th>Fecha Creación</th>
                                <th>Imagen</th>
                                <th>Acciones</th>
                            </tr>
                            <?php
                            $sql = $con->prepare(query: "SELECT * FROM productos ORDER BY id ASC");
                            $sql->execute();
                            $resultado12 = ($sql->fetchAll(mode: PDO::FETCH_ASSOC));
                            foreach ($resultado12 as $resultado) {
                            ?>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input readonly type="text" value="<?php echo $resultado['id'] ?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['nombre'] ?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['descripcion'] ?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['stock'] ?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['fecha_creacion'] ?> " class="form-control-plaintext"></td>
                                <td><img src="<?php echo $resultado['imagen']; ?>" alt="Imagen" width="80" height="80"></td>
                                <td>
                                    <a href="" onclick="window.open 
                                ('updatepro.php?id=<?php echo $resultado['id'] ?>', '', 'width=500, height=500, toolbar=no'); void(null);" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="deletepro.php?id=<?php echo $resultado['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                        </tbody>
                    </table>
                    <a href="guardar.php" class="btn btn-primary mb-3">Agregar Nuevo Producto</a>
                </div>
            </div>
        </div>
</body>

</html>