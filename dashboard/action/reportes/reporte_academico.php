<?php
require_once('tcpdf/tcpdf.php');
require_once('../../bd.php');
require_once('../config.php');

// Obtener el ID del estudiante
$userId = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Obtener información básica del alumno (incluyendo fecha de nacimiento)
$sql_alumno = "SELECT namefull, cedula, seccion, estado, fecha_nacimiento FROM usuarios WHERE id = '$userId'";
$query_alumno = mysqli_query($con, $sql_alumno);
$data_alumno = mysqli_fetch_assoc($query_alumno);
$nombre_alumno = $data_alumno['namefull'];
$cedula_alumno = $data_alumno['cedula'];
$curso_actual = $data_alumno['seccion'];
$fecha_nacimiento = $data_alumno['fecha_nacimiento'];

// Formatear fecha de nacimiento
$fecha_nacimiento_formateada = !empty($fecha_nacimiento) ? date('d/m/Y', strtotime($fecha_nacimiento)) : 'No registrada';

// Obtener todos los cursos en los que ha estado el alumno
$sql_cursos = "SELECT DISTINCT cursos.id, cursos.seccion 
               FROM notas 
               JOIN cursos ON notas.curso = cursos.id
               WHERE notas.alumno = '$userId'
               ORDER BY cursos.seccion";
$query_cursos = mysqli_query($con, $sql_cursos);
$cursos_alumno = mysqli_fetch_all($query_cursos, MYSQLI_ASSOC);

// Obtener todas las notas del alumno en todos los cursos
$sql_notas = "SELECT notas.lapso, notas.total, notas.adicionales, materias.materia, cursos.seccion AS curso
              FROM notas 
              JOIN materias ON notas.idMa = materias.id
              JOIN cursos ON notas.curso = cursos.id
              WHERE notas.alumno = '$userId'
              ORDER BY cursos.seccion, materias.materia, notas.lapso";
$query_notas = mysqli_query($con, $sql_notas);

// Organizar las notas por curso y materia (incluyendo adicionales en el cálculo pero no mostrándolos)
$notas_por_curso = [];
while ($row = mysqli_fetch_assoc($query_notas)) {
    $curso = $row['curso'];
    $materia = $row['materia'];
    $lapso = $row['lapso'];
    $nota_con_adicionales = $row['total'] + $row['adicionales'];
    
    if (!isset($notas_por_curso[$curso])) {
        $notas_por_curso[$curso] = [];
    }
    
    if (!isset($notas_por_curso[$curso][$materia])) {
        $notas_por_curso[$curso][$materia] = [
            '1er Lapso' => null,
            '2do Lapso' => null,
            '3er Lapso' => null
        ];
    }
    
    $notas_por_curso[$curso][$materia][$lapso] = $nota_con_adicionales;
}

// Calcular promedios por materia y por curso
foreach ($notas_por_curso as $curso => $materias) {
    $notas_por_curso[$curso]['promedios'] = [
        '1er Lapso' => [],
        '2do Lapso' => [],
        '3er Lapso' => []
    ];
    
    foreach ($materias as $materia => $notas) {
        if ($materia == 'promedios') continue;
        
        // Calcular promedio por materia
        $notas_validas = array_filter([$notas['1er Lapso'], $notas['2do Lapso'], $notas['3er Lapso']], function($n) {
            return $n !== null;
        });
        
        $notas_por_curso[$curso][$materia]['promedio'] = count($notas_validas) > 0 ? 
            array_sum($notas_validas) / count($notas_validas) : null;
        
        // Agregar notas para calcular promedios por curso
        if ($notas['1er Lapso'] !== null) {
            $notas_por_curso[$curso]['promedios']['1er Lapso'][] = $notas['1er Lapso'];
        }
        if ($notas['2do Lapso'] !== null) {
            $notas_por_curso[$curso]['promedios']['2do Lapso'][] = $notas['2do Lapso'];
        }
        if ($notas['3er Lapso'] !== null) {
            $notas_por_curso[$curso]['promedios']['3er Lapso'][] = $notas['3er Lapso'];
        }
    }
    
    // Calcular promedios por curso
    foreach ($notas_por_curso[$curso]['promedios'] as $lapso => $notas) {
        $notas_por_curso[$curso]['promedios'][$lapso] = count($notas) > 0 ? 
            array_sum($notas) / count($notas) : null;
    }
}

