<?php
require_once "../config.php";
include('../../bd.php');

$id = $_POST['id'];
$estado = $_POST['estado'];

$sql = "UPDATE usuarios SET estado = ? WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "si", $estado, $id);
mysqli_stmt_execute($stmt);

if(mysqli_stmt_affected_rows($stmt) > 0) {
    echo "Estado actualizado correctamente";
} else {
    echo "Error al actualizar el estado";
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>