<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD); // Desencripta el ID
$usuario = $_SESSION["s_usuario"];
$rol = $_SESSION["s_idRol"];
$drol = $_SESSION["s_rol_descripcion"];
$ql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$query = mysqli_query($con, $ql);
$datos = mysqli_fetch_array($query);
$idusu = $datos['id'];
$sql = "SELECT materias.materia, usuarios.usuario AS profesor, usuarios.correo AS correo, cursos.seccion AS curso FROM materias 
JOIN usuarios ON materias.profesor = usuarios.id 
JOIN cursos ON cursos.id = materias.curso
WHERE materias.id='$id' LIMIT 1";
$que = mysqli_query($con, $sql);
$data = mysqli_fetch_array($que);
$correo = $data['correo'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <?php if ($rol == 1) { ?>
        <a class="navbar-brand ms-auto" style="color: #fff;" href="materias.php"><i class="fas fa-arrow-left"></i></a>
        <?php } elseif ($rol == 2) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="docentes.php"><i class="fas fa-arrow-left"></i></a>
            <?php } elseif ($rol == 3) { ?>
                <a class="navbar-brand ms-auto" style="color: #fff;" href="evaluacion.php"><i class="fas fa-arrow-left"></i></a>
                <?php } elseif ($rol == 4) { ?>
                    <a class="navbar-brand ms-auto" style="color: #fff;" href="asistencias_materias.php"><i class="fas fa-arrow-left"></i></a>
                    <?php } elseif ($rol == 5) { ?>
                        <a class="navbar-brand ms-auto" style="color: #fff;" href="notas_materias.php"><i class="fas fa-arrow-left"></i></a>
                <?php } ?>
    <h2 style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['profesor']; ?></h2>
    <h2 style="color: #fff;"><?php echo $data['curso']; ?></h2>
    </div>
</nav>

<div class="container">
<h1>Enviar Comentarios</h1>
<form action="" method="post">
    <div class="table-responsive">
        <center><textarea id="comentario" name="comentario" placeholder="Comentario..." rows="5" required></textarea></center>
    </div>
    
    <center>
        <button type="reset" class="btn btn-secondary">Cancelar</button>
        <button type="submit" class="btn btn-primary" name="enviar">Enviar</button>
    </center>
</form>

<?php if ($rol == 1) { ?>
<form action="" method="post">
    <center><button type="submit" class="btn btn-danger" name="borrar">Borrar Chat</button></center>
</form>
<?php } ?>

<?php
if (isset($_POST['borrar'])) {
    $insertar = "DELETE FROM `reportes` WHERE idMa='$id'";
    $ejecutar = mysqli_query($con, $insertar);
    if ($ejecutar == true) {
        echo "<center><strong><h4>¡CHAT BORRADO!<br></strong></h4></center>";
    }
}

if (isset($_POST['enviar'])) {
    $comentario = $_POST['comentario'];
    $insertar = "INSERT INTO reportes (usuario, comentario, idMa, rol) VALUES ('$idusu','$comentario','$id','$drol')";
    $ejecutar = mysqli_query($con, $insertar);
    if ($ejecutar == true) {
        echo "<center><strong><h4>¡COMENTARIO ENVIADO!<br></strong></h4></center>";
    }
}
?>

<h1>Chat</h1>

<!-- Botón de Actualizar -->
<form action="" method="get">
    <input type="hidden" name="id" value="<?php echo encrypt($id, ENCRYPTION_KEY, ENCRYPTION_METHOD); ?>">
    <center><button type="submit" class="btn btn-info">Actualizar Chat</button></center>
</form>

<!-- Estilos CSS para los globos de texto -->
<style>
    .chat-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }

    .message {
        position: relative;
        margin-bottom: 20px;
        padding: 10px 15px;
        border-radius: 10px;
        background-color: #f1f1f1;
        max-width: 70%;
        word-wrap: break-word;
    }

    .message strong {
        display: block;
        margin-bottom: 5px;
        font-size: 0.9em;
        color: #333;
    }

    .message .text {
        font-size: 1em;
        color: #555;
    }

    .message.right {
        margin-left: auto;
        background-color: #00558d;
        color: #fff;
    }

    .message.right .text {
        color: #fff;
    }

    .message.right strong {
        color: #fff;
    }

    .message.left {
        margin-right: auto;
        background-color:rgb(190, 190, 190);
        color: #000;
    }

    .message.left .text {
        color: #000;
    }

    .message.left strong {
        color: #000;
    }
</style>

<!-- Contenedor del chat -->
<div class="chat-container">
<?php
$sql = "SELECT reportes.fecha, reportes.rol, reportes.comentario, usuarios.usuario FROM reportes 
JOIN usuarios ON reportes.usuario = usuarios.id WHERE idMa='$id' ORDER BY fecha ASC";
$query = mysqli_query($con, $sql);
while ($data = mysqli_fetch_array($query)) {
    // Determina si el mensaje es del usuario actual
    $messageClass = ($data['usuario'] == $usuario) ? 'right' : 'left';
    ?>
    <div class="message <?php echo $messageClass; ?>">
        <strong>[<?php echo $data['fecha']; ?>] (<?php echo $data['rol']; ?>) <?php echo $data['usuario']; ?>:</strong>
        <div class="text"><?php echo $data['comentario']; ?></div>
    </div>
    <?php
}
?>
</div>

</div>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>