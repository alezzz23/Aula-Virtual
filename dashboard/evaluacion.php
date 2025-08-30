<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
include('bd.php');
$userId = $_SESSION["s_userId"];
$rol = $_SESSION["s_idRol"];
$alumno = $_SESSION["s_usuario"];
$sq = "SELECT * FROM usuarios WHERE usuario = '$alumno' LIMIT 1";
$quer = mysqli_query($con, $sq);
$dat = mysqli_fetch_array($quer);
$curso = $dat['seccion'];
$sql = "SELECT materias.id, materias.materia, usuarios.usuario AS profesor FROM materias 
JOIN usuarios ON materias.profesor = usuarios.id WHERE curso = '$curso' ORDER BY profesor, materia ASC";
$query = mysqli_query($con, $sql);
// Verificar si el estudiante tiene permiso para ver sus notas
$sqlPermiso = "SELECT ver_notas FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso = mysqli_query($con, $sqlPermiso);
$permisoData = mysqli_fetch_array($queryPermiso);
$vernotas = $permisoData['ver_notas'];
?>

<?php if($rol == 3){ ?>

    <?php 
    $sq = "SELECT usuarios.usuario 
    FROM prof_guia 
    JOIN usuarios ON usuarios.id = prof_guia.usuario
    WHERE curso = '$curso'";
    $quer = mysqli_query($con, $sq);
    $row = mysqli_fetch_array($quer);
    ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" style="color: #fff;"><h2>Profesor/a Guía: <?php echo $row['usuario']; ?></h2></a>
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>


<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover mt-4">
        <thead>
            <tr>
                <th scope="col">Materia</th>
                <th scope="col">Profesor</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaCursos">
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['materia']; ?></td>
                    <td><?php echo $data['profesor']; ?></td>
                    <td>
                        <a href="tareas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Entrar</a>
                        <a href="report.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-light">
                            <i class="bi bi-pencil"></i> Chat</a>
                            <?php if ($vernotas) { ?>
                        <a href="ver_notas.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-dark">
                            <i class="bi bi-pencil"></i> Ver Notas</a>
                            <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaCursos tr');

        rows.forEach(function(row) {
            var materia = row.cells[0].innerText.toLowerCase();
            var profesor = row.cells[1].innerText.toLowerCase();

            if (materia.includes(value) || profesor.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
</body>
</html>

<?php } else { echo "<h1>No eres Estudiante</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
