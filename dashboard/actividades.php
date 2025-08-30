<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT materias.id, materias.materia, cursos.seccion AS curso FROM materias 
JOIN cursos ON cursos.id = materias.curso
WHERE materias.id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$data = mysqli_fetch_array($query);
?>

    <link rel="stylesheet" href="css/style.php">

    <?php if ($rol == 1 || $rol == 2) { ?>
    
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <?php if ($rol == 2) { ?>
    <a class="navbar-brand ms-auto" style="color: #fff;" href="docentes.php"><i class="fas fa-arrow-left"></i></a> 
    <?php } elseif ($rol == 1) { ?>
    <a class="navbar-brand ms-auto" style="color: #fff;" href="materias.php"><i class="fas fa-arrow-left"></i></a>
    <?php } ?>
    <a class="navbar-brand mx-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['curso']; ?></a>
    <a class="navbar-brand ml-auto" style="color: #fff;" href="ver_tareas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Ver Tareas</a>
    </div>
</nav>
<br><br>

        <h4 style="color: <?php echo $color_principal; ?>;">Enviar plan de evaluación</h4>
        <div class="card">
        <form name="plan" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
            <label for="archivo" class="form-label" >Enviar Imagen:</label>
                <input class="form-control" type="file" name="img" id="img">
            </div>    
                <input class="btn btn-primary" type="submit" value="Enviar">
                <button type="reset" class="btn btn-danger">Cancelar</button>
        </form>

        <?php
        if (isset($_FILES['img'])) {
            $idMa = $id;
            $nombreImg = $_FILES['img']['name'];
            $ruta = $_FILES['img']['tmp_name'];
            $destino = "files/planes/" . $nombreImg;
            if (copy($ruta, $destino)) {
                $sql = "INSERT INTO plan (nombre, ruta, idMa) VALUES ('$nombreImg', '$destino', '$idMa')";
                $res = mysqli_query($con, $sql);
                if ($res) {
                    echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
                }
            }
        }
        ?>

        <?php
        // Mostrar las imágenes adjuntas a la tarea
        $sql = "SELECT * FROM plan WHERE idMa='$id'";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Imagen</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><img src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" alt=""></td>
                        <td>
                        <a href="action/imagenes/borrar_plan.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger mb-2 mt-2">
                            <i class="bi bi-trash"></i> Borrar</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        </div>
    </div>
    <br>

    <h4 style="color: <?php echo $color_principal; ?>;">Enviar Guia</h4>
    <div class="card">
    <form name="pdf" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="archivo" class="form-label" >Archivo (WORD & PDF):</label>
                <input type="text" autocomplete="off" name="desp" id="desp" placeholder="Descripción" class="form-control" required>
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
            $descripcion = $_POST['desp'];

            // Definir la carpeta de destino
            $carpeta_destino = "files/planes/";

            // Obtener el nombre y la extensión del archivo
            $nombre_archivo = basename($_FILES["archivo"]["name"]);
            $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));

            // Validar la extensión del archivo
            if ($extension == "pdf" || $extension == "doc" || $extension == "docx") {
                // Mover el archivo a la carpeta de destino
                if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $carpeta_destino . $nombre_archivo)) {
                    // Insertar la información del archivo en la base de datos
                    $sql = "INSERT INTO guia (descripcion, archivo, idMa) VALUES ('$descripcion','$nombre_archivo', '$idMa')";
                    $resultado = mysqli_query($con, $sql);
                    if ($resultado) {
                        echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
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
                        <th>Descripción</th>
                        <th>Archivo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, "SELECT * FROM guia WHERE idMa='$id'");
                    while ($data = mysqli_fetch_assoc($result)) :
                    ?>
                        <tr>
                            <td><?php echo $data['descripcion']; ?></td>
                            <td><?php echo $data['archivo']; ?></td>
                            <td>
                                <a href="action/archivos/borrar_guia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Borrar</a>
                                <a href="action/archivos/descargar_guia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                                    <i class="bi bi-download"></i> Descargar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        </div>
        <br>

        <h4 style="color: <?php echo $color_principal; ?>;">Enviar Clase</h4>
        <div class="card">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Seleccionar Video</label>
            <input type="text" autocomplete="off" class="form-control" placeholder="Descripción" id="descrip" name="descrip" required>
            <input type="file" class="form-control" id="video" name="video" required>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="reset" class="btn btn-danger">Cancelar</button>
    </form>

    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["video"])) {
    extract($_POST);
    $estund = $_POST['descrip'];
    $idMa = $id;
    $nombre = $_FILES["video"]["name"];
    $tipo = $_FILES["video"]["type"];
    $ruta_temporal = $_FILES["video"]["tmp_name"];
    $ruta_destino = "files/planes/" . basename($nombre);

    // Mover el archivo al servidor
    if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
        // Insertar los datos en la base de datos
        $sql = "INSERT INTO clases (nombre, tipo, ruta, descripcion, idMa) VALUES ('$nombre', '$tipo', '$ruta_destino', '$estund', '$idMa')";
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
        $sql = "SELECT * FROM clases WHERE idMa='$id'";
        $query = mysqli_query($con, $sql);
        ?>

              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Descripción</th>
                    <th scope="col">Video</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['descripcion']; ?></td>
                        <td><video src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" controls></td>
                        <td>
                        <a href="action/videos/borrar_clase.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Borrar</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
                </table>
                </div>
                </div>
                <br>

        <h4 style="color: <?php echo $color_principal; ?>;">Enviar URL</h4>
        <div class="card">
        <form name="url" method="POST" action="">
            <div class="mb-3">
                <label for="url" class="form-label">URL:</label>
                <input type="text" autocomplete="off" name="des" id="des" placeholder="Descripción" class="form-control" required>
                <input type="text" autocomplete="off" name="url" id="url" placeholder="Pegar URL" class="form-control" required>
            </div>
            <button type="submit" name="enlace" class="btn btn-primary">Enviar</button>
            <button type="reset" class="btn btn-danger">Cancelar</button>
        </form>

        <?php
    if (isset($_POST['enlace'])) {
        $idMa = $id;
        $des = $_POST['des'];
        $url = $_POST['url'];

        $insertar = "INSERT INTO enlace (url, descripcion, idMa) VALUES ('$url', '$des', '$idMa')";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
        }
    }
    ?>

              <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th scope="col">Pagina</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, "SELECT * FROM enlace WHERE idMa='$id'");
                    while ($data = mysqli_fetch_assoc($result)) :
                    ?>
                        <tr>
                            <td><a href="<?php echo $data['url']; ?>"><?php echo $data['descripcion']; ?></a></td>
                            <td><a href="action/enlaces/borrar_enlace.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Borrar</a>
                <a href="modificar_enlace.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                    <i class="bi bi-trash"></i> Modificar</a>
                </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            </div> 


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
