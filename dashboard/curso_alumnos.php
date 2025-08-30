<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if($rol == 1){ ?>

<?php
        include('bd.php');
        $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $sql = "SELECT * FROM cursos WHERE id='$id' LIMIT 1";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
        $idr = $data['id'];
        $sql = ("SELECT COUNT(*) AS total FROM usuarios WHERE idRol = 3 AND seccion = '$idr'");
        $query = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($query);
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="cursos.php"><i class="fas fa-arrow-left"></i></a> 
    <a class="navbar-brand ml-auto" style="color: #fff;">Curso: <?php echo $data['seccion']; ?></a>
        <div class="col-md-2">
            <input type="text" id="buscar" class="form-control" placeholder="Buscar...">
        </div>
    </div>
</nav>

<div class="container">
    <h1>Estudiantes(<?php echo $row['total']; ?>)</h1>
</div>

<?php
$sql = ("SELECT * FROM usuarios WHERE idRol = 3 AND seccion = '$idr' AND estado = 'Activo' ORDER BY namefull ASC");
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Apellidos y Nombres</th>
            <th scope="col">Usuario</th>
            <th scope="col">Cedula</th>
            <th scope="col">Correo</th>
            <th scope="col">Teléfono</th>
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
            <td><?php echo $data['usuario']; ?></td>
            <td><?php echo $data['cedula']; ?></td>
            <td><?php echo $data['correo']; ?></td>
            <td><?php echo $data['telefono']; ?></td>
            <td>
                <a href="modificar_alumno.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                    <i class="bi bi-trash"></i> Modificar
                </a>
                <select name="estado" id="estado_<?php echo $data['id']; ?>" class="btn btn-info" onchange="actualizarEstado(<?php echo $data['id']; ?>)">
                    <option value="Activo" <?php echo ($data['estado'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="Graduado" <?php echo ($data['estado'] == 'Graduado') ? 'selected' : ''; ?>>Graduado</option>
                    <option value="Retirado" <?php echo ($data['estado'] == 'Retirado') ? 'selected' : ''; ?>>Retirado</option>
                </select>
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

    function actualizarEstado(id) {
        var estado = document.getElementById('estado_' + id).value;
        
        // Crear una solicitud AJAX
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "action/usuarios/actualizar_estado.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function() {
            if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
                // Actualizar la página o mostrar mensaje de éxito
                location.reload();
            }
        }
        
        xhr.send("id=" + id + "&estado=" + estado);
    }
</script>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>