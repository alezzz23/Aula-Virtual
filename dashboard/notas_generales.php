<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<!-- Estilos adicionales para los promedios -->
<style>
    .promedio-container {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        margin-top: 20px;
        text-align: center;
    }
    .promedio-title {
        font-size: 1.5em;
        font-weight: bold;
        color: #333;
    }
    .promedio-value {
        font-size: 1.25em;
        color: #007bff;
    }
</style>

<?php if ($rol == 1 || $rol == 2 || $rol == 5) { ?>

<?php
    include('bd.php');
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    $sql = "SELECT materias.id, materias.materia, materias.curso, cursos.seccion FROM materias 
    JOIN cursos ON cursos.id = materias.curso
    WHERE materias.id='$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);
    $curso = $row['curso'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="notas.php?id=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand mx-auto" style="color: #fff;">
            <h2><?php echo $row['materia']; ?>: <?php echo $row['seccion']; ?></h2>
        </a>
    </div>
    <div class="col-md-2">
        <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
    </div>
    <button class="btn btn-info" onclick="restaurarColumnas()">Restaurar Columnas</button>
</nav>
<div class="container"></div>

<?php
    $sql = "SELECT usuarios.namefull AS estudiante, 
                   COALESCE(SUM(CASE WHEN notas.lapso = '1er Lapso' AND notas.total IS NOT NULL THEN notas.total ELSE NULL END), '-') AS primerLapso,
                   COALESCE(SUM(CASE WHEN notas.lapso = '2do Lapso' AND notas.total IS NOT NULL THEN notas.total ELSE NULL END), '-') AS segundoLapso,
                   COALESCE(SUM(CASE WHEN notas.lapso = '3er Lapso' AND notas.total IS NOT NULL THEN notas.total ELSE NULL END), '-') AS tercerLapso,
                   COUNT(CASE WHEN notas.lapso = '1er Lapso' AND notas.total IS NOT NULL THEN 1 END) AS count_primerLapso,
                   COUNT(CASE WHEN notas.lapso = '2do Lapso' AND notas.total IS NOT NULL THEN 1 END) AS count_segundoLapso,
                   COUNT(CASE WHEN notas.lapso = '3er Lapso' AND notas.total IS NOT NULL THEN 1 END) AS count_tercerLapso,
                   COALESCE(SUM(notas.total) / NULLIF(COUNT(CASE WHEN notas.lapso IN ('1er Lapso', '2do Lapso', '3er Lapso') AND notas.total IS NOT NULL THEN 1 END), 0), '-') AS promedio
            FROM notas
            JOIN usuarios ON notas.alumno = usuarios.id 
            WHERE usuarios.seccion = notas.curso AND notas.idMa='$id' AND usuarios.estado = 'Activo'
            GROUP BY usuarios.namefull";
    $query = mysqli_query($con, $sql);

    // Variables para los promedios generales
    $totalAlumnos = 0;
    $totalPromedios = 0;
    $totalPrimerLapso = 0;
    $totalSegundoLapso = 0;
    $totalTercerLapso = 0;
    $countPrimerLapso = 0;
    $countSegundoLapso = 0;
    $countTercerLapso = 0;
?>

<h1>Notas Generales</h1>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(0)"> Estudiante</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(1)"> 1er Lapso</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(2)"> 2do Lapso</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(3)"> 3er Lapso</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(4)"> Promedio</th>
            </tr>
        </thead>
        <tbody id="tablaAlumnos">
            <?php while ($data = mysqli_fetch_array($query)) { 
                // Solo contar y sumar si las notas no son '-'
                if ($data['primerLapso'] != '-') {
                    $totalPrimerLapso += $data['primerLapso'];
                    $countPrimerLapso++;
                }
                if ($data['segundoLapso'] != '-') {
                    $totalSegundoLapso += $data['segundoLapso'];
                    $countSegundoLapso++;
                }
                if ($data['tercerLapso'] != '-') {
                    $totalTercerLapso += $data['tercerLapso'];
                    $countTercerLapso++;
                }
                if ($data['promedio'] != '-') {
                    $totalPromedios += $data['promedio'];
                    $totalAlumnos++;
                }
            ?>
                <tr>
                    <td><?php echo $data['estudiante']; ?></td>
                    <td><?php echo ($data['primerLapso'] != '-') ? $data['primerLapso'] : '-'; ?></td>
                    <td><?php echo ($data['segundoLapso'] != '-') ? $data['segundoLapso'] : '-'; ?></td>
                    <td><?php echo ($data['tercerLapso'] != '-') ? $data['tercerLapso'] : '-'; ?></td>
                    <td><?php echo ($data['promedio'] != '-') ? number_format($data['promedio'], 2) : '-'; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
    // Calcular promedios generales
    $promedioGeneral = ($totalAlumnos > 0) ? ($totalPromedios / $totalAlumnos) : 0;
    $promedioPrimerLapso = ($countPrimerLapso > 0) ? ($totalPrimerLapso / $countPrimerLapso) : 0;
    $promedioSegundoLapso = ($countSegundoLapso > 0) ? ($totalSegundoLapso / $countSegundoLapso) : 0;
    $promedioTercerLapso = ($countTercerLapso > 0) ? ($totalTercerLapso / $countTercerLapso) : 0;
?>

    <h3>Promedios Generales del Curso</h3>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>1er Lapso</th>
                <th>2do Lapso</th>
                <th>3er Lapso</th>
                <th>Promedio General</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo number_format($promedioPrimerLapso, 2); ?></td>
                <td><?php echo number_format($promedioSegundoLapso, 2); ?></td>
                <td><?php echo number_format($promedioTercerLapso, 2); ?></td>
                <td><?php echo number_format($promedioGeneral, 2); ?></td>
            </tr>
        </tbody>
    </table>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaAlumnos tr');
        rows.forEach(function(row) {
            var cells = row.querySelectorAll('td');
            var match = false;
            cells.forEach(function(cell) {
                if (cell.textContent.toLowerCase().includes(value)) {
                    match = true;
                }
            });
            if (match) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    function toggleColumn(columnIndex) {
        var table = document.querySelector('table');
        var rows = table.rows;
        for (var i = 0; i < rows.length; i++) {
            var cells = rows[i].cells;
            if (cells.length > columnIndex) {
                var cell = cells[columnIndex];
                if (cell.style.display === 'none') {
                    cell.style.display = '';
                } else {
                    cell.style.display = 'none';
                }
            }
        }
    }

    function restaurarColumnas() {
        var table = document.querySelector('table');
        var rows = table.rows;
        for (var i = 0; i < rows.length; i++) {
            var cells = rows[i].cells;
            for (var j = 0; j < cells.length; j++) {
                cells[j].style.display = '';
            }
        }
    }
</script>

<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>