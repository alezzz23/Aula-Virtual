<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

$sql = "SELECT * FROM eventos WHERE id='$id'";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $archivo = $data['archivo'];
    $ruta = "../../files/eventos/".$archivo;
    unlink($ruta); 

    $consulta = "DELETE FROM eventos WHERE id = '$id'";
    $resultado = mysqli_query($con, $consulta);
    
    if ($resultado) {
    header("Location:../../eventos.php");
    } else {
        echo '
        <script type = "text/javascript">
            alert("Error");
            window.location = "../../eventos.php";
        </script>
    ';
    }

?>