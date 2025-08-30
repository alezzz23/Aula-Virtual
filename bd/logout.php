<?php
session_start();
include_once 'conexion.php';

$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Establecer un límite de tiempo para la sesión
$tiempo_limite = 30 * 60; // minutos por segundos

// Verificar si la sesión ha expirado
if (isset($_SESSION['ultimo_acceso']) && (time() - $_SESSION['ultimo_acceso']) > $tiempo_limite) {
    // La sesión ha expirado, registrar la fecha y hora de salida
    if (isset($_SESSION["s_userId"])) {
        $userId = $_SESSION["s_userId"];
        $logout_time = date("Y-m-d H:i:s");
        $consulta_update = "UPDATE user_sessions SET logout_time='$logout_time' WHERE userId='$userId' AND logout_time IS NULL ORDER BY login_time DESC LIMIT 1";
        $resultado_update = $conexion->prepare($consulta_update);
        $resultado_update->execute();
    }

    // Destruir la sesión
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit();
} else {
    // Actualizar el tiempo del último acceso
    $_SESSION['ultimo_acceso'] = time();
}

// Si el usuario cierra sesión manualmente
if (isset($_GET['logout'])) {
    if (isset($_SESSION["s_userId"])) {
        $userId = $_SESSION["s_userId"];
        $logout_time = date("Y-m-d H:i:s");
        $consulta_update = "UPDATE user_sessions SET logout_time='$logout_time' WHERE userId='$userId' AND logout_time IS NULL ORDER BY login_time DESC LIMIT 1";
        $resultado_update = $conexion->prepare($consulta_update);
        $resultado_update->execute();
    }

    // Destruir la sesión
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>