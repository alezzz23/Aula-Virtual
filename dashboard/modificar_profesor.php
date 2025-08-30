<?php
require_once "vistas/parte_superior.php";
require_once "css/style.php";
require_once "action/config.php";
?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1) { ?>

<body>

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT * FROM usuarios WHERE id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$data = mysqli_fetch_array($query);
$idr = $data['idRol'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <?php if ($idr == 1) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="usuarios.php"><i class="fas fa-arrow-left"></i></a>
        <?php } elseif ($idr == 2) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="profesores.php"><i class="fas fa-arrow-left"></i></a>
        <?php } ?>
        <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Profesor</a>
    </div>
</nav>

<div class="container">

    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="namefull" placeholder="Nombre y Apellido" value="<?php echo $data['usuario']; ?>" required>
            <input type="password" class="form-control" name="clave" placeholder="Nueva Contraseña (dejar vacío para no cambiar)">
            <input type="number" class="form-control" name="cedula" placeholder="Cedula" value="<?php echo $data['cedula']; ?>" required>
            <input type="email" class="form-control" name="correo" placeholder="Correo" value="<?php echo $data['correo']; ?>" required>
            <input type="number" class="form-control" name="telefono" placeholder="Telefono" value="<?php echo $data['telefono']; ?>" required>
            <input type="reset" class="btn btn-secondary" value="Restaurar">
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                Actualizar Profesor
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

</div>

<?php
if (isset($_POST['usuario'])) {
    $namefull = $_POST['namefull'];
    $clave = $_POST['clave'];
    $cedula = $_POST['cedula'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    // Si se proporciona una nueva contraseña, generar un hash seguro
    if (!empty($clave)) {
        $clave_hash = password_hash($clave, PASSWORD_DEFAULT);
        $update_password = ", `password`='$clave_hash'";
    } else {
        $update_password = ""; // No cambiar la contraseña
    }

    // Actualizar el profesor en la base de datos
    $insertar = "UPDATE `usuarios` 
                 SET `usuario`='$namefull', `cedula`='$cedula', `correo`='$correo', 
                     `telefono`='$telefono' $update_password 
                 WHERE id='$id'";
    $ejecutar = mysqli_query($con, $insertar);

    if ($ejecutar) {
        echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
    } else {
        echo "<center><strong><h4>Error al actualizar el profesor.<br></strong></h4></center>";
    }
}

if (isset($_POST['toggle_guia'])) {
    $id = $_POST['id'];
    $estado_guia = $_POST['estado_guia'];
    $guia_estado = $estado_guia ? 0 : 1;

    $update_guia = "UPDATE usuarios SET guia = $guia_estado WHERE id = '$id'";
    mysqli_query($con, $update_guia);
}

if (isset($_POST['eliminar_curso'])) {
    $curso_id = $_POST['curso_id'];
    $delete_curso = "DELETE FROM usuarios_cursos WHERE usuario_id = '$id' AND curso_id = '$curso_id'";
    mysqli_query($con, $delete_curso);
}
?>

<h1>Profesor</h1>

<?php
$sql = "SELECT * FROM usuarios WHERE id = '$id'";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Nombre y Apellido</th>
                <th scope="col">Cedula</th>
                <th scope="col">Correo</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Profesor guia</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['usuario']; ?></td>
                    <td><?php echo $data['cedula']; ?></td>
                    <td><?php echo $data['correo']; ?></td>
                    <td><?php echo $data['telefono']; ?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                            <input type="hidden" name="estado_guia" value="<?php echo $data['guia']; ?>">
                            <input type="hidden" name="buscar" value="<?php echo isset($_POST['buscar']) ? $_POST['buscar'] : ''; ?>">
                            <button type="submit" name="toggle_guia" class="btn btn-<?php echo $data['guia'] ? 'danger' : 'success'; ?> btn-sm">
                                <?php echo $data['guia'] ? 'Deshabilitar' : 'Habilitar'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
$sqlPermiso = "SELECT guia FROM usuarios WHERE id = '$id' LIMIT 1";
$queryPermiso = mysqli_query($con, $sqlPermiso);
$permisoData = mysqli_fetch_array($queryPermiso);
$guia = $permisoData['guia'];
?>

<?php if ($guia) { ?>

<form action="" name="ejemplo" method="post">
    <?php
    $sql = "SELECT * FROM cursos ORDER BY seccion DESC";
    $query = mysqli_query($con, $sql);
    ?>

    <div class="mb-3">
        <label>Cursos:</label>
        <select class="btn btn-info" name="curso[]" multiple required>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <option value="<?php echo $data['id']; ?>"><?php echo $data['seccion']; ?></option>
            <?php } ?>
        </select>

        <button type="submit" class="btn btn-primary mt-3 mb-2" name="guia_curso">Registrar Curso</button>
    </div>
</form>

<?php
if (isset($_POST['guia_curso'])) {
    $cursos = $_POST['curso'];
    foreach ($cursos as $curso) {
        // Verificar si el curso ya existe para el usuario
        $verificar = "SELECT * FROM `prof_guia` WHERE `usuario`='$id' AND `curso`='$curso'";
        $resultado = mysqli_query($con, $verificar);

        // Verificar si el curso ya existe para otro usuario
        $verificar_otro = "SELECT * FROM `prof_guia` WHERE `curso`='$curso' AND `usuario` != '$id'";
        $resultado_otro = mysqli_query($con, $verificar_otro);

        if (mysqli_num_rows($resultado) == 0 && mysqli_num_rows($resultado_otro) == 0) {
            // Si no existe, insertar el curso
            $insertar = "INSERT INTO `prof_guia` (`usuario`, `curso`) VALUES ('$id', '$curso')";
            $ejecutar = mysqli_query($con, $insertar);
            if ($ejecutar) {
                echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
            }
        } else {
            echo "<center><strong><h3>El curso ya está asignado.<br></strong></h3></center>";
        }
    }
}
?>

<?php
$sql = "SELECT prof_guia.id, cursos.id AS curso_id, cursos.seccion AS curso
        FROM prof_guia 
        JOIN cursos ON prof_guia.curso = cursos.id
        WHERE prof_guia.usuario = '$id'";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Curso</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['curso']; ?></td>
                    <td>
                        <a href="action/cursos/borrar_profguia.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Borrar
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php } ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

<?php } else {
    echo "<h1>No eres Administrador</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>";
} ?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"; ?>