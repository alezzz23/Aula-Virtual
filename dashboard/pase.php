<?php require_once "vistas/parte_superior.php"; ?>
<?php require_once "css/style.php"; ?>
<?php require_once "action/config.php"; ?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="ges_asistencia.php"><i class="fas fa-arrow-left"></i></a>
    </div>
</nav>

    <h1>Resumen de Observaciones</h1>

    <!-- Formulario de búsqueda -->
    <form method="GET" action="" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <input type="text" id="buscar" name="buscar" class="form-control" placeholder="Ingrese nombre o sección" value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
            </div>
            <div class="col-md-2 align-self-end">
                <button type="submit" class="btn btn-primary">Buscar</button>
                <a href="?" class="btn btn-secondary">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Estudiante</th>
                    <th scope="col">Sección</th>
                    <th scope="col">Cantidad de pases</th>
                </tr>
            </thead>
            <tbody>
            <?php
            include('bd.php');

            // Obtener mes y año actuales
            $currentMonth = date('m'); // Mes actual
            $currentYear = date('Y'); // Año actual

            // Obtener el término de búsqueda (si existe)
            $buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';

            // Consulta SQL con filtro por mes, año y término de búsqueda
            $sql = ("SELECT usuarios.namefull AS alumno, cursos.seccion AS seccion, COUNT(*) AS observaciones_count
            FROM asistencia 
            JOIN usuarios ON asistencia.usuario_id = usuarios.id 
            JOIN cursos ON asistencia.curso_id = cursos.id
            WHERE LOWER(asistencia.comentario) LIKE '%pase%' 
            AND MONTH(asistencia.fecha) = $currentMonth 
            AND YEAR(asistencia.fecha) = $currentYear
            " . ($buscar ? " AND (usuarios.namefull LIKE '%$buscar%' OR cursos.seccion LIKE '%$buscar%')" : "") . "
            GROUP BY usuarios.namefull, cursos.seccion");

            $query = mysqli_query($con, $sql);

            while ($dat = mysqli_fetch_array($query)) { 
                // Aplicar clase de color rojo si la cantidad de pases es mayor o igual a 3
                $rowClass = $dat['observaciones_count'] >= 3 ? ' style="color: red; font-weight: bold;"' : '';
            ?>
                <tr<?php echo $rowClass; ?>>
                    <td><?php echo $dat['alumno']; ?></td>
                    <td><?php echo $dat['seccion']; ?></td>
                    <td><?php echo $dat['observaciones_count']; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

<?php require_once "vistas/parte_inferior.php"; ?>