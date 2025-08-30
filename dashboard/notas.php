<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 2 || $rol == 5) { ?>

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT materias.id, materias.materia, materias.curso, cursos.seccion AS seccion FROM materias 
        JOIN cursos ON cursos.id = materias.curso
        WHERE materias.id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
$curso = $row['seccion'];
$curso_id = $row['curso'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <?php if ($rol == 2) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="docentes.php"><i class="fas fa-arrow-left"></i></a> 
        <?php } elseif ($rol == 1) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="materias.php"><i class="fas fa-arrow-left"></i></a>
        <?php } elseif ($rol == 5) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="notas_materias.php"><i class="fas fa-arrow-left"></i></a>
        <?php } ?>
        <a class="navbar-brand mx-auto" style="color: #fff;"><h2><?php echo $row['materia']; ?>: <?php echo $row['seccion']; ?></h2></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;" href="notas_generales.php?id=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Notas generales</a>
    </div>
</nav>

<?php
$prof = $_SESSION["s_usuario"];
$sql = "SELECT * FROM usuarios WHERE seccion = '$curso_id' AND idrol = 3 AND estado = 'Activo' ORDER BY namefull ASC";
$query = mysqli_query($con, $sql);
?>

<h1>Registro De Notas</h1>

<div class="container"> 
    <div class="mb-3">
        <input type="text" class="form-control" id="buscar" placeholder="Buscar por ID o nombre...">
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Estudiante</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaAlumnos">
            <?php 
            $index = 1;
            while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $index++; ?></td>
                    <td><?php echo $data['namefull']; ?></td>
                    <td>
                        <a href="reg_notas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>&idMa=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning mb-2">
                            <i class="bi bi-pencil"></i> Notas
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
        var rows = document.querySelectorAll('#tablaAlumnos tr');

        rows.forEach(function(row) {
            var id = row.cells[0].innerText.toLowerCase(); // Columna ID
            var nombre = row.cells[1].innerText.toLowerCase(); // Columna Nombre

            if (id.includes(value) || nombre.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<?php } else { 
    echo "<h1>No eres Administrador o Profesor</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; 
}?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>