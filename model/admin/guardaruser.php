<?php

session_start();
require_once("../../config/database.php");
$db = new Database();
$con = $db->conectar();

?>

<?php
if(isset($_POST['registrar'])){
    $doc = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contrasena = $_POST["contrasena"];
    $rol = $_POST['tipo_rol'];

    $sql = $con -> prepare("SELECT * FROM user WHERE nombre='$nombre' OR documento='$doc'");
    $sql -> execute();
    $fila = $sql->fetch(mode: PDO::FETCH_ASSOC);

    if($fila){
        echo '<script>alert ("Documento o usuario existen//");</script>';
    }else
        if($doc=="" || $nombre=="" || $email=="" || $contrasena=="" || $rol=="")
        {
            echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
    }else{
        $hashing=password_hash($contrasena, PASSWORD_DEFAULT,array("contrasena"=>12));
        $insertSQL = $con ->prepare(query: "INSERT INTO `user` (`documento`, `nombre`, `email`, `contrasena`, `id_tip_user`) VALUES ('$doc', '$nombre', '$email', '$hashing', '$rol');");
        $insertSQL->execute();
        echo '<script>alert ("Registro exitoso");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrarme</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<div class="container">
    <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm mt-5 p-4">
        <h2 class="text-center mb-4">Registrarme</h2>
        <form method="post" action="">
            <div class="mb-3">
                <label for="documento" class="form-label">documento</label>
                <input type="text" class="form-control" id="documento" name="documento" placeholder="ejemplo 1103434">
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="pepito perez...">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="Email" name="email" placeholder="tu_correo@gmail.com">
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Ingresa tu contraseña">
            </div>
            <div class="mb-3">
                <select name="tipo_rol">
                <option>Seleccione un rol</option>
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
            <div class="d-grid">
                <button type="submit" class="btn btn-primary" name="registrar">Registrarme</button>
            </div>
            </form>
            </div>
            </div>
        </div>
    </div>
</body>
</html>