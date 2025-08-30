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
    
    $enable = "UPDATE cursos SET estado = 1 WHERE id = '$id'";
    $ejecutar = mysqli_query($con, $enable);
    
    if ($ejecutar) {
        $enable_materias = "UPDATE materias SET estado = 1 WHERE curso = '$id'";
        mysqli_query($con, $enable_materias);
        
        echo "<script>setTimeout(function(){ window.location.href = '".$_SERVER['PHP_SELF']."'; }, 1500);</script>";
    }
}
?>

<?php
$sql = ("SELECT COUNT(*) AS total FROM cursos WHERE estado = 0");
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<h1>Cursos Inactivos (<?php echo $row['total']?>)</h1>

<?php
$sql = "SELECT * FROM cursos WHERE estado = 0 ORDER BY seccion ASC";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">Secciones</th>
            <th scope="col">Acción</th>
        </tr>
    </thead>
    <tbody id="tablaCursos">
        <?php while ($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?php echo $data['seccion']; ?></td>
            <td>
                <a href="#" onclick="confirmDelete(<?php echo $data['id']; ?>)" class="btn btn-danger mb-2">
                    <i class="bi bi-trash"></i> Borrar
                </a>
                <a href="?enable_id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning mb-2" onclick="return confirm('¿Estás seguro de habilitar este curso? También se habilitarán las materias asociadas.')">
                    <i class="bi bi-check-circle"></i> Habilitar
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
        var rows = document.querySelectorAll('#tablaCursos tr');

        rows.forEach(function(row) {
            var seccion = row.cells[0].innerText.toLowerCase();

            if (seccion.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    function confirmDelete(id) {
        if (confirm("¿Estás seguro de que deseas borrar este curso?")) {
            window.location.href = "action/cursos/borrar_curso.php?id=" + id;
        }
    }
</script>

</body>
</html>

<?php } else { 
    echo "<div class='alert alert-danger text-center'><h1>Acceso no autorizado</h1>
          <h4>No tienes permisos para acceder a esta sección</h4></div>"; 
}?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>