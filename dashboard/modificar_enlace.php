<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 2) { ?>

<?php
        include('bd.php');
        $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $sql = "SELECT * FROM enlace WHERE id='$id' LIMIT 1";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
        $idr = $data['id'];
    ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="actividades.php?id=<?php echo urlencode(encrypt($data['idMa'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>"><i class="fas fa-arrow-left"></i></a>  
    <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Enlace</a>
    </div>
</nav> 

<div class="container">

    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="descripcion" placeholder="Descripción" value="<?php echo $data['descripcion']; ?>" required>
            <input type="text" class="form-control" name="url" placeholder="Cambiar URL" value="<?php echo $data['url']; ?>" required>
        </div>

        <input type="reset" class="btn btn-secondary" value="Restaurar">

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                Actualizar Enlace
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    <?php
$con->set_charset("utf8mb4");

    if (isset($_POST['usuario'])) {
        $descrip = $_POST['descripcion'];
        $url = $_POST['url'];

        $insertar = "UPDATE `enlace` SET `url`='$url',`descripcion`='$descrip' WHERE id = '$idr'";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        }
    }
    ?>

</div>

    <h1>Página</h1>

    <?php
    $sql = ("SELECT * FROM enlace WHERE id = '$idr'");
    $query = mysqli_query($con, $sql);
    ?>

   <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Descripción</th>
                <th scope="col">URL</th>
                <th scope="col">Enlace</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
            <tr>
                <td><?php echo $data['descripcion']; ?></td>
                <td><?php echo $data['url']; ?></td>
                <td><a href="<?php echo $data['url']; ?>"><?php echo $data['descripcion']; ?></a></td>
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

<?php } else { echo "<h1>No eres Administrador o Profesor</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>