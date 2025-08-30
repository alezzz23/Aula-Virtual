<?php
include('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

$sql = "DELETE FROM user_sessions WHERE userId != $id";
if (mysqli_query($con, $sql)) {
    header("Location:../../entradas.php");
} else {
    echo "Error al eliminar los registros: " . mysqli_error($con);
}

mysqli_close($con);
?>
