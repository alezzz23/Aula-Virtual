<?php
require_once "../config.php";
include('../../bd.php');

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$hoy = date("Y-m-d"); // Obtener la fecha de hoy

$sql_delete = "DELETE FROM asistencia WHERE materia_id='$id' AND DATE(fecha) = '$hoy'";

if (mysqli_query($con, $sql_delete)) {
    $idc = urlencode(encrypt($id, ENCRYPTION_KEY, ENCRYPTION_METHOD));
    header("Location:../../dat_asistencia.php?id=".$idc);
} else {
    echo "Error: " . $sql_delete . "<br>" . mysqli_error($con);
}
?>

