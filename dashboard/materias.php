<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if($rol == 1){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>  
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>

<div class="container"> 

    <h1>Añadir Materia</h1>
    <form action="" name="ejemplo" method="post">
        <div class="form-group">
            <Label style="color: #000000;">Materia:</Label>
            <input type="text" name="materia" class="form-control" placeholder="Nombre de la Materia" required>
        </div>

        <div class="form-group">
            <label style="color: #000000;">Curso:</label>
            <select class="form-control" name="curso" required>
                <?php
                $sql = "SELECT * FROM cursos WHERE estado = 1 ORDER BY seccion ASC";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $data['id']; ?>"><?php echo $data['seccion']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label style="color: #000000;">Docente:</label>
            <select class="form-control" name="prof" required>
            <?php
                $sql = "SELECT * FROM usuarios WHERE idRol = 2 ORDER BY usuario ASC";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $data['id']; ?>"><?php echo $data['usuario']; ?></option>
                    <?php } ?>
            </select>
        </div>
        

        <input type="reset" class="btn btn-secondary" value="Cancelar">

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="materias">
                Registrar Materia <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    <?php
    if (isset($_POST['materias'])) {
        $materia = $_POST['materia'];
        $prof = $_POST['prof'];
        $curso = $_POST['curso'];

        $insertar = "INSERT INTO materias (materia, profesor, curso, estado) VALUES ('$materia', '$prof', '$curso', 1)";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<div class='alert alert-success text-center'><strong>¡INSERCIÓN EXITOSA!</strong></div>";
        }
    }
    

    if (isset($_GET['disable_id'])) {
        $id = decrypt($_GET['disable_id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $disable = "UPDATE materias SET estado = 0 WHERE id = '$id'";
        $ejecutar = mysqli_query($con, $disable);
        if ($ejecutar) {
            echo "<script>setTimeout(function(){ window.location.href = '".$_SERVER['PHP_SELF']."'; }, 1500);</script>";
        }
    }
    ?>

</div>

<?php
$sql = ("SELECT COUNT(*) AS total FROM materias WHERE estado = 1");
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<h1>Materias Activas (<?php echo $row['total']?>)</h1>

<?php
$sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor, cursos.seccion AS curso, materias.estado
        FROM materias 
        LEFT JOIN usuarios ON materias.profesor = usuarios.id
        LEFT JOIN cursos ON cursos.id = materias.curso
        WHERE materias.estado = 1
        ORDER BY curso, profesor, materia ASC";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover mt-4">
        <thead>
            <tr>
                <th scope="col">Materia</th>
                <th scope="col">Profesor</th>
                <th scope="col">Sección</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaMaterias">
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['materia']; ?></td>
                    <td><?php echo $data['profesor']; ?></td>
                    <td><?php echo $data['curso']; ?></td>
                    <td>
                    <a href="?disable_id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de deshabilitar esta materia?')">
                            <i class="bi bi-x-circle"></i> Deshabilitar
                        </a>
                        <a href="modificar_materia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                            <i class="bi bi-pencil"></i> Modificar
                        </a>
                        <a href="actividades.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning">
                            <i class="bi bi-door-open"></i> Entrar
                        </a>
                        <a href="report.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-light">
                            <i class="bi bi-chat"></i> Chat
                        </a>
                        <a href="notas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-dark">
                            <i class="bi bi-journal-text"></i> Notas
                        </a>
                        <a href="asistencia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-primary">
                            <i class="bi bi-calendar-check"></i> Asistencia
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('buscar').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#tablaMaterias tr');

    rows.forEach(function(row) {
        var materia = row.cells[0].innerText.toLowerCase();
        var profesor = row.cells[1].innerText.toLowerCase();
        var curso = row.cells[2].innerText.toLowerCase();

        if (materia.includes(value) || profesor.includes(value) || curso.includes(value)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

</body>
</html>

<?php } else { 
    echo "<div class='alert alert-danger text-center'><h1>No eres Administrador</h1>
          <h4>No tienes permisos para acceder a esta sección</h4></div>"; 
}?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>