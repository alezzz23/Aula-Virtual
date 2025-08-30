<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if($rol == 1){ ?>

<body>

<?php
        include('bd.php');
        $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $sql = "SELECT * FROM cursos WHERE id='$id' LIMIT 1";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="cursos.php"><i class="fas fa-arrow-left"></i></a>
    <a class="navbar-brand ml-auto" style="color: #fff;">Modificar Curso</a>
    </div>
</nav>

<div class="container">

    <form action="" name="ejemplo" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" name="curso" placeholder="Curso" maxlength="100" value="<?php echo $data['seccion']; ?>" required>
            <input type="reset" class="btn btn-secondary" value="Restaurar">
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                Actualizar Curso
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    </div>

    <?php
    if (isset($_POST['usuario'])) {
        $curso = $_POST['curso'];

        $verificar = "SELECT * FROM cursos WHERE seccion = '$curso'";
        $resultado_verificar = mysqli_query($con, $verificar);
        
        if (mysqli_num_rows($resultado_verificar) > 0) {
            echo "<center><strong><h3>¡El Curso ya existe!<br></strong></h3></center>";
        } else {
        $insertar = "UPDATE `cursos` SET `seccion`='$curso' WHERE id = '$id'";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        }
    }
}
    ?>

    <h1>Curso</h1>

    <?php
    $sql = ("SELECT * FROM cursos WHERE id = '$id'");
    $query = mysqli_query($con, $sql);
    ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Sección</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
            <tr>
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

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>
