<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
include('bd.php');
$rol = $_SESSION["s_idRol"];
$prof = $_SESSION["s_usuario"];
$sql2 = "SELECT * FROM usuarios WHERE usuario = '$prof'";
$quer = mysqli_query($con, $sql2);
$dat = mysqli_fetch_array($quer);
$idprof = $dat['id'];

// Obtener las materias del profesor
$sql = "SELECT materias.id, materias.materia, cursos.seccion AS curso 
        FROM materias 
        JOIN cursos ON cursos.id = materias.curso
        WHERE materias.profesor = '$idprof' AND materias.estado = 1 AND cursos.estado = 1
        ORDER BY curso, materia ASC";
$query = mysqli_query($con, $sql);

// Obtener las fechas de "Corte de Notas" y "Consejo de Profesores"
$sql_fechas = "SELECT informacion, fecha FROM fechas WHERE informacion IN ('Corte de Notas', 'Consejo de Profesores')";
$query_fechas = mysqli_query($con, $sql_fechas);
$fechas = [];
while ($fecha = mysqli_fetch_array($query_fechas)) {
    $fechas[$fecha['informacion']] = $fecha['fecha'];
}
?>

<?php if($rol == 2){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand mx-auto" style="color: #fff;"><h2>Aulas</h2></a>
    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#fechasModal">
        <i class="fas fa-calendar-alt"></i> Ver Fechas Importantes
    </button>
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>
<br>

<!-- Modal de Fechas Importantes -->
<div class="modal fade" id="fechasModal" tabindex="-1" aria-labelledby="fechasModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="fechasModalLabel">Fechas Importantes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>Corte de Notas:</strong>
                        <?php echo isset($fechas['Corte de Notas']) ? $fechas['Corte de Notas'] : 'No asignada'; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Consejo de Profesores:</strong>
                        <?php echo isset($fechas['Consejo de Profesores']) ? $fechas['Consejo de Profesores'] : 'No asignada'; ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de materias -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>Materia</th>
                <th>Sección</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="tablaMaterias">
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['materia']; ?></td>
                    <td><?php echo $data['curso']; ?></td>
                    <td>
                        <a href="actividades.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Entrar
                        </a>
                        <a href="report.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-light">
                            <i class="bi bi-pencil"></i> Chat
                        </a>
                        <a href="notas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-dark">
                            <i class="bi bi-pencil"></i> Notas
                        </a>
                        <a href="asistencia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Asistencia
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Scripts de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaMaterias tr');

        rows.forEach(function(row) {
            var materia = row.cells[0].innerText.toLowerCase();
            var seccion = row.cells[1].innerText.toLowerCase();

            if (materia.includes(value) || seccion.includes(value)) {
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
    echo "<h1>No eres Profesor</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; 
}?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>