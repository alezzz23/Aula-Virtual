<?php
include ('../../bd.php');
require_once "../config.php";

$id = $_GET['id'];

$sql1 = "SELECT * FROM usuarios WHERE id='$id'";
    $query = mysqli_query($con, $sql1);
    $data = mysqli_fetch_array($query);
    $estado = $data['estado'];

// Definir las consultas para eliminar datos del usuario
$queries = [
    "DELETE FROM user_sessions WHERE userId='$id'",
    "DELETE FROM notas WHERE alumno='$id'",
    "DELETE FROM reportes WHERE usuario='$id'",
    "DELETE FROM asistencia WHERE usuario_id='$id'",
    "DELETE FROM usuarios WHERE id='$id'",
];

// Ejecutar todas las consultas
foreach ($queries as $query) {
    if (!mysqli_query($con, $query)) {
        echo "<script languaje='JavaScript'>
            alert('Error al borrar los datos: " . mysqli_error($con) . "');
            location.assign('../../registro.php?estado=$estado');
            </script>";
        exit();
    }
}

// Redirigir si todo se borra correctamente
header("Location:../../registro.php?estado=$estado");

?>
