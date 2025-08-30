<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

    <link rel="stylesheet" href="css/style.php">

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if($rol == 1){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
    <div class="col-md-2">
                <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
    </div>
    </div>
</nav>

    <div class="container">

        <h1>Añadir Usuarios</h1>
        <form action="" name="ejemplo" method="post">
            <div class="form-group">
                <input type="text" name="namefull" class="form-control" placeholder="Nombre y Apellido" required>
                <input type="password" name="clave" class="form-control" placeholder="Clave" required>
                <input type="number" name="cedula" class="form-control" placeholder="Cedula" required>
                <input type="email" name="correo" class="form-control" placeholder="Correo" required>
                <input type="number" name="telefono" class="form-control" placeholder="Telefono" required>

            <?php
        $sql = "SELECT * FROM roles WHERE id = 1 OR id = 4 OR id = 5 ORDER BY descripcion ASC";
        $query = mysqli_query($con, $sql);
        ?>

        <div class="mb-3">
            <label>Cargo:</label>
            <select class="btn btn-info" name="cargo" required>
                <?php while ($data = mysqli_fetch_array($query)) { ?>
                <option value="<?php echo $data['id']; ?>"><?php echo $data['descripcion']; ?></option>
                <?php } ?>
            </select>
        </div>  

        <input type="reset" class="btn btn-secondary" value="Cancelar">
        </div>

            <div class="d-grid gap-2 col-12 mx-auto">
                <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                    Registrar Usuario <i class="bi bi-arrow-right-circle"></i>
                </button>
            </div>
        </form>

    </div>

    <?php
if (isset($_POST['usuario'])) {
    $namefull = $_POST['namefull'];
    $clave = $_POST['clave']; // Contraseña en texto plano
    $cedula = $_POST['cedula'];
    $correo = $_POST['correo'];
    $phone = $_POST['telefono'];
    $cargo = $_POST['cargo'];

    // Verificar si la cedula del usuario ya existe
    $verificar = "SELECT * FROM usuarios WHERE cedula = '$cedula'";
    $resultado_verificar = mysqli_query($con, $verificar);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        echo "<center><strong><h3>¡Cédula ya Registrada!</strong></h3></center>";
    } else {
        // Hash de la contraseña usando password_hash
        $clave_hash = password_hash($clave, PASSWORD_DEFAULT);

        // Insertar el nuevo usuario en la base de datos
        $insertar = "INSERT INTO usuarios (usuario, cedula, password, correo, telefono, idRol) 
                     VALUES ('$namefull', '$cedula', '$clave_hash', '$correo', '$phone', '$cargo')";
        $ejecutar = mysqli_query($con, $insertar);

        if ($ejecutar) {
            echo "<center><strong><h4>¡INSERCIÓN EXITOSA!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al registrar el usuario.<br></strong></h4></center>";
        }
    }
}
?>

    <?php
    $sql = "SELECT usuarios.id, usuarios.usuario, usuarios.cedula, usuarios.correo, usuarios.telefono, roles.descripcion AS cargo
    FROM usuarios 
    JOIN roles ON usuarios.idRol = roles.id
    WHERE idRol = 1 OR idRol = 4 OR idRol = 5 
    ORDER BY cargo,usuario ASC";
    $query = mysqli_query($con, $sql);
    $sq = ("SELECT COUNT(*) AS total FROM usuarios WHERE idRol = 1 OR idRol = 4 OR idRol = 5");
    $quer = mysqli_query($con, $sq);
    $row = mysqli_fetch_array($quer);
    ?>

<h1>Usuarios(<?php echo $row['total']?>)</h1>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Nombre y Apellido</th>
                <th scope="col">Cargo</th>
                <th scope="col">Cedula</th>
                <th scope="col">Correo</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaAdmins">
            <?php
            while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['usuario']; ?></td>
                    <td><?php echo $data['cargo']; ?></td>
                    <td><?php echo $data['cedula']; ?></td>
                    <td><?php echo $data['correo']; ?></td>
                    <td><?php echo $data['telefono']; ?></td>
                    <td>
                        <a href="action/usuarios/borrar_usuario.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger mb-1">
                            <i class="bi bi-trash"></i> Borrar
                        </a>
                        <a href="modificar_usuario.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success mb-1">
                            <i class="bi bi-trash"></i> Modificar
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaAdmins tr');

        rows.forEach(function(row) {
            var nombre = row.cells[0].innerText.toLowerCase();
            var cedula = row.cells[1].innerText.toLowerCase();
            var correo = row.cells[2].innerText.toLowerCase();
            var telefono = row.cells[3].innerText.toLowerCase();

            if (nombre.includes(value) || cedula.includes(value) || correo.includes(value) || telefono.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>