// Crear nuevo documento PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Información del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Académico');
$pdf->SetTitle('Historial Académico - ' . $nombre_alumno);
$pdf->SetSubject('Historial Académico');
$pdf->SetKeywords('PDF, historial, académico, notas');

// Margenes
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Saltos de página automáticos
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Establecer fuente
$pdf->SetFont('helvetica', '', 10);

// Agregar página
$pdf->AddPage();

// Logo o encabezado
$pdf->Image('images/logo.png', 10, 10, 30, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

// Título
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 15, 'Historial Académico', 0, 1, 'C');
$pdf->Ln(5);

// Información del estudiante
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 0, 'Datos del Estudiante', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 0, 'Nombre: ' . $nombre_alumno, 0, 1);
$pdf->Cell(0, 0, 'Cédula: ' . $cedula_alumno, 0, 1);
$pdf->Cell(0, 0, 'Fecha de Nacimiento: ' . $fecha_nacimiento_formateada, 0, 1);
$pdf->Cell(0, 0, 'Curso Actual: ' . $curso_actual, 0, 1);
$pdf->Ln(10);

// Recorrer cada curso
foreach ($cursos_alumno as $curso_data) {
    $curso = $curso_data['seccion'];
    $curso_id = $curso_data['id'];
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 0, 'Curso: ' . $curso . ($curso == $curso_actual ? ' (Actual)' : ''), 0, 1);
    $pdf->Ln(5);
    
    // Tabla de Notas (sin mostrar los adicionales pero sí incluyéndolos en los cálculos)
    if (isset($notas_por_curso[$curso])) {
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->Cell(0, 0, 'Notas Académicas', 0, 1);
        $pdf->Ln(2);
        
        // Encabezado de la tabla (más simple sin columna de adicionales)
        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(80, 6, 'Materia', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, '1er Lapso', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, '2do Lapso', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, '3er Lapso', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, 'Promedio', 1, 1, 'C', 1);
        
        $pdf->SetFont('helvetica', '', 8);
        foreach ($notas_por_curso[$curso] as $materia => $notas) {
            if ($materia == 'promedios') continue;
            
            $pdf->Cell(80, 6, $materia, 1, 0, 'L');
            $pdf->Cell(25, 6, $notas['1er Lapso'] !== null ? number_format($notas['1er Lapso'], 2) : '-', 1, 0, 'C');
            $pdf->Cell(25, 6, $notas['2do Lapso'] !== null ? number_format($notas['2do Lapso'], 2) : '-', 1, 0, 'C');
            $pdf->Cell(25, 6, $notas['3er Lapso'] !== null ? number_format($notas['3er Lapso'], 2) : '-', 1, 0, 'C');
            $pdf->Cell(25, 6, $notas['promedio'] !== null ? number_format($notas['promedio'], 2) : '-', 1, 1, 'C');
        }
        
        // Promedios del curso
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(80, 6, 'Promedios del Curso', 1, 0, 'L', 1);
        $pdf->Cell(25, 6, $notas_por_curso[$curso]['promedios']['1er Lapso'] !== null ? number_format($notas_por_curso[$curso]['promedios']['1er Lapso'], 2) : '-', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, $notas_por_curso[$curso]['promedios']['2do Lapso'] !== null ? number_format($notas_por_curso[$curso]['promedios']['2do Lapso'], 2) : '-', 1, 0, 'C', 1);
        $pdf->Cell(25, 6, $notas_por_curso[$curso]['promedios']['3er Lapso'] !== null ? number_format($notas_por_curso[$curso]['promedios']['3er Lapso'], 2) : '-', 1, 0, 'C', 1);
        
        $promedios_curso = array_filter($notas_por_curso[$curso]['promedios']);
        $promedio_general = count($promedios_curso) > 0 ? array_sum($promedios_curso) / count($promedios_curso) : null;
        $pdf->Cell(25, 6, $promedio_general !== null ? number_format($promedio_general, 2) : '-', 1, 1, 'C', 1);
        
        $pdf->Ln(15);
    }
}

// Pie de página
$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 10, 'Documento generado el ' . date('d/m/Y'), 0, 0, 'C');

// Salida del PDF
$pdf->Output('historial_academico_' . $nombre_alumno . '.pdf', 'I');
?>