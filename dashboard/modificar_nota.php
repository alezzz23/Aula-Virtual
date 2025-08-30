<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 5) { ?>

<?php
    include('bd.php');
    $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    $sql = "SELECT notas.idMa, notas.id AS idnota, notas.1era, notas.2da, notas.3era, notas.4ta, notas.adicionales, notas.lapso, usuarios.id AS idA, usuarios.namefull AS alumno, materias.materia AS materia FROM notas 
    JOIN usuarios ON notas.alumno = usuarios.id JOIN materias ON notas.idMa = materias.id WHERE notas.id='$id' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $idr = $data['idnota'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="reg_notas.php?id=<?php echo urlencode(encrypt($data['idA'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>&idMa=<?php echo urlencode(encrypt($data['idMa'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a> 
    <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $data['materia']; ?>: <?php echo $data['alumno']; ?></a>
    </div>
</nav>

<div class="container">

    <h3 style="color: #00558d;">Modificar Nota</h3>

<form action="" name="ejemplo" method="post">
    <label for="">1era Actividad:</label>
    <input type="number" value="<?php echo $data['1era']; ?>" id="1er" name="1er" min="0" max="20">
    <label for="">2da Actividad:</label>
    <input type="number" value="<?php echo $data['2da']; ?>" id="2do" name="2do" min="0" max="20">
    <label for="">3era Actividad:</label>
    <input type="number" value="<?php echo $data['3era']; ?>" id="3er" name="3er" min="0" max="20">
    <label for="">4ta Actividad:</label>
    <input type="number" value="<?php echo $data['4ta']; ?>" id="4to" name="4to" min="0" max="20">
    <label for="">Puntos Adicionales</label>
    <input type="number" value="<?php echo $data['adicionales']; ?>" id="adicionales" name="adicionales" min="0" max="2">
    <br>
    <input type="reset" class="btn btn-secondary" value="Restaurar">
    <button type="submit" class="btn btn-primary" name="actualizar">Actualizar</button>
</form>

<?php
if(isset($_POST['actualizar'])) {
    $primero = $_POST['1er'];
    $segundo = $_POST['2do'];
    $tercero = $_POST['3er'];
    $cuarto = $_POST['4to'];
    $adicionales = $_POST['adicionales'];

    // Asegurarse de que los puntos adicionales no excedan el máximo permitido
    if ($adicionales > 2) {
        $adicionales = 2;
    }

    // Calcular el promedio solo con las 4 actividades (sin incluir los puntos adicionales)
    $suma = $primero + $segundo + $tercero + $cuarto;
    $promedio = $suma / 4;

    // Actualizar la base de datos
    $insertar = "UPDATE `notas` SET `1era`='$primero',`2da`='$segundo',`3era`='$tercero',`4ta`='$cuarto',`adicionales`='$adicionales',`total`='$promedio' WHERE id = '$idr'";
    $ejecutar = mysqli_query($con, $insertar);
    if ($ejecutar == true) {
        echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
    } else {
        echo "<center><strong><h5>¡ERROR AL ACTUALIZAR!<br></strong></h5></center>";
    }
}
?>

</div>

<?php
    $sql = ("SELECT * FROM notas WHERE id = '$idr'");
    $query = mysqli_query($con, $sql);
    while ($dat = mysqli_fetch_array($query)) { 
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Lapso</th>
                <th scope="col">1era Actividad</th>
                <th scope="col">2da Actividad</th>
                <th scope="col">3era Actividad</th>
                <th scope="col">4ta Actividad</th>
                <th scope="col">Nota</th>
                <th scope="col">Adicionales</th>
                <th scope="col">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $dat['lapso']; ?></td>
                <td><?php echo $dat['1era']; ?></td>
                <td><?php echo $dat['2da']; ?></td>
                <td><?php echo $dat['3era']; ?></td>
                <td><?php echo $dat['4ta']; ?></td>
                <td><?php echo $dat['total']; ?></td>
                <td><?php echo $dat['adicionales']; ?></td>
                <td><?php echo $dat['total'] + $dat['adicionales']; ?></td>
            </tr>
        </tbody>
    </table>
</div>
<?php } ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
    
<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>