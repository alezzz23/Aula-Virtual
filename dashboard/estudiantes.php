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
$sqlPermiso1 = "SELECT guia FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso1 = mysqli_query($con, $sqlPermiso1);
$permisoData1 = mysqli_fetch_array($queryPermiso1);
$guia = $permisoData1['guia'];
?>

<?php if ($rol == 2 && $guia): ?>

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
                <input type="email" class="form-control" name="correo" placeholder="Correo" required>
                <input type="number" class="form-control" name="telefono" placeholder="Telefono" required>
                <input type="date" class="form-control" name="fecha_nacimiento" placeholder="Fecha de Nacimiento" required>
                <input type="reset" class="btn btn-secondary" value="Cancelar">
            </div>

            <?php
            $sql = "SELECT cursos.id, cursos.seccion AS curso
                    FROM prof_guia 
                    JOIN cursos ON cursos.id = prof_guia.curso
                    WHERE prof_guia.usuario = '$userId' AND cursos.estado = 1
                    ORDER BY cursos.seccion ASC";
            $query = mysqli_query($con, $sql);
            ?>

            <div class="mb-3">
                <label>Cursos:</label>
                <select class="btn btn-info" name="curso" required>
                    <?php while ($data = mysqli_fetch_array($query)) { ?>
                        <option value="<?php echo $data['id']; ?>"><?php echo $data['curso']; ?></option>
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
        $correo = $_POST['correo'];
        $phone = $_POST['telefono'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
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
    ?>

    <?php
    $sql = "SELECT COUNT(*) AS total FROM usuarios 
            JOIN cursos ON usuarios.seccion = cursos.id
            JOIN prof_guia ON cursos.id = prof_guia.curso
            WHERE idRol = 3 AND prof_guia.usuario = '$userId' AND usuarios.estado = 'Activo'";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($query);
    ?>

    <h1>Estudiantes (<?php echo $row['total']; ?>)</h1>
    <form id="enviarTareasForm" action="" method="post">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Apellidos y Nombres</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Curso</th>
                        <th scope="col">Cédula</th>
                        <th scope="col">Sexo</th>
                        <th scope="col">Fecha de Nacimiento</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody id="tablaAlumnos">
                    <?php
                    $buscar = isset($_POST['buscar']) ? $_POST['buscar'] : '';
                    $sql = "SELECT prof_guia.usuario, usuarios.fecha_nacimiento, usuarios.id, usuarios.usuario, usuarios.namefull, usuarios.cedula, usuarios.sexo, usuarios.correo, usuarios.telefono, cursos.seccion 
                            FROM usuarios
                            JOIN cursos ON cursos.id = usuarios.seccion
                            JOIN prof_guia ON cursos.id = prof_guia.curso
                            WHERE idRol = 3 AND prof_guia.usuario = '$userId' AND 
                                  (usuarios.namefull LIKE '%$buscar%' OR usuarios.cedula LIKE '%$buscar%' OR usuarios.correo LIKE '%$buscar%' OR cursos.seccion LIKE '%$buscar%')
                            ORDER BY cursos.seccion, usuarios.namefull ASC";
                    $query = mysqli_query($con, $sql);
                    while ($data = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td><?php echo $data['namefull']; ?></td>
                            <td><?php echo $data['usuario']; ?></td>
                            <td><?php echo $data['seccion']; ?></td>
                            <td><?php echo $data['cedula']; ?></td>
                            <td><?php echo $data['sexo'] == 'M' ? 'Masculino' : ($data['sexo'] == 'F' ? 'Femenino' : 'Desconocido'); ?></td>
                            <td><?php echo $data['fecha_nacimiento']; ?></td>
                            <td><?php echo $data['correo']; ?></td>
                            <td><?php echo $data['telefono']; ?></td>
                            <td>
                                <a href="modificar_alumno.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-success">
                                    <i class="bi bi-trash"></i> Modificar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </form>
<?php else: ?>
    <h1>No tienes permiso a este apartado</h1>
    <h3>En nombre de Dios te ordeno a salir de aquí >:(</h3>
<?php endif; ?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"; ?>