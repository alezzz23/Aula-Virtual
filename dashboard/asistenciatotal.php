<?php require_once "vistas/parte_superior.php"; ?>
<?php require_once "css/style.php"; ?>
<?php require_once "action/config.php"; ?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1 || $rol == 4) { ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="ges_asistencia.php"><i class="fas fa-arrow-left"></i></a>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="text-center mb-4"><i class="fas fa-clipboard-list"></i> Reporte de Asistencias Totales</h1>

    <!-- Formulario para filtrar -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0"><i class="fas fa-filter"></i> Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="fecha" class="form-label">Filtrar por fecha:</label>
                        <input type="date" id="fecha" name="fecha" class="form-control" 
                               value="<?php echo isset($_GET['fecha']) ? htmlspecialchars($_GET['fecha']) : ''; ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="seccion" class="form-label">Filtrar por sección:</label>
                        <select id="seccion" name="seccion" class="form-select">
                            <option value="">Todas las secciones</option>
                            <?php
                            $sql_secciones = "SELECT DISTINCT seccion FROM cursos ORDER BY seccion ASC";
                            $query_secciones = mysqli_query($con, $sql_secciones);
                            while ($seccion = mysqli_fetch_assoc($query_secciones)) {
                                $selected = (isset($_GET['seccion']) && $_GET['seccion'] == $seccion['seccion']) ? 'selected' : '';
                                echo "<option value='{$seccion['seccion']}' $selected>{$seccion['seccion']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-search"></i> Filtrar</button>
                        <a href="?" class="btn btn-outline-secondary"><i class="fas fa-broom"></i> Limpiar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Resumen estadístico -->
    <?php
    include('bd.php');
    
    // Obtener parámetros del filtro
    $filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;
    $filtro_seccion = isset($_GET['seccion']) ? $_GET['seccion'] : null;
    
    // Consulta para el resumen general
    $sql_resumen = "SELECT 
                    COUNT(DISTINCT CASE WHEN u.sexo = 'F' THEN a.usuario_id END) AS total_hembras,
                    COUNT(DISTINCT CASE WHEN u.sexo = 'M' THEN a.usuario_id END) AS total_varones,
                    COUNT(DISTINCT a.usuario_id) AS total_estudiantes,
                    COUNT(DISTINCT DATE(a.fecha)) AS total_dias
                FROM asistencia a
                JOIN usuarios u ON a.usuario_id = u.id 
                JOIN cursos c ON a.curso_id = c.id 
                WHERE a.asistencia = 1
                " . ($filtro_fecha ? " AND DATE(a.fecha) = '$filtro_fecha'" : "") . "
                " . ($filtro_seccion ? " AND c.seccion = '$filtro_seccion'" : "");
    
    $resumen = mysqli_fetch_assoc(mysqli_query($con, $sql_resumen));
    ?>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-venus"></i> Hembras</h5>
                    <p class="card-text display-6"><?php echo $resumen['total_hembras']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-mars"></i> Varones</h5>
                    <p class="card-text display-6"><?php echo $resumen['total_varones']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users"></i> Total Estudiantes</h5>
                    <p class="card-text display-6"><?php echo $resumen['total_estudiantes']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt"></i> Días registrados</h5>
                    <p class="card-text display-6"><?php echo $resumen['total_dias']; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabla de asistencias -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0"><i class="fas fa-table"></i> Detalle de Asistencias</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col"><i class="fas fa-calendar-day"></i> FECHA</th>
                            <th scope="col"><i class="fas fa-users-class"></i> SECCIÓN</th>
                            <th scope="col" class="text-center"><i class="fas fa-venus"></i> HEMBRAS</th>
                            <th scope="col" class="text-center"><i class="fas fa-mars"></i> VARONES</th>
                            <th scope="col" class="text-center"><i class="fas fa-users"></i> TOTAL</th>
                        </tr>
                    </thead>
                    <tbody id="tablaAsistencias">
                    <?php
                    // Consulta para el detalle
                    $sql = "SELECT 
                                DATE(a.fecha) AS fecha,
                                c.seccion AS curso,
                                COUNT(DISTINCT CASE WHEN u.sexo = 'F' THEN a.usuario_id END) AS total_hembras,
                                COUNT(DISTINCT CASE WHEN u.sexo = 'M' THEN a.usuario_id END) AS total_varones,
                                COUNT(DISTINCT a.usuario_id) AS total_estudiantes
                            FROM asistencia a
                            JOIN usuarios u ON a.usuario_id = u.id 
                            JOIN cursos c ON a.curso_id = c.id 
                            WHERE a.asistencia = 1
                            " . ($filtro_fecha ? " AND DATE(a.fecha) = '$filtro_fecha'" : "") . "
                            " . ($filtro_seccion ? " AND c.seccion = '$filtro_seccion'" : "") . "
                            GROUP BY DATE(a.fecha), c.seccion
                            ORDER BY DATE(a.fecha) DESC, c.seccion ASC";
                    
                    $query = mysqli_query($con, $sql);
                    
                    $current_date = null;
                    $total_hembras_fecha = 0;
                    $total_varones_fecha = 0;
                    $total_estudiantes_fecha = 0;
                    
                    while ($dat = mysqli_fetch_array($query)) { 
                        if ($current_date !== $dat['fecha']) {
                            // Si cambia la fecha, mostrar el total de la fecha anterior
                            if ($current_date !== null) {
                                echo "<tr class='table-info'>
                                        <td colspan='2'><strong>Total $current_date</strong></td>
                                        <td class='text-center'><strong>$total_hembras_fecha</strong></td>
                                        <td class='text-center'><strong>$total_varones_fecha</strong></td>
                                        <td class='text-center'><strong>$total_estudiantes_fecha</strong></td>
                                      </tr>";
                            }
                            // Reiniciar los totales para la nueva fecha
                            $current_date = $dat['fecha'];
                            $total_hembras_fecha = 0;
                            $total_varones_fecha = 0;
                            $total_estudiantes_fecha = 0;
                        }
                    
                        // Acumular los totales por fecha
                        $total_hembras_fecha += $dat['total_hembras'];
                        $total_varones_fecha += $dat['total_varones'];
                        $total_estudiantes_fecha += $dat['total_estudiantes'];
                    
                        // Mostrar la fila de la sección
                        echo "<tr>
                                <td>" . date('d/m/Y', strtotime($dat['fecha'])) . "</td>
                                <td>{$dat['curso']}</td>
                                <td class='text-center'>{$dat['total_hembras']}</td>
                                <td class='text-center'>{$dat['total_varones']}</td>
                                <td class='text-center'>{$dat['total_estudiantes']}</td>
                              </tr>";
                    }
                    
                    // Mostrar el total de la última fecha
                    if ($current_date !== null) {
                        echo "<tr class='table-info'>
                                <td colspan='2'><strong>Total $current_date</strong></td>
                                <td class='text-center'><strong>$total_hembras_fecha</strong></td>
                                <td class='text-center'><strong>$total_varones_fecha</strong></td>
                                <td class='text-center'><strong>$total_estudiantes_fecha</strong></td>
                              </tr>";
                    }
                    
                    if (mysqli_num_rows($query) === 0) {
                        echo "<tr><td colspan='5' class='text-center text-muted'>No se encontraron registros con los filtros aplicados</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php } else { 
    echo '<div class="container mt-5">
            <div class="alert alert-danger text-center">
                <h1><i class="fas fa-exclamation-triangle"></i> Acceso restringido</h1>
                <p class="lead">No tienes permisos para acceder a esta sección</p>
            </div>
          </div>';
} ?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"; ?>