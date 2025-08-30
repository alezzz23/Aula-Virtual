<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 5) { ?>

<?php
include('bd.php');
$userId = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Obtener información básica del alumno
$sql_alumno = "SELECT namefull, cedula, seccion, estado FROM usuarios WHERE id = '$userId'";
$query_alumno = mysqli_query($con, $sql_alumno);
$data_alumno = mysqli_fetch_assoc($query_alumno);
$estado_alumno = $data_alumno['estado'];
$nombre_alumno = $data_alumno['namefull'];
$cedula_alumno = $data_alumno['cedula'];
$curso_actual = $data_alumno['seccion'];

// Obtener todos los cursos en los que ha estado el alumno con sus periodos
$sql_cursos = "SELECT DISTINCT cursos.id, cursos.seccion, 
               periodo_clases.fecha_inicio, periodo_clases.fecha_final
               FROM notas 
               JOIN cursos ON notas.curso = cursos.id
               JOIN periodo_clases ON notas.periodo = periodo_clases.id
               WHERE notas.alumno = '$userId'
               ORDER BY periodo_clases.fecha_inicio";
$query_cursos = mysqli_query($con, $sql_cursos);
$cursos_alumno = mysqli_fetch_all($query_cursos, MYSQLI_ASSOC);

// Obtener todas las notas del alumno en todos los cursos
$sql_notas = "SELECT notas.lapso, notas.total, notas.adicionales, 
              materias.materia, periodo_clases.fecha_inicio, 
              periodo_clases.fecha_final, cursos.seccion AS curso,
              cursos.id AS curso_id
              FROM notas 
              JOIN periodo_clases ON notas.periodo = periodo_clases.id
              JOIN materias ON notas.idMa = materias.id
              JOIN cursos ON notas.curso = cursos.id
              WHERE notas.alumno = '$userId'
              ORDER BY periodo_clases.fecha_inicio, cursos.seccion, materias.materia, notas.lapso";
$query_notas = mysqli_query($con, $sql_notas);

if (!$query_notas) {
    die('Query failed: ' . mysqli_error($con));
}

if (mysqli_num_rows($query_notas) == 0) {
    die('No hay Notas para este alumno.');
}

// Organizar las notas por curso y materia
$notas_por_curso = [];
$periodos_por_curso = []; // Nuevo array para almacenar periodos por curso

while ($row = mysqli_fetch_assoc($query_notas)) {
    $curso_id = $row['curso_id'];
    $curso = $row['curso'];
    $f_inicio = $row['fecha_inicio'];
    $f_final = $row['fecha_final'];
    $materia = $row['materia'];
    $lapso = $row['lapso'];
    $nota_con_adicionales = $row['total'] + $row['adicionales'];
    
    // Almacenar periodo para este curso
    if (!isset($periodos_por_curso[$curso_id])) {
        $periodos_por_curso[$curso_id] = [
            'f_inicio' => $f_inicio,
            'f_final' => $f_final
        ];
    }
    
    if (!isset($notas_por_curso[$curso_id])) {
        $notas_por_curso[$curso_id] = [
            'nombre' => $curso,
            'materias' => []
        ];
    }
    
    if (!isset($notas_por_curso[$curso_id]['materias'][$materia])) {
        $notas_por_curso[$curso_id]['materias'][$materia] = [
            '1er Lapso' => null,
            '2do Lapso' => null,
            '3er Lapso' => null,
            'adicionales' => [
                '1er Lapso' => 0,
                '2do Lapso' => 0,
                '3er Lapso' => 0
            ]
        ];
    }
    
    $notas_por_curso[$curso_id]['materias'][$materia][$lapso] = $nota_con_adicionales;
    $notas_por_curso[$curso_id]['materias'][$materia]['adicionales'][$lapso] = $row['adicionales'];
}

// Calcular promedios por materia y por curso
foreach ($notas_por_curso as $curso_id => $curso_data) {
    $notas_por_curso[$curso_id]['promedios'] = [
        '1er Lapso' => [],
        '2do Lapso' => [],
        '3er Lapso' => []
    ];
    
    foreach ($curso_data['materias'] as $materia => $notas) {
        // Calcular promedio por materia
        $notas_validas = array_filter([$notas['1er Lapso'], $notas['2do Lapso'], $notas['3er Lapso']], function($n) {
            return $n !== null;
        });
        
        $notas_por_curso[$curso_id]['materias'][$materia]['promedio'] = count($notas_validas) > 0 ? 
            array_sum($notas_validas) / count($notas_validas) : null;
        
        // Agregar notas para calcular promedios por curso
        if ($notas['1er Lapso'] !== null) {
            $notas_por_curso[$curso_id]['promedios']['1er Lapso'][] = $notas['1er Lapso'];
        }
        if ($notas['2do Lapso'] !== null) {
            $notas_por_curso[$curso_id]['promedios']['2do Lapso'][] = $notas['2do Lapso'];
        }
        if ($notas['3er Lapso'] !== null) {
            $notas_por_curso[$curso_id]['promedios']['3er Lapso'][] = $notas['3er Lapso'];
        }
    }
    
    // Calcular promedios por curso
    foreach ($notas_por_curso[$curso_id]['promedios'] as $lapso => $notas) {
        $notas_por_curso[$curso_id]['promedios'][$lapso] = count($notas) > 0 ? 
            array_sum($notas) / count($notas) : null;
    }
}

// Obtener todas las asistencias del alumno en todos los cursos
$sql_asistencias = "SELECT asistencia.asistencia, materias.materia, cursos.id AS curso_id, cursos.seccion AS curso
                    FROM asistencia
                    JOIN materias ON asistencia.materia_id = materias.id
                    JOIN cursos ON asistencia.curso_id = cursos.id
                    WHERE asistencia.usuario_id = '$userId'
                    ORDER BY cursos.seccion, materias.materia";
$query_asistencias = mysqli_query($con, $sql_asistencias);

// Organizar asistencias por curso y materia
$asistencias_por_curso = [];
while ($row = mysqli_fetch_assoc($query_asistencias)) {
    $curso_id = $row['curso_id'];
    $curso = $row['curso'];
    $materia = $row['materia'];
    
    if (!isset($asistencias_por_curso[$curso_id])) {
        $asistencias_por_curso[$curso_id] = [
            'nombre' => $curso,
            'materias' => []
        ];
    }
    
    if (!isset($asistencias_por_curso[$curso_id]['materias'][$materia])) {
        $asistencias_por_curso[$curso_id]['materias'][$materia] = [
            'asistencias' => 0,
            'ausencias' => 0
        ];
    }
    
    if ($row['asistencia'] == 1) {
        $asistencias_por_curso[$curso_id]['materias'][$materia]['asistencias']++;
    } else {
        $asistencias_por_curso[$curso_id]['materias'][$materia]['ausencias']++;
    }
}

// Calcular totales de asistencias por curso
foreach ($asistencias_por_curso as $curso_id => $curso_data) {
    $asistencias_por_curso[$curso_id]['totales'] = [
        'asistencias' => 0,
        'ausencias' => 0
    ];
    
    foreach ($curso_data['materias'] as $materia => $datos) {
        $asistencias_por_curso[$curso_id]['totales']['asistencias'] += $datos['asistencias'];
        $asistencias_por_curso[$curso_id]['totales']['ausencias'] += $datos['ausencias'];
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="registro.php?estado=<?php echo $estado_alumno?>"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $nombre_alumno . ' - ' . $cedula_alumno; ?></a>
        <a class="btn btn-danger" href="action/reportes/reporte_academico.php?id=<?php echo urlencode(encrypt($userId, ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Reporte</a>
    </div>
</nav>

<h1>Historial Académico Completo</h1>

<!-- Pestañas para navegar entre cursos -->
<ul class="nav nav-tabs" id="cursoTabs" role="tablist">
    <?php foreach ($cursos_alumno as $index => $curso): 
        $curso_id = $curso['id'];
        $periodo_curso = isset($periodos_por_curso[$curso_id]) ? 
                         $periodos_por_curso[$curso_id]['f_inicio'] . ' - ' . $periodos_por_curso[$curso_id]['f_final'] : 
                         'Periodo no definido';
    ?>
    <li class="nav-item">
        <a class="nav-link <?php echo $index === 0 ? 'active' : ''; ?>" 
           id="curso-<?php echo $curso_id; ?>-tab" 
           data-toggle="tab" 
           href="#curso-<?php echo $curso_id; ?>" 
           role="tab">
            <?php echo $curso['seccion']; ?> 
            (<?php echo $periodo_curso; ?>)
            <?php echo $curso['seccion'] == $curso_actual ? '(Actual)' : ''; ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>

<div class="tab-content" id="cursoTabsContent">
    <?php foreach ($cursos_alumno as $index => $curso_data): 
        $curso_id = $curso_data['id'];
        $curso_nombre = $curso_data['seccion'];
        $periodo_curso = isset($periodos_por_curso[$curso_id]) ? 
                         $periodos_por_curso[$curso_id]['f_inicio'] . ' - ' . $periodos_por_curso[$curso_id]['f_final'] : 
                         'Periodo no definido';
    ?>
    <div class="tab-pane fade <?php echo $index === 0 ? 'show active' : ''; ?>" 
         id="curso-<?php echo $curso_id; ?>" 
         role="tabpanel">

        <h2>Curso: <?php echo $curso_nombre . ' (' . $periodo_curso . ')'; ?></h2>

        <h3>Notas</h3>
        <?php if (isset($notas_por_curso[$curso_id])): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>1er Lapso</th>
                        <th>2do Lapso</th>
                        <th>3er Lapso</th>
                        <th>Promedio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notas_por_curso[$curso_id]['materias'] as $materia => $notas): ?>
                    <tr>
                        <td><?php echo $materia; ?></td>
                        
                        <td><?php echo $notas['1er Lapso'] !== null ? number_format($notas['1er Lapso'], 2) : '-'; ?></td>
                        <td><?php echo $notas['2do Lapso'] !== null ? number_format($notas['2do Lapso'], 2) : '-'; ?></td>
                        <td><?php echo $notas['3er Lapso'] !== null ? number_format($notas['3er Lapso'], 2) : '-'; ?></td>
                        <td><?php echo $notas['promedio'] !== null ? number_format($notas['promedio'], 2) : '-'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="1">Promedios</th>
                        <th><?php echo $notas_por_curso[$curso_id]['promedios']['1er Lapso'] !== null ? number_format($notas_por_curso[$curso_id]['promedios']['1er Lapso'], 2) : '-'; ?></th>
                        <th><?php echo $notas_por_curso[$curso_id]['promedios']['2do Lapso'] !== null ? number_format($notas_por_curso[$curso_id]['promedios']['2do Lapso'], 2) : '-'; ?></th>
                        <th><?php echo $notas_por_curso[$curso_id]['promedios']['3er Lapso'] !== null ? number_format($notas_por_curso[$curso_id]['promedios']['3er Lapso'], 2) : '-'; ?></th>
                        <th>
                            <?php 
                            $promedios_curso = array_filter($notas_por_curso[$curso_id]['promedios']);
                            echo count($promedios_curso) > 0 ? number_format(array_sum($promedios_curso) / count($promedios_curso), 2) : '-';
                            ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <p>No hay notas registradas para este curso.</p>
        <?php endif; ?>
        
        <h3>Asistencias</h3>
        <?php if (isset($asistencias_por_curso[$curso_id])): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Asistencias</th>
                        <th>Ausencias</th>
                        <th>% Asistencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($asistencias_por_curso[$curso_id]['materias'] as $materia => $datos): 
                        $total = $datos['asistencias'] + $datos['ausencias'];
                        $porcentaje = $total > 0 ? ($datos['asistencias'] / $total) * 100 : 0;
                    ?>
                    <tr>
                        <td><?php echo $materia; ?></td>
                        <td><?php echo $datos['asistencias']; ?></td>
                        <td><?php echo $datos['ausencias']; ?></td>
                        <td><?php echo number_format($porcentaje, 2); ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Totales</th>
                        <th><?php echo $asistencias_por_curso[$curso_id]['totales']['asistencias']; ?></th>
                        <th><?php echo $asistencias_por_curso[$curso_id]['totales']['ausencias']; ?></th>
                        <th>
                            <?php 
                            $total_asist = $asistencias_por_curso[$curso_id]['totales']['asistencias'];
                            $total_aus = $asistencias_por_curso[$curso_id]['totales']['ausencias'];
                            $total = $total_asist + $total_aus;
                            echo $total > 0 ? number_format(($total_asist / $total) * 100, 2) . '%' : '0%';
                            ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <p>No hay registros de asistencia para este curso.</p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<?php } else { 
    echo "<h1>No tienes permiso de ingresar a este apartado</h1>";
    echo "<h3>En nombre de Dios te ordeno a salir de aquí >:( </h3>"; 
}?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>