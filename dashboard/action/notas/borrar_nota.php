<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

$sql = "SELECT * FROM notas WHERE id='".$id."'";
        $query = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($query);
        $id_alumno = $row['alumno'];

        $sql = "SELECT * FROM usuarios WHERE id ='$id_alumno'";
        $query = mysqli_query($con, $sql);
        $dat = mysqli_fetch_array($query);

$idn = urlencode(encrypt($dat['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD));

$idMa = urlencode(encrypt($row['idMa'], ENCRYPTION_KEY, ENCRYPTION_METHOD));

$sql= "DELETE FROM notas WHERE id='".$id."'";
$resultado=mysqli_query($con,$sql);


if($resultado){
    header("Location:../../reg_notas.php?id=$idn&idMa=$idMa");
}else{
    echo "<script languaje='JavaScript'>
    alert('El alumno NO fue borrada correctamente');
    location.assign('../../index.php');
    </script>";

}

?>