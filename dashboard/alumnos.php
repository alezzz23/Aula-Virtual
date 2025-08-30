<?php
require_once "vistas/parte_superior.php";
require_once "css/style.php";
require_once "action/config.php";
?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<body>
<?php
include('bd.php');
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1) { ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>
        <div class="col-md-3">
            <form method="POST" action="" class="d-flex">
                <input type="text" class="form-control" id="buscar" name="buscar" placeholder="Buscar..." value="<?php echo isset($_POST['buscar']) ? $_POST['buscar'] : ''; ?>">
                <button type="submit" class="btn btn-info ms-2">Buscar</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    <h1>Añadir Estudiantes</h1>
    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="usuario" placeholder="Nombre del Usuario" required>
            <input type="text" class="form-control" name="namefull" placeholder="Apellidos y Nombres" required>
            <input type="number" class="form-control" name="cedula" placeholder="Cedula" required>
            <select class="form-control" name="sexo" required>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
            </select>
            <input type="date" class="form-control" name="fecha_nacimiento" placeholder="Fecha de Nacimiento" required>
            <input type="email" class="form-control" name="correo" placeholder="Correo" required>
            <input type="number" class="form-control" name="telefono" placeholder="Telefono" required>
            <input type="reset" class="btn btn-secondary" value="Cancelar">
        </div>

        <?php
        $sql = "SELECT * FROM cursos ORDER BY seccion ASC";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="mb-3">
            <label>Cursos:</label>
            <select class="btn btn-info" name="curso" required>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $data['id']; ?>"><?php echo $data['seccion']; ?></option>
                <?php } ?>
            </select>
        </div>

        <?php
        $sql = "SELECT * FROM roles WHERE id = 3";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
        $idr = $data['id'];
        ?>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="alumno">
                Registrar Usuario
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>
</div>

<?php
if (isset($_POST['alumno'])) {
    $namefull = $_POST['namefull'];
    $usuario = $_POST['usuario'];
    $cedula = $_POST['cedula'];
    $sexo = $_POST['sexo'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $correo = $_POST['correo'];
    $phone = $_POST['telefono'];
    $curso = $_POST['curso'];
    $cargo = $idr;

    // Verificar si la cédula ya está registrada
    $verificar_cedula = "SELECT * FROM usuarios WHERE cedula = '$cedula'";
    $resultado_verificar = mysqli_query($con, $verificar_cedula);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        echo "<center><strong><h3>¡Cédula ya registrada!<br></strong></h3></center>";
    } else {
        // Generar un hash seguro para la contraseña (usando la cédula como contraseña inicial)
        $clave_hash = password_hash($cedula, PASSWORD_DEFAULT);

        // Insertar el nuevo estudiante en la base de datos
        $insertar = "INSERT INTO usuarios (usuario, namefull, cedula, sexo, fecha_nacimiento, password, correo, telefono, idRol, seccion) 
                     VALUES ('$usuario', '$namefull', '$cedula', '$sexo', '$fecha_nacimiento', '$clave_hash', '$correo', '$phone', '$cargo', '$curso')";
        $ejecutar = mysqli_query($con, $insertar);

        if ($ejecutar) {
            echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al registrar el usuario.<br></strong></h4></center>";
        }
    }
}

if (isset($_POST['toggle_tareas'])) {
    $id = $_POST['id'];
    $estado_actual = $_POST['estado_actual'];
    $nuevo_estado = $estado_actual ? 0 : 1;

    $update = "UPDATE usuarios SET enviar_tareas = $nuevo_estado WHERE id = '$id'";
    mysqli_query($con, $update);
}

if (isset($_POST['toggle_notas'])) {
    $id = $_POST['id'];
    $estado_notas = $_POST['estado_notas'];
    $notas_estado = $estado_notas ? 0 : 1;

    $update_notas = "UPDATE usuarios SET ver_notas = $notas_estado WHERE id = '$id'";
    mysqli_query($con, $update_notas);
}
?>

<?php
$sql = "SELECT COUNT(*) AS total
FROM usuarios 
JOIN cursos ON cursos.id = usuarios.seccion
WHERE usuarios.idRol = 3 AND cursos.estado = 1 AND usuarios.estado = 'Activo'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<h1>Estudiantes (<?php echo $row['total']; ?>)</h1>
<form id="enviarTareasForm" action="" method="post">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Nombre y Apellido</th>
                    <th scope="col">Curso</th>
                    <th scope="col">Envio de Tareas</th>
                    <th scope="col">Ver Notas</th>
                </tr>
            </thead>
            <tbody id="tablaAlumnos">
                <?php
                $buscar = isset($_POST['buscar']) ? $_POST['buscar'] : '';
                $sql = "SELECT usuarios.id, usuarios.ver_notas, usuarios.enviar_tareas, usuarios.namefull, usuarios.cedula, usuarios.correo, usuarios.telefono, cursos.seccion 
                        FROM usuarios
                        JOIN cursos ON cursos.id = usuarios.seccion
                        WHERE idRol = 3 AND usuarios.estado = 'Activo' AND cursos.estado = 1 AND (usuarios.namefull LIKE '%$buscar%' OR usuarios.cedula LIKE '%$buscar%' OR usuarios.correo LIKE '%$buscar%' OR cursos.seccion LIKE '%$buscar%')
                        ORDER BY seccion, usuario ASC";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['namefull']; ?></td>
                        <td><?php echo $data['seccion']; ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                                <input type="hidden" name="estado_actual" value="<?php echo $data['enviar_tareas']; ?>">
                                <input type="hidden" name="buscar" value="<?php echo isset($_POST['buscar']) ? $_POST['buscar'] : ''; ?>">
                                <button type="submit" name="toggle_tareas" class="btn btn-<?php echo $data['enviar_tareas'] ? 'danger' : 'success'; ?> btn-sm">
                                    <?php echo $data['enviar_tareas'] ? 'Deshabilitar' : 'Habilitar'; ?>
                                </button>
                            </form>
                        </td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                                <input type="hidden" name="estado_notas" value="<?php echo $data['ver_notas']; ?>">
                                <input type="hidden" name="buscar" value="<?php echo isset($_POST['buscar']) ? $_POST['buscar'] : ''; ?>">
                                <button type="submit" name="toggle_notas" class="btn btn-<?php echo $data['ver_notas'] ? 'danger' : 'success'; ?> btn-sm">
                                    <?php echo $data['ver_notas'] ? 'Deshabilitar' : 'Habilitar'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</form>

</body>
</html>

<?php } else {
    echo "<h1>No eres Administrador</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>";
} ?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"; ?>