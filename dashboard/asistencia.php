<?php 
require_once "vistas/parte_superior.php";
require_once "css/style.php";
require_once "action/config.php";

if ($rol == 1 || $rol == 2 || $rol == 4) { 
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

<link href="css/style.php" rel="stylesheet">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <?php if ($rol == 2) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="docentes.php"><i class="fas fa-arrow-left"></i></a> 
        <?php } elseif ($rol == 1) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="materias.php"><i class="fas fa-arrow-left"></i></a>
            <?php } elseif ($rol == 4) { ?>
                <a class="navbar-brand ms-auto" style="color: #fff;" href="asistencias_materias.php"><i class="fas fa-arrow-left"></i></a>
        <?php } ?>
        <a class="navbar-brand mx-auto" style="color: #fff;"><h2><?php echo $row['materia']; ?>: <?php echo $row['seccion']; ?></h2></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;" href="dat_asistencia.php?id=<?php echo urlencode(encrypt($row['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Asistencia</a>
    </div>
</nav>

<?php
    $prof = $_SESSION["s_usuario"];
    $sql = "SELECT * FROM usuarios WHERE seccion = '$curso_id' AND idrol = 3 AND estado = 'Activo' ORDER BY namefull ASC";
    $query = mysqli_query($con, $sql);
?>

<h1>Registro De Asistencia</h1>

<div class="container">
    <div class="mb-3">
        <input type="text" class="form-control" id="buscar" placeholder="Buscar por ID o nombre...">
    </div>
</div>

<div class="table-responsive">
    <form id="formAsistencia" action="action/asistencia/asistencia.php" method="post">
        <Label>Registro:
        <input type="number" value="1" name="registro" min="1" max="20">
        </Label>
        <input type="hidden" name="materia_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="curso_id" value="<?php echo $row['curso']; ?>">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Estudiante</th>
                    <th scope="col">Asistencia</th>
                </tr>
            </thead>
            <tbody id="tablaAlumnos">
                <?php 
                $index = 1;
                while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $index++;?></td>
                        <td><?php echo $data['namefull']; ?></td>
                        <td>
                            <input type="hidden" name="usuarios[]" value="<?php echo $data['id']; ?>">
                            <label class="btn btn-success">
                                <input type="radio" class="asistencia" name="asistencia_<?php echo $data['id']; ?>" value="1"> Asistente
                            </label>
                            <label class="btn btn-danger">
                                <input type="radio" class="asistencia" name="asistencia_<?php echo $data['id']; ?>" value="0"> Ausente
                            </label>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <button type="submit" id="guardarAsistencia" class="btn btn-primary" style="display: none;">Guardar Asistencia</button>
    </form>
</div>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaAlumnos tr');

        rows.forEach(function(row) {
            var id = row.cells[0].innerText.toLowerCase();
            var nombre = row.cells[1].innerText.toLowerCase();

            if (id.includes(value) || nombre.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    const radios = document.querySelectorAll('.asistencia');
    const button = document.getElementById('guardarAsistencia');

    function checkAllSelected() {
        const allSelected = Array.from(radios).filter(radio => radio.checked).length > 0;
        button.style.display = allSelected ? 'block' : 'none';
    }

    radios.forEach(radio => {
        radio.addEventListener('change', checkAllSelected);
    });
</script>

<?php 
} else { 
    echo "<h1>No eres Administrador, Coordinador o Profesor</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; 
}

require_once "vistas/parte_inferior.php";?>