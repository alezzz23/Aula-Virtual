<?php require_once "vistas/parte_superior.php" ?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php" ?>

<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">

<?php
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1 || $rol == 4) { ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>
        <div class="d-flex">
        <button class="btn btn-info" onclick="restaurarColumnas()">Restaurar Columnas</button>
        <button class="btn btn-warning" onclick="window.location.href='asistenciatotal.php'">Total</button>
        <button class="btn btn-light" onclick="window.location.href='pase.php'">Pases</button>
        <button class="btn btn-danger" onclick="borrarSeleccionados()">Borrar</button>
        </div>
    </div>
</nav>

<div class="container">
    <h1>Gestionar Asistencias</h1>
    <div class="row mb-3">
        <div class="col-md-2">
            <input type="text" id="buscarAlumno" class="form-control" placeholder="Buscar Estudiante...">
        </div>
        <div class="col-md-2">
            <input type="text" id="buscarMateria" class="form-control" placeholder="Buscar Materia...">
        </div>
        <div class="col-md-2">
            <input type="text" id="buscarCurso" class="form-control" placeholder="Buscar Sección...">
        </div>
        <div class="col-md-2">
            <input type="text" id="buscarAsistencia" class="form-control" placeholder="Buscar Asistencia...">
        </div>
        <div class="col-md-2">
            <input type="text" id="buscarFecha" class="form-control" placeholder="Buscar Fecha...">
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col"><input type="checkbox" id="selectAll"></th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(1)"> Estudiante</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(2)"> Sección</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(3)"> Materia</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(4)"> Asistencia</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(5)"> Observaciones</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(6)"> Registro</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(7)"> Fecha</th>
                <th scope="col"><input type="checkbox" onclick="toggleColumn(8)">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaAsistencias">
        <?php
        include('bd.php');
        $sql = ("SELECT asistencia.id, asistencia.registro, asistencia.asistencia, asistencia.comentario, asistencia.fecha, materias.materia, usuarios.namefull AS alumno, cursos.seccion AS curso
        FROM asistencia 
        JOIN materias ON asistencia.materia_id = materias.id 
        JOIN usuarios ON asistencia.usuario_id = usuarios.id 
        JOIN cursos ON asistencia.curso_id = cursos.id 
        WHERE usuarios.seccion = asistencia.curso_id AND usuarios.estado = 'Activo' AND materias.estado = 1 AND cursos.estado = 1
        ORDER BY asistencia.fecha DESC");
        $query = mysqli_query($con, $sql);
        while ($dat = mysqli_fetch_array($query)) { 
        ?>
            <tr>
                <td><input type="checkbox" class="selectItem" value="<?php echo $dat['id']; ?>"></td>
                <td><?php echo $dat['alumno']; ?></td>
                <td><?php echo $dat['curso']; ?></td>
                <td><?php echo $dat['materia']; ?></td>
                <td><?php echo $dat['asistencia'] == 1 ? 'Asistente' : 'Ausente'; ?></td>
                <td><?php echo $dat['comentario']; ?></td>
                <td><?php echo $dat['registro']; ?></td>
                <td><?php echo $dat['fecha']; ?></td>
                <td><a href="modificar_asistencia.php?id=<?php echo urlencode(encrypt($dat['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                            <i class="bi bi-trash"></i> Modificar</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script>
    function filtrar() {
        var buscarAlumno = document.getElementById('buscarAlumno').value.toLowerCase();
        var buscarMateria = document.getElementById('buscarMateria').value.toLowerCase();
        var buscarCurso = document.getElementById('buscarCurso').value.toLowerCase();
        var buscarAsistencia = document.getElementById('buscarAsistencia').value.toLowerCase();
        var buscarFecha = document.getElementById('buscarFecha').value.toLowerCase();
        var rows = document.querySelectorAll('#tablaAsistencias tr');

        rows.forEach(function(row) {
            var alumno = row.cells[1].innerText.toLowerCase();
            var materia = row.cells[3].innerText.toLowerCase();
            var curso = row.cells[2].innerText.toLowerCase();
            var asistencia = row.cells[4].innerText.toLowerCase();
            var fecha = row.cells[7].innerText.toLowerCase();

            if (
                alumno.includes(buscarAlumno) &&
                materia.includes(buscarMateria) &&
                curso.includes(buscarCurso) &&
                asistencia.includes(buscarAsistencia) &&
                fecha.includes(buscarFecha)
            ) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.getElementById('buscarAlumno').addEventListener('keyup', filtrar);
    document.getElementById('buscarMateria').addEventListener('keyup', filtrar);
    document.getElementById('buscarCurso').addEventListener('keyup', filtrar);
    document.getElementById('buscarAsistencia').addEventListener('keyup', filtrar);
    document.getElementById('buscarFecha').addEventListener('keyup', filtrar);

    function toggleColumn(columnIndex) {
        var table = document.querySelector('table');
        var rows = table.rows;
        for (var i = 0; i < rows.length; i++) {
            var cells = rows[i].cells;
            if (cells.length > columnIndex) {
                var cell = cells[columnIndex];
                if (cell.style.display === 'none') {
                    cell.style.display = '';
                } else {
                    cell.style.display = 'none';
                }
            }
        }
    }

    function restaurarColumnas() {
        var table = document.querySelector('table');
        var rows = table.rows;
        for (var i = 0; i < rows.length; i++) {
            var cells = rows[i].cells;
            for (var j = 0; j < cells.length; j++) {
                cells[j].style.display = '';
            }
        }
    }

    document.getElementById('selectAll').addEventListener('click', function() {
        var checkboxes = document.querySelectorAll('.selectItem');
        for (var checkbox of checkboxes) {
            if (checkbox.closest('tr').style.display !== 'none') {
                checkbox.checked = this.checked;
            }
        }
    });

    function borrarSeleccionados() {
        var selected = [];
        var checkboxes = document.querySelectorAll('.selectItem:checked');
        for (var checkbox of checkboxes) {
            selected.push(checkbox.value);
        }

        if (selected.length > 0 && confirm("¿Estás seguro de que deseas borrar las asistencias seleccionadas?")) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "action/asistencia/borrar_asistencias.php", true); // Asegúrate de que la ruta es correcta
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function () {
                if (xhr.status === 200) {
                    alert(xhr.responseText);
                    location.reload();
                } else {
                    alert("Error al borrar las asistencias seleccionadas.");
                }
            };
            xhr.send("ids=" + JSON.stringify(selected));
        }
    }
</script>

<?php } else { echo "<h1>No eres Administrador o Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php" ?>
