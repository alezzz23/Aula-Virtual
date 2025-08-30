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
        <a class="navbar-brand ms-auto" style="color: #fff;" href="estado.php"><i class="fas fa-arrow-left"></i></a>  
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>

<?php
if (isset($_GET['enable_id'])) {
    $id = decrypt($_GET['enable_id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
    $enable = "UPDATE materias SET estado = 1 WHERE id = '$id'";
    $ejecutar = mysqli_query($con, $enable);
    if ($ejecutar) {
        echo "<script>setTimeout(function(){ window.location.href = '".$_SERVER['PHP_SELF']."'; }, 1500);</script>";
    }
}
?>

<?php
$sql = ("SELECT COUNT(*) AS total FROM materias WHERE estado = 0");
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<h1>Materias Inactivas (<?php echo $row['total']?>)</h1>

<?php
$sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor, cursos.seccion AS curso 
        FROM materias 
        LEFT JOIN usuarios ON materias.profesor = usuarios.id
        LEFT JOIN cursos ON cursos.id = materias.curso
        WHERE materias.estado = 0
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
                        <a href="#" class="btn btn-danger" onclick="eliminarMateria(<?php echo $data['id']; ?>)">
                            <i class="bi bi-trash"></i> Borrar
                        </a>
                        <a href="?enable_id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning" onclick="return confirm('¿Estás seguro de habilitar esta materia?')">
                            <i class="bi bi-check-circle"></i> Habilitar
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
function eliminarMateria(id) {
    if (confirm("¿Estás seguro de que deseas borrar esta materia?")) {
        window.location.href = "action/materias/borrar_materia.php?id=" + id;
    }
}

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
    echo "<div class='alert alert-danger text-center'><h1>Acceso no autorizado</h1>
          <h4>No tienes permisos para acceder a esta sección</h4></div>"; 
}?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>