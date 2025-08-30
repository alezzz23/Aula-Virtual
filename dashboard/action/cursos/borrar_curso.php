<?php
include ('../../bd.php');

$id = $_GET['id'];


    $consulta = "DELETE FROM cursos WHERE id = '$id' ";
    $resultado = mysqli_query($con, $consulta);

    if ($resultado) {
    header("Location:../../cursos.php");
    } else {
        echo '
        <script type = "text/javascript">
            alert("Error al borrar el Curso (Asegurese de eliminar los registros relacionados con este curso)");
            window.location = "../../cursos.php";
        </script>
    ';
    }

?>