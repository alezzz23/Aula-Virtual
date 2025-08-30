<?php
require_once "vistas/parte_superior.php";
require_once "css/style.php";
require_once "action/config.php";
?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 2) { ?>

<?php
include('bd.php');
$id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
$sql = "SELECT * FROM usuarios WHERE id='$id' LIMIT 1";
$query = mysqli_query($con, $sql);
$data = mysqli_fetch_array($query);
$idr = $data['id'];
$cur = $data['seccion'];
$sexo = $data['sexo'];
$sql = "SELECT * FROM cursos WHERE id='$cur' LIMIT 1";
$query = mysqli_query($con, $sql);
$dat = mysqli_fetch_array($query);
?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <?php if ($rol == 1) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="curso_alumnos.php?id=<?php echo urlencode(encrypt($dat['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a>
        <?php } elseif ($rol == 2) { ?>
            <a class="navbar-brand ms-auto" style="color: #fff;" href="estudiantes.php"><i class="fas fa-arrow-left"></i></a>
        <?php } ?>
        <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Estudiante</a>
    </div>
</nav>

<div class="container">

    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="usuario" placeholder="Nombre del Usuario" value="<?php echo $data['usuario']; ?>" required>
            <input type="text" class="form-control" name="namefull" placeholder="Apellidos y Nombres" value="<?php echo $data['namefull']; ?>" required>
            <input type="number" class="form-control" name="cedula" placeholder="Cedula" value="<?php echo $data['cedula']; ?>" required>
            <select class="form-control" name="sexo">
                <option value="M" <?php echo ($sexo == "M") ? 'selected' : ''; ?>>Masculino</option>
                <option value="F" <?php echo ($sexo == "F") ? 'selected' : ''; ?>>Femenino</option>
            </select>
            <input type="date" class="form-control" name="fecha_nacimiento" placeholder="Fecha de Nacimiento" value="<?php echo $data['fecha_nacimiento']; ?>" required>
            <input type="email" class="form-control" name="correo" placeholder="Correo" value="<?php echo $data['correo']; ?>" required>
            <input type="number" class="form-control" name="telefono" placeholder="Telefono" value="<?php echo $data['telefono']; ?>" required>
            
            <!-- Checkbox para autorizar el cambio de contraseña -->
            <div class="form-check mt-3">
                <input type="checkbox" class="form-check-input" id="cambiarPassword" name="cambiarPassword">
                <label class="form-check-label" for="cambiarPassword">Cambiar contraseña a la cédula</label>
            </div>

            <input type="reset" class="btn btn-secondary" value="Restaurar">
        </div>

        <?php
        $sql = "SELECT * FROM cursos WHERE estado = 1 ORDER BY id = '$cur' DESC";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="mb-3">
            <label>Cursos:</label>
            <select class="form-control" name="curso">
                <?php while ($row = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $cur) ? 'selected' : ''; ?>>
                        <?php echo $row['seccion']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuarios">
                Actualizar Estudiante
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    <?php
    if (isset($_POST['usuarios'])) {
        $usuario = $_POST['usuario'];
        $namefull = $_POST['namefull'];
        $cedula = $_POST['cedula'];
        $sexo = $_POST['sexo'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $curso = $_POST['curso'];
        $cambiarPassword = isset($_POST['cambiarPassword']) ? true : false; // Verificar si el checkbox está marcado

        // Si el checkbox está marcado, generar un hash de la cédula para la contraseña
        if ($cambiarPassword) {
            $cedula_hash = password_hash($cedula, PASSWORD_DEFAULT);
            $update_password = ", `password`='$cedula_hash'";
        } else {
            $update_password = ""; // No cambiar la contraseña
        }

        // Actualizar el usuario en la base de datos
        $insertar = "UPDATE `usuarios` 
                     SET `usuario`='$usuario', `namefull`='$namefull', `cedula`='$cedula', `sexo`='$sexo', 
                        `fecha_nacimiento`='$fecha_nacimiento', `correo`='$correo', `telefono`='$telefono', `seccion`='$curso' $update_password 
                     WHERE id='$idr'";
        $ejecutar = mysqli_query($con, $insertar);

        if ($ejecutar) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al actualizar el usuario.<br></strong></h4></center>";
        }
    }
    ?>

</div>

<h1>Estudiante</h1>

<?php
$sql = "SELECT usuarios.usuario, usuarios.namefull, usuarios.cedula, usuarios.sexo, usuarios.fecha_nacimiento, usuarios.correo, usuarios.telefono, cursos.seccion 
        FROM usuarios 
        JOIN cursos ON cursos.id = usuarios.seccion 
        WHERE usuarios.id = '$idr'";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Usuario</th>
                <th scope="col">Apellidos y Nombres</th>
                <th scope="col">Cedula</th>
                <th scope="col">Sexo</th>
                <th scope="col">Fecha de Nacimiento</th>
                <th scope="col">Correo</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Curso</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['usuario']; ?></td>
                    <td><?php echo $data['namefull']; ?></td>
                    <td><?php echo $data['cedula']; ?></td>
                    <td><?php echo $data['sexo'] == 'M' ? 'Masculino' : ($data['sexo'] == 'F' ? 'Femenino' : 'Desconocido'); ?></td>
                    <td><?php echo $data['fecha_nacimiento']; ?></td>
                    <td><?php echo $data['correo']; ?></td>
                    <td><?php echo $data['telefono']; ?></td>
                    <td><?php echo $data['seccion']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php } else {
    echo "<h1>No eres Administrador</h1>";
    echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>";
} ?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"; ?>