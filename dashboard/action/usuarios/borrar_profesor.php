<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Obtener el id de la tabla 'materias'
$consulta = "SELECT * FROM materias WHERE profesor = '$id'";
$result = mysqli_query($con, $consulta);
$row = mysqli_fetch_assoc($result);
$idMa = $row['id'];

// Definir las consultas para eliminar datos de las tablas
$queries = [
    "DELETE FROM user_sessions WHERE userId='$id'",
    "DELETE FROM reportes WHERE usuario='$id'",
    "DELETE FROM prof_guia WHERE id='$id'",
    "DELETE FROM usuarios WHERE id='$id'",
];

// Ejecutar todas las consultas
foreach ($queries as $query) {
    if (!mysqli_query($con, $query)) {
        echo "<script languaje='JavaScript'>
            alert('Error al borrar los datos: " . mysqli_error($con) . "');
            location.assign('../../profesores.php');
            </script>";
        exit();
    }
}

// Redirigir si todo se borra correctamente
header("Location:../../profesores.php");

?>
