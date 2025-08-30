<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
include('bd.php');
// Verificar si el estudiante tiene permiso para ver sus notas
$userId = $_SESSION["s_userId"];
$sqlPermiso = "SELECT ver_notas FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso = mysqli_query($con, $sqlPermiso);
$permisoData = mysqli_fetch_array($queryPermiso);
$vernotas = $permisoData['ver_notas'];
?>

<?php if ($vernotas) { ?>

<?php
include('bd.php');
$userId = $_SESSION["s_userId"];
$sql = "SELECT notas.lapso, notas.total, notas.adicionales, materias.materia, usuarios.usuario AS alumno, cursos.seccion AS curso, cursos.id AS curso_id
FROM notas 
JOIN usuarios ON notas.alumno = usuarios.id 
JOIN cursos ON notas.curso = cursos.id
JOIN materias ON notas.idMa = materias.id
WHERE notas.curso = usuarios.seccion AND notas.alumno = '$userId'"; 
$query = mysqli_query($con, $sql);

if (!$query) {
    die('Query failed: ' . mysqli_error($con));
}

$data = mysqli_fetch_array($query);

if (!$data) {
    die('No hay Notas.');
}
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $data['curso']; ?></a>
    </div>
</nav>

<h1>Notas</h1>

<?php
$sqln = "SELECT notas.lapso, notas.total, notas.adicionales, materias.materia
        FROM notas  
        JOIN materias ON notas.idMa = materias.id
        JOIN usuarios ON notas.alumno = usuarios.id
        WHERE notas.curso = usuarios.seccion AND notas.alumno = '$userId'
        ORDER BY materias.materia, notas.lapso";
$quer = mysqli_query($con, $sqln);

if (mysqli_num_rows($quer) == 0) {
    echo "<h3>No hay notas para este alumno.</h3>";
} else {
    // Arrays para guardar notas por lapso y por materia
    $notas_lapsos = [
        '1er Lapso' => [],
        '2do Lapso' => [],
        '3er Lapso' => []
    ];

    $notas_materias = [];

    while ($row = mysqli_fetch_array($quer)) {
        // Sumar los puntos adicionales solo a la nota del lapso
        $nota_con_adicionales = $row['total'] + $row['adicionales'];

        // Guardar las notas en el array correspondiente al lapso y a la materia
        $notas_lapsos[$row['lapso']][] = $nota_con_adicionales;
        $notas_materias[$row['materia']][] = [
            'lapso' => $row['lapso'],
            'nota' => $nota_con_adicionales,
            'adicionales' => $row['adicionales'] // Guardar los puntos adicionales
        ];
    }

    // Calcular los promedios por lapso
    $promedios_lapsos = [];
    foreach ($notas_lapsos as $lapso => $notas) {
        if (count($notas) > 0) {
            $promedios_lapsos[$lapso] = array_sum($notas) / count($notas);
        } else {
            $promedios_lapsos[$lapso] = null; // Indica que no hay notas para este lapso
        }
    }

    // Calcular los promedios por materia
    $promedios_materias = [];
    foreach ($notas_materias as $materia => $notas) {
        $suma_notas = [
            '1er Lapso' => 0,
            '2do Lapso' => 0,
            '3er Lapso' => 0
        ];
        $count = [
            '1er Lapso' => 0,
            '2do Lapso' => 0,
            '3er Lapso' => 0
        ];
        foreach ($notas as $nota) {
            $suma_notas[$nota['lapso']] += $nota['nota'];
            $count[$nota['lapso']]++;
        }
        $promedios_materias[$materia] = [
            '1er Lapso' => $count['1er Lapso'] > 0 ? $suma_notas['1er Lapso'] / $count['1er Lapso'] : null,
            '2do Lapso' => $count['2do Lapso'] > 0 ? $suma_notas['2do Lapso'] / $count['2do Lapso'] : null,
            '3er Lapso' => $count['3er Lapso'] > 0 ? $suma_notas['3er Lapso'] / $count['3er Lapso'] : null,
        ];
    }

    // Calcular el promedio general de todas las notas
    $todas_notas = [];
    foreach ($notas_materias as $notas) {
        foreach ($notas as $nota) {
            $todas_notas[] = $nota['nota'];
        }
    }
    $promedio_general = count($todas_notas) > 0 ? array_sum($todas_notas) / count($todas_notas) : null;
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Materia</th>
                <th scope="col">Adicionales</th>
                <th scope="col">1er Lapso</th>
                <th scope="col">2do Lapso</th>
                <th scope="col">3er Lapso</th>
                <th scope="col">Promedio Materia</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($notas_materias as $materia => $notas) { ?>
            <tr>
                <td><?php echo $materia; ?></td>
                <td>
                    <?php
                    // Mostrar los puntos adicionales por lapso
                    $adicionales_por_lapso = [];
                    foreach ($notas as $nota) {
                        $adicionales_por_lapso[$nota['lapso']] = $nota['adicionales'];
                    }
                    echo "1er: " . ($adicionales_por_lapso['1er Lapso'] ?? '0') . "<br>";
                    echo "2do: " . ($adicionales_por_lapso['2do Lapso'] ?? '0') . "<br>";
                    echo "3er: " . ($adicionales_por_lapso['3er Lapso'] ?? '0');
                    ?>
                </td>
                <td><?php echo $promedios_materias[$materia]['1er Lapso'] !== null ? number_format($promedios_materias[$materia]['1er Lapso']) : '-'; ?></td>
                <td><?php echo $promedios_materias[$materia]['2do Lapso'] !== null ? number_format($promedios_materias[$materia]['2do Lapso']) : '-'; ?></td>
                <td><?php echo $promedios_materias[$materia]['3er Lapso'] !== null ? number_format($promedios_materias[$materia]['3er Lapso']) : '-'; ?></td>
                <td><?php echo number_format(array_sum(array_filter($promedios_materias[$materia])) / count(array_filter($promedios_materias[$materia])), 2); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <h3>Promedios por lapso</h3>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">1er Lapso</th>
                <th scope="col">2do Lapso</th>
                <th scope="col">3er Lapso</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $promedios_lapsos['1er Lapso'] !== null ? number_format($promedios_lapsos['1er Lapso'], 2) : '-'; ?></td>
                <td><?php echo $promedios_lapsos['2do Lapso'] !== null ? number_format($promedios_lapsos['2do Lapso'], 2) : '-'; ?></td>
                <td><?php echo $promedios_lapsos['3er Lapso'] !== null ? number_format($promedios_lapsos['3er Lapso'], 2) : '-'; ?></td>
            </tr>
        </tbody>
    </table>

    <h3>Promedio general: <?php echo $promedio_general !== null ? number_format($promedio_general, 2) : '-'; ?></h3>
</div>

<?php
} // Cierre de else
?>

<?php
// Código de asistencia
$sql = "SELECT asistencia.id, asistencia.asistencia, asistencia.comentario, asistencia.fecha, materias.materia
FROM asistencia
JOIN usuarios ON asistencia.usuario_id = usuarios.id 
JOIN materias ON asistencia.materia_id = materias.id
WHERE usuarios.seccion = asistencia.curso_id AND asistencia.usuario_id = '$userId'
ORDER BY asistencia.fecha DESC";
$query = mysqli_query($con, $sql);
if (!$query) {
    die('Query failed: ' . mysqli_error($con));
}
$total_asistencias = 0;
$total_ausencias = 0;

// Inicializar contadores
$contadores_asistencias = [];
$contadores_ausencias = [];
while ($row = mysqli_fetch_assoc($query)) {
    $materia = $row['materia'];
    $asistencia = $row['asistencia'];

    if (!isset($contadores_asistencias[$materia])) {
        $contadores_asistencias[$materia] = 0;
    }
    if (!isset($contadores_ausencias[$materia])) {
        $contadores_ausencias[$materia] = 0;
    }

    if ($asistencia == 1) {
        $contadores_asistencias[$materia]++;
        $total_asistencias++; // Incrementar el total de asistencias
    } else {
        $contadores_ausencias[$materia]++;
        $total_ausencias++; // Incrementar el total de ausencias
    }
}
?>

<h1>Asistencias</h1>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Materia</th>
                <th scope="col">Asistencias</th>
                <th scope="col">Ausencias</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($contadores_asistencias as $materia => $asistencias) { ?>
            <tr>
                <td><?php echo $materia; ?></td>
                <td><?php echo $asistencias; ?></td>
                <td><?php echo $contadores_ausencias[$materia]; ?></td>
            </tr>
        <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th scope="col">Total</th>
                <th scope="col"><?php echo $total_asistencias; ?></th>
                <th scope="col"><?php echo $total_ausencias; ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php } else { echo "<h1>No tienes permiso de ingresar a este apartado</h1>";
echo "<h3>En nombre de Dios te ordeno a salir de aquí >:( </h3>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>