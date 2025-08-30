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
$cargo = $data['idRol'];
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="usuarios.php"><i class="fas fa-arrow-left"></i></a>
        <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Usuario</a>
    </div>
</nav>

<div class="container">

    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="namefull" placeholder="Nombre y Apellido" value="<?php echo $data['usuario']; ?>" required>
            <input type="password" class="form-control" name="clave" placeholder="Nueva Clave (dejar vacío para no cambiar)">
            <input type="number" class="form-control" name="cedula" placeholder="Cedula" value="<?php echo $data['cedula']; ?>" required>
            <input type="email" class="form-control" name="correo" placeholder="Correo" value="<?php echo $data['correo']; ?>" required>
            <input type="number" class="form-control" name="telefono" placeholder="Telefono" value="<?php echo $data['telefono']; ?>" required>

            <?php
            $sql = "SELECT * FROM roles WHERE id = 1 OR id = 4 OR id = 5 ORDER BY id = '$cargo' DESC";
            $query = mysqli_query($con, $sql);
            ?>

            <div class="mb-3">
                <select class="form-control" name="cargo">
                    <?php while ($row = mysqli_fetch_array($query)) { ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $cargo) ? 'selected' : ''; ?>>
                            <?php echo $row['descripcion']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <input type="reset" class="btn btn-secondary" value="Restaurar">
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                Actualizar Usuario
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

</div>

<?php
if (isset($_POST['usuario'])) {
    // Obtener el rol actual del usuario
    $sqlUserRol = "SELECT idRol FROM usuarios WHERE id='$id' LIMIT 1";
    $queryUserRol = mysqli_query($con, $sqlUserRol);
    $dataUserRol = mysqli_fetch_array($queryUserRol);
    $currentRole = $dataUserRol['idRol'];

    // Verificar cuántos administradores hay en la base de datos
    $sql = "SELECT COUNT(*) AS total_admins FROM usuarios WHERE idRol = 1";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);
    $total_admins = $row['total_admins'];

    if ($currentRole == 1 && $total_admins <= 1 && $_POST['cargo'] != 1) {
        // Si solo queda un administrador y se intenta cambiar el rol, no permitir la modificación
        echo "<h3>No puedes modificar el cargo del último administrador</h3>";
    } else {
        // Permitir la modificación
        $namefull = $_POST['namefull'];
        $cedula = $_POST['cedula'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $cargo = $_POST['cargo'];
        $clave = $_POST['clave'];

        // Si se proporciona una nueva contraseña, generar un hash seguro
        if (!empty($clave)) {
            $clave_hash = password_hash($clave, PASSWORD_DEFAULT);
            $update_password = ", `password`='$clave_hash'";
        } else {
            $update_password = ""; // No cambiar la contraseña
        }

        // Actualizar el usuario en la base de datos
        $insertar = "UPDATE `usuarios` 
                     SET `usuario`='$namefull', `cedula`='$cedula', `correo`='$correo', 
                         `telefono`='$telefono', `idRol`='$cargo' $update_password 
                     WHERE id='$id'";
        $ejecutar = mysqli_query($con, $insertar);

        if ($ejecutar) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al actualizar el usuario.<br></strong></h4></center>";
        }
    }
}
?>

<h1>Usuario</h1>

<?php
$sql = "SELECT usuarios.usuario, usuarios.cedula, usuarios.correo, usuarios.telefono, roles.descripcion AS cargo
        FROM usuarios 
        JOIN roles ON usuarios.idRol = roles.id
        WHERE usuarios.id = '$id'";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Nombre y Apellido</th>
                <th scope="col">Cargo</th>
                <th scope="col">Cedula</th>
                <th scope="col">Correo</th>
                <th scope="col">Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['usuario']; ?></td>
                    <td><?php echo $data['cargo']; ?></td>
                    <td><?php echo $data['cedula']; ?></td>
                    <td><?php echo $data['correo']; ?></td>
                    <td><?php echo $data['telefono']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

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