<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

    <?php if ($rol == 1 || $rol == 2) { ?>

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT materias.id, materias.materia, cursos.seccion AS curso FROM materias 
JOIN cursos ON cursos.id = materias.curso
WHERE materias.id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$data = mysqli_fetch_array($query);
?>
    
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="actividades.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a>
    <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['curso']; ?></a>
    </div>
</nav>

    <div class="card">
        <h4 style="color: <?php echo $color_principal; ?>;">Archivos PDF/Word</h4>
        
        <div class="mb-3">
            <label for="buscarPDF" class="form-label">Buscar PDF/Word:</label>
            <input type="text" class="form-control" id="buscarPDF" placeholder="Buscar...">
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Fecha</th>
                        <th>Archivo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaPDF">
                    <?php
                    $result = mysqli_query($con, "SELECT tarea.id, tarea.fecha, tarea.archivo, usuarios.namefull AS alumno FROM tarea 
                    LEFT JOIN usuarios ON tarea.descripcion = usuarios.id WHERE tarea.idMa='$id' AND usuarios.estado = 'Activo'
                    ORDER BY tarea.fecha DESC");
                    while ($data = mysqli_fetch_assoc($result)) :
                    ?>
                        <tr>
                            <td><?php echo $data['alumno']; ?></td>
                            <td><?php echo $data['fecha']; ?></td>
                            <td><?php echo $data['archivo']; ?></td>
                            <td>
                                <a href="action/archivos/borrar_archivop.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Borrar
                                </a>
                                <a href="action/archivos/descargar_archivo.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                                    <i class="bi bi-download"></i> Descargar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h4 style="color: <?php echo $color_principal; ?>;">Imágenes</h4>

        <div class="mb-3">
            <label for="buscarImg" class="form-label">Buscar Imagen:</label>
            <input type="text" class="form-control" id="buscarImg" placeholder="Buscar...">
        </div>

        <?php
        $sql = "SELECT tareaimg.id, tareaimg.fecha, tareaimg.ruta, usuarios.namefull AS alumno FROM tareaimg 
        LEFT JOIN usuarios ON tareaimg.descripcion = usuarios.id WHERE tareaimg.idMa='$id' AND usuarios.estado = 'Activo'
        ORDER BY tareaimg.fecha DESC";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Fecha</th>
                        <th>Imagen</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tablaImg">
                    <?php while ($data = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><?php echo $data['alumno']; ?></td>
                            <td><?php echo $data['fecha']; ?></td>
                            <td><img src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" alt=""></td>
                            <td>
                                <a href="action/imagenes/borrar_tareap.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger mb-2 mt-2">
                                    <i class="bi bi-trash"></i> Borrar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h4 style="color: <?php echo $color_principal; ?>;">Videos</h4>
        
        <div class="mb-3">
            <label for="buscarVideo" class="form-label">Buscar Video:</label>
            <input type="text" class="form-control" id="buscarVideo" placeholder="Buscar...">
        </div>
        
        <?php
        $sql = "SELECT videos.id, videos.fecha_subida, videos.ruta, usuarios.namefull AS alumno FROM videos 
        LEFT JOIN usuarios ON videos.descripcion = usuarios.id WHERE videos.idMa='$id' AND usuarios.estado = 'Activo'
        ORDER BY videos.fecha_subida DESC";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Fecha</th>
                        <th>Video</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tablaVideo">
                    <?php while ($data = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><?php echo $data['alumno']; ?></td>
                            <td><?php echo $data['fecha_subida']; ?></td>
                            <td><video src="<?php echo $data['ruta']; ?>" height="800px" width="700px" class="img-fluid" controls></td>
                            <td>
                                <a href="action/videos/borrar_videop.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Borrar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<script>
    document.getElementById('buscarPDF').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaPDF tr');
        rows.forEach(function(row) {
            var alumno = row.cells[0].innerText.toLowerCase();
            var archivo = row.cells[2].innerText.toLowerCase();
            if (alumno.includes(value) || archivo.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    document.getElementById('buscarImg').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaImg tr');
        rows.forEach(function(row) {
            var alumno = row.cells[0].innerText.toLowerCase();
            if (alumno.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    document.getElementById('buscarVideo').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaVideo tr');
        rows.forEach(function(row) {
            var alumno = row.cells[0].innerText.toLowerCase();
            if (alumno.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
