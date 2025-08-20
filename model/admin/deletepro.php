<?php
session_start();
require_once '../../config/database.php';

$db = new Database();
$con = $db->conectar();
?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = $con->prepare("DELETE FROM productos WHERE id = '$id'");
    $resultado = $sql->execute();

    if ($resultado) {
        echo '<script>alert("Producto eliminado correctamente"); window.location.href = "adminpro.php";</script>';
    } else {
        echo '<script>alert("no se pudo eliminar el producto"); window.location.href = "adminpro.php";</script>';
    }
} else {
    echo '<script>alert("no se encontro el id a eliminar"); window.location.href = "adminpro.php";</script>';
}
?>
