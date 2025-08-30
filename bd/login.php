<?php
session_start();
include_once 'conexion.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Recepción de los datos enviados mediante POST desde el JS   
$usuario = (isset($_POST['usuario'])) ? $_POST['usuario'] : '';
$password = (isset($_POST['password'])) ? $_POST['password'] : '';

// Consulta para obtener el usuario y su contraseña hash
$consulta = "SELECT usuarios.id AS userId, usuarios.idRol AS idRol, roles.descripcion AS rol, usuarios.password 
             FROM usuarios 
             JOIN roles ON usuarios.idRol = roles.id 
             WHERE usuario = :usuario";
$resultado = $conexion->prepare($consulta);
$resultado->bindParam(':usuario', $usuario, PDO::PARAM_STR);
$resultado->execute();

if ($resultado->rowCount() >= 1) {
    $data = $resultado->fetch(PDO::FETCH_ASSOC); // Obtener la fila del usuario

    // Verificar la contraseña usando password_verify
    if (password_verify($password, $data['password'])) {
        // Contraseña válida
        $_SESSION["s_usuario"] = $usuario;
        $_SESSION["s_userId"] = $data["userId"];
        $_SESSION["s_idRol"] = $data["idRol"];
        $_SESSION["s_rol_descripcion"] = $data["rol"];

        // Registrar la fecha y hora de entrada y el rol del usuario
        $userId = $data["userId"];
        $userRole = $data["rol"];
        $login_time = date("Y-m-d H:i:s");

        $consulta_insert = "INSERT INTO user_sessions (userId, userRole, login_time) VALUES (:userId, :userRole, :login_time)";
        $resultado_insert = $conexion->prepare($consulta_insert);
        $resultado_insert->bindParam(':userId', $userId, PDO::PARAM_INT);
        $resultado_insert->bindParam(':userRole', $userRole, PDO::PARAM_STR);
        $resultado_insert->bindParam(':login_time', $login_time, PDO::PARAM_STR);
        $resultado_insert->execute();

        // Enviar datos de sesión en formato JSON
        print json_encode($data);
    } else {
        // Contraseña incorrecta
        $_SESSION["s_usuario"] = null;
        print json_encode(null);
    }
} else {
    // Usuario no encontrado
    $_SESSION["s_usuario"] = null;
    print json_encode(null);
}

$conexion = null;
?>