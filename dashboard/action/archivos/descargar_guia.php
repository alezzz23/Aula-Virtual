<?php
include "../../bd.php";
require_once "../config.php";

// Obtener el nombre del archivo desde la URL
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Buscar el archivo en la base de datos
$sql = "SELECT * FROM guia WHERE id = '$id'";
$resultado = mysqli_query($con, $sql);

if (mysqli_num_rows($resultado) == 1) {
    $fila = mysqli_fetch_assoc($resultado);
    $archivo = $fila['archivo'];
    $ruta_archivo = "../../files/planes/" . $archivo;

    // Verificar que el archivo exista en el servidor
    if (file_exists($ruta_archivo)) {
        // Enviar el archivo al navegador
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $archivo . '"');
        readfile($ruta_archivo);
    } else {
        echo "El archivo no existe en el servidor.";
    }
} else {
    echo "El archivo no se encontró en la base de datos.";
}