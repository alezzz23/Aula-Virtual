<?php
require_once "../config.php";
include('../../bd.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $materia_id = $_POST['materia_id'];
    $curso_id = $_POST['curso_id'];
    $registro = $_POST['registro']; // número de cuántos registros se van a guardar en un día
    $fecha_actual = date('Y-m-d'); // obtener la fecha actual

    foreach ($_POST['usuarios'] as $usuario_id) {
        if (isset($_POST["asistencia_$usuario_id"])) {
            $asistencia = $_POST["asistencia_$usuario_id"];

            // Eliminar registros existentes que coincidan con la fecha y el número de registro
            $sql_delete = "DELETE FROM asistencia WHERE usuario_id='$usuario_id' AND materia_id='$materia_id' AND curso_id='$curso_id' AND DATE(fecha) = '$fecha_actual' AND registro='$registro'";
            mysqli_query($con, $sql_delete);

            // Insertar el nuevo registro de asistencia
            $sql_insert = "INSERT INTO asistencia (usuario_id, materia_id, curso_id, registro, asistencia, fecha) VALUES ('$usuario_id', '$materia_id', '$curso_id', '$registro', '$asistencia', NOW())";
            if (!mysqli_query($con, $sql_insert)) {
                echo "Error al guardar la asistencia de $usuario_id: " . mysqli_error($con);
            }
        }
    }

    $id = urlencode(encrypt($materia_id, ENCRYPTION_KEY, ENCRYPTION_METHOD));
    mysqli_close($con);
    header("Location:../../asistencia.php?id=".$id);
}
?>
