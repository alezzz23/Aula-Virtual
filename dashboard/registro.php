<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 5) { ?>

<?php
        include('bd.php');
        $estado = $_GET['estado'];
        $sql = ("SELECT COUNT(*) AS total FROM usuarios WHERE idRol = 3 AND estado = '$estado'");
        $query = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($query);
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="estado.php"><i class="fas fa-arrow-left"></i></a> 
    <a class="navbar-brand ml-auto" style="color: #fff;"><?php echo $estado ?>s</a>
        <div class="col-md-2">
            <input type="text" id="buscar" class="form-control" placeholder="Buscar...">
        </div>
    </div>
</nav>

<div class="container">
    <h1>Estudiantes <?php echo $estado?>s (<?php echo $row['total']; ?>)</h1>
</div>

<?php
$sql = ("SELECT usuarios.id, usuarios.namefull, usuarios.cedula, cursos.seccion, usuarios.estado
FROM usuarios 
JOIN cursos ON usuarios.seccion = cursos.id
WHERE idRol = 3 AND usuarios.estado = '$estado' 
ORDER BY seccion, namefull, cedula ASC");
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">Apellidos y Nombres</th>
            <th scope="col">Cedula</th>
            <th scope="col">Seccion</th>
            <th scope="col">Acción</th>
        </tr>
    </thead>
    <tbody id="tablaAlumnos">
        <?php 
        while ($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?php echo $data['namefull']; ?></td>
            <td><?php echo $data['cedula']; ?></td>
            <td><?php echo $data['seccion']; ?></td>
            <td>
                <a href="#" class="btn btn-danger" onclick="eliminarAlumno(<?php echo $data['id']; ?>)">
                    <i class="bi bi-trash"></i> Borrar
                </a>
                <?php if ($data['estado'] != 'Graduado') { ?>
                    <select name="estado" id="estado_<?php echo $data['id']; ?>" class="btn btn-info" onchange="confirmarCambioEstado(<?php echo $data['id']; ?>, this.value, '<?php echo $data['estado']; ?>')">
                        <?php if ($data['estado'] == 'Activo') { ?>
                            <option value="Activo" selected>Activo</option>
                            <option value="Graduado">Graduado</option>
                            <option value="Retirado">Retirado</option>
                        <?php } elseif ($data['estado'] == 'Retirado') { ?>
                            <option value="Retirado" selected>Retirado</option>
                            <option value="Activo">Activo</option>
                        <?php } ?>
                    </select>
                <?php } else { ?>
                <?php } ?>
                <a href="notas_cerft.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success mp-1">
                    <i class="bi bi-trash"></i> Historial
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<script>
function eliminarAlumno(id) {
    if (confirm("¿Estás seguro de que deseas borrar esta Alumno?, Se borraran todos los registros relacionados.")) {
        window.location.href = "action/usuarios/borrar_alumno.php?id=" + id;
    }
}

function confirmarCambioEstado(id, nuevoEstado, estadoActual) {
    if (nuevoEstado === estadoActual) return;
    
    var mensaje = `¿Estás seguro de cambiar el estado de ${estadoActual} a ${nuevoEstado}?`;
    
    if (confirm(mensaje)) {
        actualizarEstado(id, nuevoEstado);
    } else {
        // Restaurar el valor anterior
        document.getElementById('estado_' + id).value = estadoActual;
    }
}

function actualizarEstado(id, estado) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "action/usuarios/actualizar_estado.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    xhr.onreadystatechange = function() {
        if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
            // Mostrar mensaje de éxito antes de recargar
            alert("Estado actualizado correctamente");
            location.reload();
        } else if (this.readyState === XMLHttpRequest.DONE && this.status !== 200) {
            alert("Error al actualizar el estado");
            location.reload();
        }
    }
    
    xhr.send("id=" + id + "&estado=" + estado);
}

document.getElementById('buscar').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#tablaAlumnos tr');
    rows.forEach(function(row) {
        var cells = row.querySelectorAll('td');
        var match = false;
        cells.forEach(function(cell) {
            if (cell.textContent.toLowerCase().includes(value)) {
                match = true;
            }
        });
        if (match) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>