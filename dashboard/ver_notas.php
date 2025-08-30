<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
    include('bd.php');
    $alumno = $_SESSION["s_usuario"];
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD); // Desencripta el ID
    $sql = "SELECT materias.materia, usuarios.usuario AS profesor FROM materias 
    JOIN usuarios ON materias.profesor = usuarios.id WHERE materias.id = '$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $sql = "SELECT * FROM usuarios WHERE usuario = '$alumno' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $dat = mysqli_fetch_array($query);
    $idAl = $dat['id'];
?>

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

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="evaluacion.php"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['profesor']; ?></a>
    </div>
</nav>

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
            </tr>
        </thead>
        <tbody>
        <?php
            $sql = "SELECT notas.lapso, notas.1era, notas.2da, notas.3era, notas.4ta, notas.total, usuarios.usuario AS estudiante FROM notas 
                    JOIN usuarios ON notas.alumno = usuarios.id WHERE notas.alumno = '$idAl' AND notas.idMa='$id' ORDER BY lapso ASC";
            $query = mysqli_query($con, $sql);

            $suma_totales = 0;
            $cantidad_momentos = 0;

            while ($data = mysqli_fetch_array($query)) {
                $suma_totales += $data['total'];
                $cantidad_momentos++;
        ?>
            <tr>
                <td><?php echo $data['lapso']; ?></td>
                <td><?php echo $data['1era']; ?></td>
                <td><?php echo $data['2da']; ?></td>
                <td><?php echo $data['3era']; ?></td>
                <td><?php echo $data['4ta']; ?></td>
                <td><?php echo $data['total']; ?></td>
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

<?php } else { echo "<h1>No tienes permiso de ingresar a este apartado</h1>";
echo "<h3>En nombre de Dios te ordeno a salir de aquí >:( </h3>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>
