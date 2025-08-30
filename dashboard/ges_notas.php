<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<style>
.nota-roja {
    color: red;
    font-weight: bold;
}
</style>

<link rel="stylesheet" href="css/style.php">

<?php
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1 || $rol == 5) { ?>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
            
            <div class="d-flex">
                <button class="btn btn-info me-2" onclick="restaurarColumnas()">Restaurar Columnas</button>
                <button class="btn btn-dark me-2" onclick="window.location.href='deficientes.php'">Deficientes</button>
                <button class="btn btn-danger" onclick="borrarSeleccionados()">Borrar</button>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Gestionar Notas</h1>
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
                <input type="text" id="buscarLapso" class="form-control" placeholder="Buscar Momento...">
            </div>
            <div class="col-md-2">
                <input type="text" id="buscarNota" class="form-control" placeholder="Buscar Nota...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col"><input type="checkbox" id="selectAll"></th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(1)"> Estudiante</th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(2)"> Materia</th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(3)"> Sección</th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(4)"> Lapsos</th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(5)"> Nota</th>
                    <th scope="col"><input type="checkbox" onclick="toggleColumn(6)">Acción</th>
                </tr>
            </thead>
            <tbody id="tablaNotas">
                <?php
                include('bd.php');
                $sql = ("SELECT notas.id, notas.alumno, notas.total, notas.adicionales, notas.lapso, materias.materia AS materia, usuarios.namefull AS estudiante, cursos.seccion AS curso 
                FROM notas 
                JOIN materias ON notas.idMa = materias.id 
                JOIN usuarios ON notas.alumno = usuarios.id 
                JOIN cursos ON notas.curso = cursos.id
                WHERE usuarios.seccion = notas.curso AND usuarios.estado = 'Activo' AND materias.estado = 1 AND cursos.estado = 1
                ORDER BY curso, estudiante, materia, lapso ASC");
                $query = mysqli_query($con, $sql);
                while ($dat = mysqli_fetch_array($query)) { 
                    $nota = $dat['total'] + $dat['adicionales']; // Sumar puntos adicionales
                    $claseNota = ($nota < 10) ? 'nota-roja' : ''; // Aplicar clase si la nota es menor que 10
                ?>
                    <tr>
                        <td><input type="checkbox" class="selectItem" value="<?php echo $dat['id']; ?>"></td>
                        <td><?php echo $dat['estudiante']; ?></td>
                        <td><?php echo $dat['materia']; ?></td>
                        <td><?php echo $dat['curso']; ?></td>
                        <td><?php echo $dat['lapso']; ?></td>
                        <td class="<?php echo $claseNota; ?>"><?php echo $nota; ?></td>
                        <td>
                            <a href="modificar_nota.php?id=<?php echo urlencode(encrypt($dat['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                                <i class="bi bi-trash"></i> Modificar
                            </a>
                        </td>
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
            var buscarLapso = document.getElementById('buscarLapso').value.toLowerCase();
            var buscarNota = document.getElementById('buscarNota').value.toLowerCase();
            var rows = document.querySelectorAll('#tablaNotas tr');

            rows.forEach(function(row) {
                var alumno = row.cells[1].innerText.toLowerCase();
                var materia = row.cells[2].innerText.toLowerCase();
                var curso = row.cells[3].innerText.toLowerCase();
                var lapso = row.cells[4].innerText.toLowerCase();
                var nota = row.cells[5].innerText.toLowerCase();

                if (
                    alumno.includes(buscarAlumno) &&
                    materia.includes(buscarMateria) &&
                    curso.includes(buscarCurso) &&
                    lapso.includes(buscarLapso) &&
                    nota.includes(buscarNota)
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
        document.getElementById('buscarLapso').addEventListener('keyup', filtrar);
        document.getElementById('buscarNota').addEventListener('keyup', filtrar);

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

            if (selected.length > 0 && confirm("¿Estás seguro de que deseas borrar las notas seleccionadas?")) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "action/notas/borrar_notaselct.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        alert(xhr.responseText);
                        location.reload();
                    } else {
                        alert("Error al borrar las notas seleccionadas.");
                    }
                };
                xhr.send("ids=" + JSON.stringify(selected));
            }
        }
    </script>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>