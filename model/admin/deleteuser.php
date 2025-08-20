<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$con = $db->conectar();
?>

<?php
if (isset($_GET['documento'])) {
    $documento = $_GET['documento'];

    $sql = $con->prepare("DELETE FROM user WHERE documento = '$documento'");
    $resultado = $sql->execute();

    if ($resultado) {
        echo '<script>alert("Usuario eliminado correctamente"); window.location.href = "adminuser.php";</script>';
    } else {
        echo '<script>alert("No se pudo eliminar el usuario"); window.location.href = "adminuser.php";</script>';
    }
} else {
    echo '<script>alert("No se encontro el documento a eliminar"); window.location.href = "adminuser.php";</script>';
}
?>