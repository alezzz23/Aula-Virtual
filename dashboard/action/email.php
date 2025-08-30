<?php
// Importar las clases de PHPMailer al espacio de nombres global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Cargar el autoloader de Composer
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

// Verificar si la solicitud es POST y los campos están definidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['correo']) && isset($_POST['usuario'])) {
        $email = $_POST['correo'];
        $usuario = $_POST['usuario'];
    } else {
        die("Error: Los campos 'correo' y 'usuario' son obligatorios.");
    }
} else {
    die("Error: Se esperaba una solicitud POST.");
}

// Crear una instancia; pasar `true` habilita excepciones
$mail = new PHPMailer(true);

try {
    // Configuración del servidor SMTP
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Habilitar depuración (desactivar en producción)
    $mail->isSMTP(); // Usar SMTP para enviar el correo
    $mail->Host       = 'smtp.gmail.com'; // Servidor SMTP de Gmail
    $mail->SMTPAuth   = true; // Habilitar autenticación SMTP
    $mail->Username   = 'aulavirtualmaxon@gmail.com'; // Tu dirección de correo electrónico
    $mail->Password   = 'pxid pngs ocnm ufjf'; // Contraseña de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Habilitar cifrado SSL
    $mail->Port       = 465; // Puerto TCP para SSL

    // Destinatarios
    $mail->setFrom('aulavirtualmaxon@gmail.com', 'Aula Virtual'); // Remitente
    $mail->addAddress($email); // Destinatario

    // Contenido del correo
    $mail->isHTML(true); // Formato del correo en HTML
    $mail->Subject = 'Colegio Madre Emilia'; // Asunto del correo
    $mail->Body    = "
        <h1>Bienvenido al aula virtual</h1>
        <p>Hola <strong>$usuario</strong>,</p>
        <p>Gracias por registrarte en nuestra plataforma.</p>
        <p>¡Esperamos que disfrutes de tu experiencia!</p>
    ";

    // Enviar el correo
    $mail->send();
    echo 'Correo enviado correctamente';
} catch (Exception $e) {
    echo "El correo no pudo ser enviado. Error: " . $e->getMessage();
}
