<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

if (isset($_POST['iniciar'])) {
    $email = $_POST['email'];
    $contrasena = htmlentities(addslashes($_POST['contrasena']));

    if ($email == "" || $contrasena == "") {
        echo '<script>alert("Datos vacíos");</script>';
    } else {
        $sql = $con->prepare("SELECT * FROM user WHERE email = '$email'");
        $sql->execute();
        $fila = $sql->fetch();

        if ($fila) {
            if (password_verify($contrasena, $fila['contrasena'])) {
                $_SESSION['email'] = $fila['email'];
                $_SESSION['contrasena'] = $fila['contrasena'];
                $_SESSION['tipo_rol'] = $fila['id_tip_user'];

                if ($_SESSION['tipo_rol'] == 1) {
                    header("Location: ../model/admin/admin.php");
                    exit();
                }
                if ($_SESSION['tipo_rol'] == 2) {
                    header("Location: ../model/usuario/usuario.php");
                    exit();
                }
            } else {
                echo '<script>alert("contraseña incorrecta");location = "../index.php";</script>';

            }
        } else {
            echo '<script>alert("Correo incorrecto"); location = "../index.php";</script>';
        }
    }
}
?>
