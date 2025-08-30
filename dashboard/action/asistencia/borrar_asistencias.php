<?php
require_once "../config.php"; // Ruta a tu archivo de configuración de la base de datos
include('../../bd.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ids = json_decode($_POST["ids"], true);
    if (!empty($ids)) {
        $idPlaceholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "DELETE FROM asistencia WHERE id IN ($idPlaceholders)";
        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, str_repeat('i', count($ids)), ...$ids);
            if (mysqli_stmt_execute($stmt)) {
                echo "Asistencias borradas exitosamente.";
            } else {
                echo "Error al borrar las asistencias: " . mysqli_error($con);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
mysqli_close($con);
?>
