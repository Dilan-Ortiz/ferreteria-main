<?php
session_start();
require_once("../../config/database.php");
$db = new Database();
$con = $db->conectar();


$documento = $_GET['documento'];
$sql = $con -> prepare (query: "SELECT * FROM user, tip_usuarios WHERE user.id_tip_user = tip_usuarios.id_tip_user AND user.documento = $documento");
$sql -> execute();


$usuario = $sql -> fetch();
if(isset($_POST['updateus'])){
$documento= $_POST['documento'];
$nombre= $_POST['nombre'];
$email= $_POST['email'];
$tipo_rol= $_POST['tipo_rol'];

$insertSQL = $con->prepare(query: "UPDATE user SET nombre ='$nombre', email= '$email',
id_tip_user = '$tipo_rol' WHERE documento = '$documento'");
$insertSQL->execute();
$usua = $insertSQL->fetch(PDO::FETCH_ASSOC);
echo '<cript>alert ("Actualizacion exitosa");</script>';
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
                            <label for="documento" class="form-label">documento</label>
                            <input type="number"  class="form-control" name="documento" id="documento" readonly
                            value="<?php echo $usuario['documento'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ingresa el nombre del producto" required
                            value="<?php echo $usuario['nombre'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">email</label>
                            <input type="text" class="form-control" name="email" id="email" placeholder="descripcion del producto" required 
                            value="<?php echo $usuario['email'] ?>">
                        </div>
                        <div class="mb-3">
                <select name="tipo_rol">
                <option>seleccione uno</option>
                <?php
                $control = $con->prepare("SELECT * FROM tip_usuarios");
                $control->execute();
                while($fila = $control-> fetch(PDO::FETCH_ASSOC))
                {
                    echo"<option value=" .$fila['id_tip_user'] . ">" . $fila['tipo_rol'] . "</option>";
                }
                ?>
                </select>
            </div>
                        
                        
                        <div class="d-grid gap-2">
                            <td><input type="submit" class="btn btn-warning" name="updateus" value="Actualizar"></td>
                        </div>
                    </form>
                </div>
        </div>
</body>
</html>