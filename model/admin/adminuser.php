<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$con = $db->conectar();

$sql = $con ->prepare("SELECT * FROM user");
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
                <h2>Gestión de Usuarios</h2>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Documento</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>tipo de usuario</th>
                                <th>Acciones</th>
                            </tr>
                            <?php
                            $sql = $con->prepare(query:"SELECT
                                    u.documento, u.nombre, u.email, tu.tipo_rol FROM
                                    user AS u INNER JOIN tip_usuarios AS tu ON u.id_tip_user = tu.id_tip_user
                                    ORDER BY documento ASC;");
                            $sql->execute();
                            $resultado12 = ($sql->fetchAll(mode: PDO::FETCH_ASSOC));
                            foreach($resultado12 as $resultado){
                            ?>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input readonly type="text" value="<?php echo $resultado['documento']?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['nombre']?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['email']?>" class="form-control-plaintext"></td>
                                <td><input readonly type="text" value="<?php echo $resultado['tipo_rol']?>" class="form-control-plaintext"></td>
                                <td>
                                    <a href="" onclick="window.open 
                                ('updateuser.php?documento=<?php echo $resultado['documento'] ?>', '', 'width=500, height=500, toolbar=no'); void(null);" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="deleteuser.php?documento=<?php echo $resultado['documento']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                    <a href="guardaruser.php" class="btn btn-primary mb-3">Agregar usuario</a>
                </div>
            </div>
        </div>
</body>
</html>