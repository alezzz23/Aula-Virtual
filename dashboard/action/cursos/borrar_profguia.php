<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

    $sql = "SELECT * FROM prof_guia WHERE id='$id'";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $idp = $data['usuario'];

    $consulta = "DELETE FROM prof_guia WHERE id = '$id'";
    $resultado = mysqli_query($con, $consulta);
    

    if ($resultado) {
        $idc = urlencode(encrypt($idp, ENCRYPTION_KEY, ENCRYPTION_METHOD)); 
    header("Location:../../modificar_profesor.php?id=".$idc);
    } else {
        echo '
        <script type = "text/javascript">
            alert("Error");
            window.location = "../../index.php";
        </script>
    ';
    }

?>