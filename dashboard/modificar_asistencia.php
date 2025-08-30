<?php require_once "vistas/parte_superior.php"; ?>
<?php require_once "css/style.php"; ?>
<?php require_once "action/config.php"; ?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 4) { ?>

<?php
        include('bd.php');
        $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $sql = "SELECT asistencia.usuario_id, asistencia.asistencia, asistencia.comentario, asistencia.fecha, usuarios.usuario AS alumno, materias.materia, cursos.seccion AS curso
        FROM asistencia 
        JOIN usuarios ON asistencia.usuario_id = usuarios.id
        JOIN materias ON asistencia.materia_id = materias.id   
        JOIN cursos ON asistencia.curso_id = cursos.id
        WHERE asistencia.id='$id' 
        LIMIT 1";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
    ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand ms-auto" style="color: #fff;" href="asistencia_alumnos.php?id=<?php echo urlencode(encrypt($data['usuario_id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Asistencia</a>
    </div>
</nav>

<div class="container">
<form method="POST">
<div class="mb-3">
            <select class="form-control" name="asist">
            <?php  
            if($data['asistencia'] =="1"){
              echo '<option value="1" selected>Asistente</option>';
              echo '<option value="0">Ausente</option>';
            }elseif($data['asistencia'] =="0"){
              echo '<option value="0" selected>Ausente</option>';
              echo '<option value="1">Asistente</option>';
            }
          ?>
            </select>
        <textarea name="comentario" placeholder="Comentario..."><?php echo $data['comentario']; ?></textarea>
        </div>
        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="asistencia">
                Actualizar Asistencia
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
</form>
</div>

<?php
    if (isset($_POST['asistencia'])) {
        $asistencia = $_POST['asist'];
        $comentario = $_POST['comentario'];

        $insertar = "UPDATE asistencia SET asistencia='$asistencia', comentario='$comentario' WHERE id='$id'";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        }
    }
    ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Sección</th>
                <th>Materia</th>
                <th>Asistencia</th>
                <th>Comentario</th>
                <th>Registro</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
        <?php
        include('bd.php');
        $sql = ("SELECT asistencia.id, asistencia.registro, asistencia.asistencia, asistencia.comentario, asistencia.fecha, materias.materia, usuarios.usuario AS alumno, cursos.seccion AS curso
        FROM asistencia 
        JOIN materias ON asistencia.materia_id = materias.id 
        JOIN usuarios ON asistencia.usuario_id = usuarios.id 
        JOIN cursos ON asistencia.curso_id = cursos.id 
        WHERE asistencia.id = $id");
        $query = mysqli_query($con, $sql);
        while ($dat = mysqli_fetch_array($query)) { 
        ?>
            <tr>
                <td><?php echo $dat['alumno']; ?></td>
                <td><?php echo $dat['materia']; ?></td>
                <td><?php echo $dat['curso']; ?></td>
                <td><?php echo $dat['asistencia'] == 1 ? 'Asistente' : 'Ausente'; ?></td>
                <td><?php echo $dat['comentario']; ?></td>
                <td><?php echo $dat['registro']; ?></td>
                <td><?php echo $dat['fecha']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php } else { echo "<h1>No eres Administrador o Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"; ?>
