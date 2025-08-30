<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

    <link rel="stylesheet" href="css/style.php">

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if($rol == 4){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
    <div class="col-md-2">
                <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
    </div>
    </div>
</nav>

<h1>Cursos</h1>

<?php
$sql = ("SELECT * FROM cursos WHERE cursos.estado = 1 ORDER BY seccion ASC");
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
                <a href="asistencia_cursos.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-primary mb-2">
                    <i class="bi bi-trash"></i> Asistencias
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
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
</script>

</body>
</html>

<?php } else { echo "<h1>No eres Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
