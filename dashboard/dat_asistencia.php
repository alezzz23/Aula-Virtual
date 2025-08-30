<?php 
require_once "vistas/parte_superior.php";
require_once "css/style.php";
require_once "action/config.php";

if ($rol == 1 || $rol == 2 || $rol == 4) { 
    include('bd.php');
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['comentario'])) {
            $comentario = $_POST['comentario'];
            $asistenciaId = $_POST['asistencia_id'];
            $updateSql = "UPDATE asistencia SET comentario='$comentario' WHERE id='$asistenciaId'";
            mysqli_query($con, $updateSql);
        } elseif (isset($_POST['borrar_registro'])) {
            $registro = $_POST['borrar_registro'];
            $deleteSql = "DELETE FROM asistencia WHERE materia_id='$id' AND registro='$registro'";
            mysqli_query($con, $deleteSql);
        } elseif (isset($_POST['borrar_todos'])) {
            $deleteAllSql = "DELETE FROM asistencia WHERE materia_id='$id'";
            mysqli_query($con, $deleteAllSql);
        }
    }

    $hoy = date("Y-m-d"); // Obtener la fecha de hoy
    $sql = "SELECT asistencia.registro, asistencia.id, asistencia.fecha, asistencia.comentario, asistencia.asistencia, usuarios.namefull 
    FROM asistencia
    JOIN usuarios ON usuarios.id = asistencia.usuario_id
    WHERE asistencia.materia_id = '$id' AND DATE(asistencia.fecha) = '$hoy'
    ORDER BY asistencia.registro, usuarios.namefull ASC";
    $quer = mysqli_query($con, $sql);
    $sql = "SELECT materias.id, materias.materia, materias.curso, cursos.seccion FROM materias 
    JOIN cursos ON cursos.id = materias.curso
    WHERE materias.id='$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);

    $asistencia_por_registro = [];

    while ($data = mysqli_fetch_array($quer)) {
        if (!isset($asistencia_por_registro[$data['registro']])) {
            $asistencia_por_registro[$data['registro']] = [
                'asistentes' => 0,
                'ausentes' => 0,
                'detalles' => []
            ];
        }

        if ($data['asistencia'] == 1) {
            $asistencia_por_registro[$data['registro']]['asistentes']++;
        } else {
            $asistencia_por_registro[$data['registro']]['ausentes']++;
        }

        $asistencia_por_registro[$data['registro']]['detalles'][] = $data;
    }
?>

<link href="css/style.php" rel="stylesheet">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="asistencia.php?id=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a> 
    </div>
    <?php if ($rol == 1 || $rol == 4) { ?>
    <form method="POST" class="d-inline">
        <input type="hidden" name="borrar_todos" value="1">
        <button type="submit" class="btn btn-danger">Borrar Todas las Asistencias</button>
    </form>
    <?php } ?>
    <div class="col-md-2">
        <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
    </div>
</nav>

<h1><?php echo $row['materia']; ?>: <?php echo $row['seccion']; ?></h1>

<?php foreach ($asistencia_por_registro as $registro => $data) { ?>
    <h2>Registro: <?php echo $registro; ?></h2>
    <?php if ($rol == 1 || $rol == 4) { ?>
    <form method="POST" class="d-inline">
        <input type="hidden" name="borrar_registro" value="<?php echo $registro; ?>">
        <button type="submit" class="btn btn-danger">Borrar Este Registro</button>
    </form>
    <?php } ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Estudiante</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Observaciones</th>
                    <th scope="col">Fecha</th>
                </tr>
            </thead>
            <tbody id="tablaAlumnos">
                <?php
                $index = 1;
                foreach ($data['detalles'] as $detalle) { ?>
                    <tr>
                        <td><?php echo $index++; ?></td>
                        <td><?php echo $detalle['namefull']; ?></td>
                        <td><?php echo $detalle['asistencia'] == 1 ? 'Asistente' : 'Ausente'; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="asistencia_id" value="<?php echo $detalle['id']; ?>">
                                <textarea name="comentario"><?php echo $detalle['comentario']; ?></textarea>
                                <input class="btn btn-primary" type="submit" value="Guardar">
                            </form>
                        </td>
                        <td><?php echo $detalle['fecha']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div>
        <h3>Total Asistentes: <?php echo $data['asistentes']; ?></h3>
        <h3>Total Ausentes: <?php echo $data['ausentes']; ?></h3>
    </div>
<?php } ?>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaAlumnos tr');

        rows.forEach(function(row) {
            var alumno = row.cells[0].innerText.toLowerCase();
            var estado = row.cells[1].innerText.toLowerCase();
            var fecha = row.cells[3].innerText.toLowerCase();

            if (alumno.includes(value) || estado.includes(value) || fecha.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<?php 
} else { 
    echo "<h1>No eres Administrador, Coordinador o Profesor</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; 
}
require_once "vistas/parte_inferior.php";
?>
