<?php
include('../../bd.php');

if (isset($_POST['ids'])) {
    $ids = json_decode($_POST['ids']);
    $ids = implode(',', array_map('intval', $ids));

    $sql = "DELETE FROM notas WHERE id IN ($ids)";
    $ejecutar = mysqli_query($con, $sql);

    if ($ejecutar) {
        echo "Notas borradas exitosamente.";
    } else {
        echo "Error al borrar las notas.";
    }
}
?>
