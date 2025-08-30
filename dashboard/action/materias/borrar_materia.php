<?php
include ('../../bd.php');
require_once "../config.php";

$id = $_GET['id'];

    $consulta = "DELETE FROM materias WHERE id = '$id' ";
    $resultado = mysqli_query($con, $consulta);

    if ($resultado) {
    header("Location:../../materias.php");
    } else {
        echo '
        <script type = "text/javascript">
            alert("Error al eliminar la Materia (Asegurese de eliminar todos los registros relacionados a esta materia)");
            window.location = "../../materias.php";
        </script>
    ';
    }

?>

