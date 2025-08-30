<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

    $sql = "SELECT * FROM enlace WHERE id='$id'";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $idMa = $data['idMa'];

    $consulta = "DELETE FROM enlace WHERE id = '$id'";
    $resultado = mysqli_query($con, $consulta);
    

    if ($resultado) {
        $idc = urlencode(encrypt($idMa, ENCRYPTION_KEY, ENCRYPTION_METHOD)); 
    header("Location:../../actividades.php?id=".$idc);
    } else {
        echo '
        <script type = "text/javascript">
            alert("Error");
            window.location = "../../index.php";
        </script>
    ';
    }

?>