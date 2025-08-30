<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
include('bd.php');
$rol = $_SESSION["s_idRol"];
$sql = "SELECT materias.id, materias.materia, cursos.seccion AS curso, usuarios.usuario AS profesor
        FROM materias 
        JOIN cursos ON cursos.id = materias.curso
        JOIN usuarios ON usuarios.id = materias.profesor 
        WHERE materias.estado = 1 AND cursos.estado = 1
        ORDER BY curso, profesor, materia ASC";
$query = mysqli_query($con, $sql);
?>

<?php if($rol == 4){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand mx-auto" style="color: #fff;"><h2>Aulas</h2></a>
        <div class="col-md-2">
            <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
        </div>
    </div>
</nav>
<br>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>Materia</th>
                <th>Profesor</th>
                <th>Sección</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="tablaMaterias">
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['materia']; ?></td>
                    <td><?php echo $data['profesor']; ?></td>
                    <td><?php echo $data['curso']; ?></td>
                    <td>
                        <a href="report.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-light">
                            <i class="bi bi-pencil"></i> Chat
                        </a>
                        <a href="asistencia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Asistencia
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<!-- JavaScript para el buscador -->
<script>
document.getElementById("buscar").addEventListener("keyup", function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll("#tablaMaterias tr");
    
    rows.forEach(function(row) {
        var materia = row.cells[0].textContent.toLowerCase();
        var profesor = row.cells[1].textContent.toLowerCase();
        var curso = row.cells[2].textContent.toLowerCase();
        
        if (materia.indexOf(value) > -1 || profesor.indexOf(value) > -1 || curso.indexOf(value) > -1) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>

<?php } else { echo "<h1>No eres Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
