<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>

<!--INICIO del cont principal-->


    <link rel="stylesheet" href="css/style.php">
<body>

<?php
    include('bd.php');
    require_once "action/config.php"; 
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    $userId = $_SESSION["s_userId"]; // Asumiendo que el ID del usuario está almacenado en la sesión

    // Verificar si el estudiante tiene permiso para enviar tareas
    $sqlPermiso = "SELECT enviar_tareas FROM usuarios WHERE id = '$userId' LIMIT 1";
    $queryPermiso = mysqli_query($con, $sqlPermiso);
    $permisoData = mysqli_fetch_array($queryPermiso);
    $puedeEnviarTareas = $permisoData['enviar_tareas'];

    $sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor FROM materias
            JOIN usuarios ON materias.profesor = usuarios.id WHERE materias.id = '$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="evaluacion.php"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['profesor']; ?></a>
        <?php if ($puedeEnviarTareas) { ?>
            <a class="navbar-brand ml-auto" style="color: #fff;" href="enviar_tareas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Enviar Tareas</a>
        <?php } ?>
    </div>
</nav>

<h4 style="color: #005DC0;">Plan de evaluación</h4>
<div class="card">
    <?php
    $sql = "SELECT * FROM plan WHERE idMa='$id'";
    $query = mysqli_query($con, $sql);
    while ($data = mysqli_fetch_array($query)) { ?>
        <img src="<?php echo $data['ruta']; ?>" height="800px" width="900px" alt="Plan de evaluación">
    <?php } ?>
</div>

<br>

<h4 style="color: #005DC0;">Guias</h4>
<div class="card">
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
                            <a href="action/archivos/descargar_guia.php?id=<?php echo $data['id']; ?>" class="btn btn-success">
                                <i class="bi bi-download"></i> Descargar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<br>

<h4 style="color: #005DC0;">Clases</h4>
<div class="card">
    <?php
    // Mostrar los videos 
    $sql = "SELECT * FROM clases WHERE idMa='$id'";
    $query = mysqli_query($con, $sql);
    ?>

    <?php while ($data = mysqli_fetch_array($query)) { ?>
        <center><video src="<?php echo $data['ruta']; ?>" height="700px" width="800px" class="img-fluid" controls></center>
    <?php } ?>
</div>

<br>

<h4 style="color: #005DC0;">Paginas</h4>
<div class="card">
    <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Pagina</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM enlace WHERE idMa='$id'");
            while ($data = mysqli_fetch_assoc($result)) :
            ?>
                <tr>
                    <td><a href="<?php echo $data['url']; ?>"><?php echo $data['descripcion']; ?></a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
