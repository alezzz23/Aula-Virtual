<?php
include ('../../bd.php');
require_once "../config.php";

$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Obtener el rol del usuario que se va a eliminar
$sqlRol = "SELECT idRol FROM usuarios WHERE id = '$id' LIMIT 1";
$queryRol = mysqli_query($con, $sqlRol);
$rolData = mysqli_fetch_array($queryRol);
$idRol = $rolData['idRol'];

if ($idRol == 4 || $idRol == 5) {
    // Proceder con la eliminación sin consultar cuántos hay
    $queries = [
        "DELETE FROM user_sessions WHERE userId='$id'",
        "DELETE FROM reportes WHERE usuario='$id'",
        "DELETE FROM usuarios WHERE id='$id'",
    ];

    // Ejecutar las consultas
    foreach ($queries as $query) {
        $result = mysqli_query($con, $query);
        if (!$result) {
            echo "Error al ejecutar la consulta: " . mysqli_error($con);
            exit;
        }
    }

    // Redirigir después de la eliminación
    header("Location:../../usuarios.php");
} elseif ($idRol == 1) {
    // Verificar cuántos administradores hay en la base de datos
    $sql = "SELECT COUNT(*) AS total_admins FROM usuarios WHERE idRol = 1";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);
    $total_admins = $row['total_admins'];

    if ($total_admins > 1) {
        // Si hay más de un administrador, proceder con la eliminación
        $queries = [
            "DELETE FROM user_sessions WHERE userId='$id'",
            "DELETE FROM reportes WHERE usuario='$id'",
            "DELETE FROM usuarios WHERE id='$id'",
        ];

        // Ejecutar las consultas
        foreach ($queries as $query) {
            $result = mysqli_query($con, $query);
            if (!$result) {
                echo "Error al ejecutar la consulta: " . mysqli_error($con);
                exit;
            }
        }

        // Redirigir después de la eliminación
        header("Location:../../usuarios.php");
    } else {
        // Si solo queda un administrador, no permitir la eliminación
        echo '
        <script type="text/javascript">
            alert("No se puede eliminar el último Administrador");
            window.location = "../../usuarios.php";
        </script>
        ';
    }
} else {
    // Si el rol no es coordinador, evaluador ni administrador, muestra un mensaje de alerta
    echo '
    <script type="text/javascript">
        alert("Solo se pueden eliminar usuarios con rol de Coordinador, Evaluador o Administrador");
        window.location = "../../usuarios.php";
    </script>
    ';
}
?>
