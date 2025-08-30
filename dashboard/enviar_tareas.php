<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

    <link rel="stylesheet" href="css/style.php">

<body>

<?php
include('bd.php');
// Verificar si el estudiante tiene permiso para enviar tareas
$userId = $_SESSION["s_userId"];
    $sqlPermiso = "SELECT enviar_tareas FROM usuarios WHERE id = '$userId' LIMIT 1";
    $queryPermiso = mysqli_query($con, $sqlPermiso);
    $permisoData = mysqli_fetch_array($queryPermiso);
    $puedeEnviarTareas = $permisoData['enviar_tareas'];
    ?>

<?php if ($puedeEnviarTareas) { ?>

    <?php
    $alumno = $_SESSION["s_usuario"];
    $sq = "SELECT * FROM usuarios WHERE usuario = '$alumno'";
    $quer = mysqli_query($con, $sq);
    $dat = mysqli_fetch_array($quer);
    $idAl = $dat['id'];
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    $sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor FROM materias
    JOIN usuarios ON materias.profesor = usuarios.id WHERE materias.id = '$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="tareas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a>
    <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['profesor']; ?></a>
    </div>
</nav>
<br><br>

        <h4 style="color: #005DC0;">Enviar (PDF/Word)</h4>
        <div class="card">
        <form name="pdf" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="archivo" class="form-label" >Archivo (WORD & PDF)</label>
                <input type="file" name="archivo" id="archivo" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" name="registrar">Enviar</button>
            <button type="reset" class="btn btn-danger">Cancelar</button>
        </form>

        <?php
        // Comprobar si se ha cargado un archivo
        if (isset($_FILES['archivo'])) {
            extract($_POST);
            $idMa = $id;

            // Definir la carpeta de destino
            $carpeta_destino = "files/tarea/";

            // Obtener el nombre y la extensión del archivo
            $nombre_archivo = basename($_FILES["archivo"]["name"]);
            $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));

            // Validar la extensión del archivo
            if ($extension == "pdf" || $extension == "doc" || $extension == "docx") {
                // Mover el archivo a la carpeta de destino
                if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $carpeta_destino . $nombre_archivo)) {
                    // Insertar la información del archivo en la base de datos
                    $sql = "INSERT INTO tarea (descripcion, archivo, idMa) VALUES ('$idAl','$nombre_archivo', '$idMa')";
                    $resultado = mysqli_query($con, $sql);
                    if ($resultado) {
                        echo "<center><strong><h4>¡Inserción exitosa!<br></strong></h4></center>";
                    }
                } else {
                    echo "<script>alert('Error al subir el archivo.');</script>";
                }
            } else {
                echo "<script>alert('Solo se permiten archivos PDF, DOC y DOCX.');</script>";
            }
        }
        ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Archivo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, "SELECT * FROM tarea WHERE idMa='$id' And descripcion='$idAl'");

                    while ($data = mysqli_fetch_assoc($result)) :
                    ?>
                        <tr>
                            <td><?php echo $data['fecha']; ?></td>
                            <td><?php echo $data['archivo']; ?></td>
                            <td><a href="action/archivos/borrar_archivo.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                    <i class="bi bi-download"></i> Borrar
                                </a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        </div>
        <br>

        

        <h4 style="color: #005DC0;">Enviar Imágenes</h4>
<div class="card">
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Seleccionar Imágenes</label>
            <input class="form-control" type="file" name="img[]" id="img" multiple required>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="reset" class="btn btn-danger">Cancelar</button>
    </form>

    <?php
    if (isset($_FILES['img'])) {
        $images = $_FILES['img'];
        for ($i = 0; $i < count($images['name']); $i++) {
            $nombreImg = $images['name'][$i];
            $ruta = $images['tmp_name'][$i];
            $destino = "files/tarea/" . $nombreImg;

            if (move_uploaded_file($ruta, $destino)) {
                $idMa = $id;
                $sql = "INSERT INTO tareaimg (descripcion, nombre, ruta, idMa) VALUES ('$idAl', '$nombreImg', '$destino', '$idMa')";
                $res = mysqli_query($con, $sql);
                if ($res == true) {
                    echo "<center><strong><h4>¡Inserción exitosa!<br></strong></h4></center>";
                }
            }
        }
    }
    ?>

    <?php
    // Mostrar las imágenes adjuntas a la tarea
    $sql = "SELECT * FROM tareaimg WHERE idMa='$id' And descripcion='$idAl'";
    $query = mysqli_query($con, $sql);
    ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['fecha']; ?></td>
                        <td><img src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" alt=""></td>
                        <td><a href="action/imagenes/borrar_tarea.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                <i class="bi bi-download"></i> Borrar
                            </a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<br>


       <h4 style="color: #005DC0;">Enviar Videos</h4>
       <div class="card">
       <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Seleccionar Video</label>
            <input type="file" class="form-control" id="video" name="video" required>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="reset" class="btn btn-danger">Cancelar</button>
        </form>

    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["video"])) {
    extract($_POST);
    $idMa = $id;
    $nombre = $_FILES["video"]["name"];
    $tipo = $_FILES["video"]["type"];
    $ruta_temporal = $_FILES["video"]["tmp_name"];
    $ruta_destino = "files/tarea/" . basename($nombre);

    // Mover el archivo al servidor
    if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
        // Insertar los datos en la base de datos
        $sql = "INSERT INTO videos (nombre, tipo, ruta, descripcion, idMa) VALUES ('$nombre', '$tipo', '$ruta_destino', '$idAl', '$idMa')";
        $resultado = $resultado = mysqli_query($con, $sql);

        if ($resultado = true) {
            echo "<center><strong><h4>¡Inserción exitosa!<br></strong></h4></center>";
        } else {
            echo "Error al subir el video: ";
        }
    } else {
        echo "Error al mover el archivo.";
    }
}
?>
   
   <?php
        // Mostrar los videos 
        $sql = "SELECT * FROM videos WHERE idMa='$id' And descripcion='$idAl'";
        $query = mysqli_query($con, $sql);
        ?>

               <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Video</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['fecha_subida']; ?></td>
                        <td><video src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" controls></td>
                        <td><a href="action/videos/borrar_video.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                    <i class="bi bi-download"></i> Borrar
                                </a></td>
                    </tr>
                <?php } ?>
            </tbody>
                </table>
                </div>
                </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php } else { echo "<h1>No tienes permiso de ingresar a este apartado</h1>";
echo "<h3>En nombre de Dios te ordeno a salir de aquí >:( </h3>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>