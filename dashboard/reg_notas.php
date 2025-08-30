<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 2 || $rol == 5) { ?>

<?php 
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$idMa = decrypt($_GET['idMa'], ENCRYPTION_KEY, ENCRYPTION_METHOD);

// Obtener la fecha de corte de notas
$sql_fecha_corte = "SELECT fecha FROM fechas WHERE informacion = 'Corte de Notas' LIMIT 1";
$query_fecha_corte = mysqli_query($con, $sql_fecha_corte);
$fecha_corte = mysqli_fetch_array($query_fecha_corte);

// Verificar si la fecha de corte ha pasado
$fecha_actual = date('Y-m-d H:i:s');
$corte_pasado = false;

if ($fecha_corte && $fecha_actual > $fecha_corte['fecha']) {
    $corte_pasado = true;
}

$sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor, cursos.seccion AS curso 
FROM materias 
JOIN usuarios ON materias.profesor = usuarios.id 
JOIN cursos ON cursos.id = materias.curso
WHERE materias.id='$idMa' LIMIT 1";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>
    
<?php 
$sql = "SELECT * FROM usuarios WHERE id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$data = mysqli_fetch_array($query);
$alumno = $data['id'];
$curso = $data['seccion'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="notas.php?id=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $row['materia']; ?>: <?php echo $row['curso']; ?></a>
    </div>
</nav>

<div class="container">
    <h3>Estudiante: <?php echo $data['namefull']; ?></h3>

    <?php if ($corte_pasado): ?>
        <div class="alert alert-warning">
            <strong>¡Atención!</strong> El período para insertar notas ha finalizado.
        </div>
    <?php else: ?>
        <form action="" name="ejemplo" method="post">
            <label for="">1era Actividad:</label>
            <input type="number" value="0" id="1er" name="1er" min="0" max="20">
            <label for="">2da Actividad:</label>
            <input type="number" value="0" id="2do" name="2do" min="0" max="20">
            <label for="">3era Actividad:</label>
            <input type="number" value="0" id="3er" name="3er" min="0" max="20">
            <label for="">4ta Actividad:</label>
            <input type="number" value="0" id="4to" name="4to" min="0" max="20">

        <?php
        $sql2 = "SELECT * FROM fechas WHERE informacion = 'Corte de Notas'";
        $query2 = mysqli_query($con, $sql2);
        ?>

            <select class="btn btn-info" name="momento">
            <?php while ($date = mysqli_fetch_array($query2)) { ?>
                <option value="<?php echo $date['lapso']; ?>"><?php echo $date['lapso']; ?></option>
                <?php } ?>
            </select>
            <br><br>
            <button type="reset" class="btn btn-danger">Cancelar</button>
            <button type="submit" class="btn btn-primary" name="enviar">Enviar</button>
        </form>
    <?php endif; ?>

    <?php
    if(isset($_POST['enviar']) && !$corte_pasado) {
        $primero = $_POST['1er'];
        $segundo = $_POST['2do'];
        $tercero = $_POST['3er'];
        $cuarto = $_POST['4to'];
        $moment = $_POST['momento'];

        $suma = $primero + $segundo + $tercero + $cuarto;
        $promedio = $suma / 4;

        // Comprobar si ya existe un registro con el mismo momento para el alumno y la materia
        $check_sql = "SELECT * FROM notas WHERE alumno='$alumno' AND idMa='$idMa' AND lapso='$moment' LIMIT 1";
        $check_query = mysqli_query($con, $check_sql);
        if (mysqli_num_rows($check_query) > 0) {
            echo "<center><strong><h5>¡YA HAY UN REGISTRO CON ESE MOMENTO!<br></strong></h5></center>";
        } else {
            $insertar = "INSERT INTO notas (alumno, curso, 1era, 2da, 3era, 4ta, total, idMa, lapso, periodo) VALUES ('$alumno', '$curso', '$primero', '$segundo', '$tercero', '$cuarto', '$promedio', '$idMa', '$moment', '$id_periodo')";
            $ejecutar = mysqli_query($con, $insertar);
            if ($ejecutar == true) {
                echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
            } else {
                echo "<center><strong><h5>¡ERROR AL INSERTAR!<br></strong></h5></center>";
            }
        }
    }
    ?>
</div>

<h1>Notas</h1>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Lapsos</th>
                <th scope="col">1era Actividad</th>
                <th scope="col">2da Actividad</th>
                <th scope="col">3era Actividad</th>
                <th scope="col">4ta Actividad</th>
                <th scope="col">Total</th>
                <?php if ($rol == 1 || $rol == 5) { ?>
                <th scope="col">Acciones</th>
                <?php } ?>
            </tr>
        </thead>
        <?php
        $sql = "SELECT * FROM notas WHERE alumno = '$alumno' AND idMa = '$idMa' ORDER BY lapso ASC";
        $query = mysqli_query($con, $sql);

        $suma_totales = 0;
        $cantidad_momentos = 0;

        while ($dat = mysqli_fetch_array($query)) { 
            $idc = urlencode(encrypt($dat['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD));
            $suma_totales += $dat['total'];
            $cantidad_momentos++;
        ?>
        <tbody>
            <tr>
                <td><?php echo $dat['lapso']; ?></td>
                <td><?php echo $dat['1era']; ?></td>
                <td><?php echo $dat['2da']; ?></td>
                <td><?php echo $dat['3era']; ?></td>
                <td><?php echo $dat['4ta']; ?></td>
                <td><?php echo $dat['total']; ?></td>
                <?php if ($rol == 1 || $rol == 5) { ?>
                <td>
                    <a href="modificar_nota.php?id=<?php echo $idc ?>" class="btn btn-success">
                        <i class="bi bi-pencil"></i> Modificar</a>
                    <a href="action/notas/borrar_nota.php?id=<?php echo $idc ?>" class="btn btn-danger">
                        <i class="bi bi-pencil"></i> Borrar</a>
                </td>
                <?php } ?>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    </div>

    <?php
    if ($cantidad_momentos > 0) {
        $promedio_general = $suma_totales / $cantidad_momentos;
        echo "<h3>Promedio General: " . number_format($promedio_general, 2) . "</h3>";
    } else {
        echo "<h3>Promedio General: N/A</h3>";
    }
    ?>

<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>