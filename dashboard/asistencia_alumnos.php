<?php require_once "vistas/parte_superior.php"; ?>
<?php require_once "css/style.php"; ?>
<?php require_once "action/config.php"; ?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 4) { ?>

    <?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT asistencia.registro, asistencia.id, asistencia.asistencia, asistencia.comentario, asistencia.fecha, materias.materia, usuarios.usuario AS alumno, cursos.seccion AS curso, cursos.id AS curso_id
FROM asistencia
JOIN usuarios ON asistencia.usuario_id = usuarios.id 
JOIN cursos ON asistencia.curso_id = cursos.id
JOIN materias ON asistencia.materia_id = materias.id
WHERE usuarios.seccion = asistencia.curso_id AND asistencia.usuario_id = '$id'
ORDER BY asistencia.fecha DESC";
$query = mysqli_query($con, $sql);
$sq = "SELECT usuarios.namefull AS alumno, cursos.seccion AS curso, cursos.id AS curso_id
FROM usuarios
JOIN cursos ON usuarios.seccion = cursos.id
WHERE usuarios.id = '$id'";
$quer = mysqli_query($con, $sq);
$dat = mysqli_fetch_array($quer);

$asistencias = 0;
$ausencias = 0;
while ($data = mysqli_fetch_array($query)) {
    if ($data['asistencia'] == 1) {
        $asistencias++;
    } else {
        $ausencias++;
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="asistencia_cursos.php?id=<?php echo urlencode(encrypt($dat['curso_id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" style="color: #fff;"><?php echo $dat['alumno']; ?>: <?php echo $dat['curso']; ?></a>
        <form class="d-flex ml-auto">
            <input class="form-control mr-2" type="search" id="searchInput" onkeyup="searchTable()" placeholder="Buscar" aria-label="Buscar">
        </form>
    </div>
</nav>

<h1>Asistencias</h1>

<div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Total Asistencias</th>
                <th scope="col">Total Ausencias</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $asistencias; ?></td>
                <td><?php echo $ausencias; ?></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Materia</th>
                    <th scope="col">Asistencia</th>
                    <th scope="col">Observaciones</th>
                    <th scope="col">Registro</th>
                    <th scope="col">Fecha y Hora</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody id="tablaAlumnos">
                <?php
                // Reinicia la consulta para mostrar la tabla
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['materia']; ?></td>
                        <td><?php echo $data['asistencia'] == 1 ? 'Asistente' : 'Ausente'; ?></td>
                        <td><?php echo $data['comentario']; ?></td>
                        <td><?php echo $data['registro']; ?></td>
                        <td><?php echo $data['fecha']; ?></td>
                        <td>
                            <a href="modificar_asistencia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success mb-2">
                                <i class="bi bi-pencil"></i> Modificar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
</div>

<!--FIN del cont principal-->

<script>
function searchTable() {
    var input, filter, table, tr, td, i, j, txtValue;
    input = document.getElementById("searchInput");
    filter = input.value.toUpperCase();
    table = document.querySelector(".table-responsive table");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) { // Empieza en 1 para evitar el encabezado
        tr[i].style.display = "none";
        td = tr[i].getElementsByTagName("td");
        for (j = 0; j < td.length; j++) {
            if (td[j]) {
                txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    break;
                }
            }
        }
    }
}
</script>

<?php 
} else { 
    echo "<h1>No eres Administrador o Coordinador</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; 
}
require_once "vistas/parte_inferior.php"; 
?>
