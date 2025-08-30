<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 2 || $rol == 3 || $rol == 4 || $rol == 5) { ?>

    <?php
    include('bd.php');
    $sql = "SELECT * FROM usuarios WHERE id='$userId' LIMIT 1";
    $query = mysqli_query($con, $sql);
    $data = mysqli_fetch_array($query);
    $cargo = $data['idRol'];
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a>
            <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Usuario</a>
        </div>
    </nav>

    <div class="container">

        <form action="" name="ejemplo" method="post">
            <div class="mb-3">
                <!-- Campo de nombre de usuario deshabilitado -->
                <input type="text" class="form-control" name="usuario" placeholder="Nombre de Usuario" value="<?php echo $data['usuario']; ?>" disabled>
                <input type="password" class="form-control" name="clave" placeholder="Nueva Clave (dejar vacío para no cambiar)">
                <input type="email" class="form-control" name="correo" placeholder="Correo" value="<?php echo $data['correo']; ?>" required>
                <input type="number" class="form-control" name="telefono" placeholder="Telefono" value="<?php echo $data['telefono']; ?>" required>

                <input type="reset" class="btn btn-secondary" value="Restaurar">
            </div>

            <div class="d-grid gap-2 col-12 mx-auto">
                <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuarios">
                    Actualizar Usuario
                    <i class="bi bi-arrow-right-circle"></i>
                </button>
            </div>
        </form>

    </div>

    <?php
    if (isset($_POST['usuarios'])) {
        $clave = $_POST['clave'];
        $correo = mysqli_real_escape_string($con, $_POST['correo']);
        $telefono = mysqli_real_escape_string($con, $_POST['telefono']);

        if (!empty($clave)) {
            $clave_hash = password_hash($clave, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET correo=?, telefono=?, password=? WHERE id=?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $correo, $telefono, $clave_hash, $userId);
        } else {
            $sql = "UPDATE usuarios SET correo=?, telefono=? WHERE id=?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "ssi", $correo, $telefono, $userId);
        }

        if (mysqli_stmt_execute($stmt)) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al actualizar el usuario.<br></strong></h4></center>";
        }
        mysqli_stmt_close($stmt);
    }
    ?>

    <h1>Usuario</h1>

    <?php
    $sql = "SELECT *
            FROM usuarios 
            WHERE id = '$userId'";
    $query = mysqli_query($con, $sql);
    ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Usuario</th>
                    <th scope="col">Cedula</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Teléfono</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $data['usuario']; ?></td>
                        <td><?php echo $data['cedula']; ?></td>
                        <td><?php echo $data['correo']; ?></td>
                        <td><?php echo $data['telefono']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { 
    echo "<h1>No tienes permiso de ingresar a este apartado</h1>";
    echo "<h3>En nombre de Dios te ordeno a salir de aquí >:( </h3>"; 
} ?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>