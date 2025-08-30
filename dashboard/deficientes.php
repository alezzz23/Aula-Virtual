<?php
require_once "vistas/parte_superior.php"; 
require_once "css/style.php"; 
require_once "action/config.php"; 
include('bd.php');
?>

<?php
$rol = $_SESSION["s_idRol"];
if ($rol == 1 || $rol == 5) {
?>

<?php
// Consulta para obtener estudiantes, materias, curso y notas por debajo de 10 (incluyendo puntos adicionales)
$sql = "SELECT 
            usuarios.namefull AS alumno, 
            materias.materia, 
            cursos.seccion AS curso, 
            notas.total,
            notas.adicionales
        FROM notas 
        JOIN usuarios ON notas.alumno = usuarios.id 
        JOIN materias ON notas.idMa = materias.id 
        JOIN cursos ON notas.curso = cursos.id 
        WHERE (notas.total + notas.adicionales) < 10 AND usuarios.seccion = notas.curso AND usuarios.estado = 'Activo'
        ORDER BY curso, alumno, materia ASC";
$query = mysqli_query($con, $sql);

// Contar el total de estudiantes con notas por debajo de 10 (incluyendo puntos adicionales)
$totalEstudiantes = mysqli_num_rows($query);

if (!$query) {
    die("Error en la consulta: " . mysqli_error($con));
}
?>
<!--INICIO del cont principal-->
<link rel="stylesheet" href="css/style.php">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="ges_notas.php"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;">Deficientes</a> 
    </div>
</nav>

    <!-- Campo de búsqueda -->
    <div class="col-md-4 mb-3">
        <input type="text" id="buscar" class="form-control" placeholder="Buscar por cualquier campo...">
    </div>

    <!-- Contador de estudiantes -->
    <div class="col-md-12 mb-3">
        <p style="font-size: 1.5rem; font-weight: bold;">Total de Deficientes: <?php echo $totalEstudiantes; ?></p>
    </div>

    <!-- Verificar si hay resultados -->
    <?php if ($totalEstudiantes > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="tablaEstudiantes">
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>Materia</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Recorrer los resultados -->
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <?php
                        // Sumar los puntos adicionales a la nota
                        $nota_con_adicionales = $row['total'] + $row['adicionales'];
                        ?>
                        <tr>
                            <td><?php echo $row['alumno']; ?></td>
                            <td><?php echo $row['curso']; ?></td>
                            <td><?php echo $row['materia']; ?></td>
                            <td style="color: red;"><?php echo $nota_con_adicionales; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No hay estudiantes con notas por debajo de 10.</p>
    <?php endif; ?>

<!-- Script para el buscador -->
<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaEstudiantes tbody tr');

        rows.forEach(function(row) {
            var textoFila = row.innerText.toLowerCase();
            if (textoFila.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<?php } else { echo "<h1>No eres Administrador o Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<?php require_once "vistas/parte_inferior.php"; // Incluye el pie de página ?>