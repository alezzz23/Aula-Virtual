<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if($rol == 1){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>

<div class="container">

<?php
if (isset($_GET['disable_id'])) {
    $id = decrypt($_GET['disable_id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    
    // Deshabilitamos el curso
    $disable = "UPDATE cursos SET estado = 0 WHERE id = '$id'";
    $ejecutar = mysqli_query($con, $disable);
    
    // Si se deshabilitó el curso correctamente, deshabilitamos las materias relacionadas
    if ($ejecutar) {
        $disable_materias = "UPDATE materias SET estado = 0 WHERE curso = '$id'";
        mysqli_query($con, $disable_materias);
        
        echo "<script>setTimeout(function(){ window.location.href = '".$_SERVER['PHP_SELF']."'; }, 1500);</script>";
    }
}
?>

<div class="col-md-4 mb-3">
    <h3>Añadir Cursos</h3>
    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" name="curso" maxlength="100" placeholder="1er Año A" required>
            <input type="reset" class="btn btn-secondary" value="Cancelar">
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="cursos">
                Registrar Curso
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    <?php
    if (isset($_POST['cursos'])) {
        $curso = $_POST['curso'];

        $verificar = "SELECT * FROM cursos WHERE seccion = '$curso'";
        $resultado_verificar = mysqli_query($con, $verificar);
        
        if (mysqli_num_rows($resultado_verificar) > 0) {
            echo "<div class='alert alert-danger'>¡El Curso ya existe!</div>";
        } else {
            $insertar = "INSERT INTO cursos (seccion, estado) VALUES ('$curso', 1)";
            $ejecutar = mysqli_query($con, $insertar);
            if ($ejecutar == true) {
                echo "<div class='alert alert-success'>¡Inserción exitosa!</div>";
            }
        }
    }
    ?>
</div>
</div>

<?php
$sql = ("SELECT COUNT(*) AS total FROM cursos WHERE estado = 1");
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<h1>Cursos Activos (<?php echo $row['total']?>)</h1>

<?php
$sql = "SELECT * FROM cursos WHERE estado = 1 ORDER BY seccion ASC";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">Secciones</th>
            <th scope="col">Acción</th>
        </tr>
    </thead>
    <tbody id="tablaCursos">
        <?php while ($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?php echo $data['seccion']; ?></td>
            <td>
                <a href="?disable_id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger mb-2" onclick="return confirm('¿Estás seguro de deshabilitar este curso? También se deshabilitarán las materias asociadas.')">
                    <i class="bi bi-x-circle"></i> Deshabilitar
                </a>
                <a href="modificar_curso.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success mb-2">
                    <i class="bi bi-pencil"></i> Modificar
                </a>
                <a href="curso_alumnos.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning mb-2">
                    <i class="bi bi-people"></i> Estudiantes
                </a>
                <a href="notas_cursos.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-dark mb-2">
                    <i class="bi bi-journal-text"></i> Notas
                </a>
                <a href="asistencia_cursos.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-primary mb-2">
                    <i class="bi bi-calendar-check"></i> Asistencias
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaCursos tr');

        rows.forEach(function(row) {
            var seccion = row.cells[0].innerText.toLowerCase();

            if (seccion.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>

<?php } else { 
    echo "<div class='alert alert-danger text-center'><h1>Acceso no autorizado</h1>
          <h4>No tienes permisos para acceder a esta sección</h4></div>"; 
}?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>