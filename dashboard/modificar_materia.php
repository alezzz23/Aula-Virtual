<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if($rol == 1){ ?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="materias.php"><i class="fas fa-arrow-left"></i></a> 
    </div>
</nav>

<div class="container">

    <h1>Modificar Materia</h1>

    <?php
        include('bd.php');
        $id = decrypt($_GET['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD);
        $sql = "SELECT * FROM materias WHERE id='$id' LIMIT 1";
        $query = mysqli_query($con, $sql);
        $data = mysqli_fetch_array($query);
        $idr = $data['id'];
        $cur = $data['curso'];
        $doc = $data['profesor'];
    ?>

    <form action="" name="ejemplo" method="post">
        <div class="form-group">
            <Label style="color: #000000;">Materia:</Label>
            <input type="text" name="materia" class="form-control" placeholder="Nombre de la Materia" value="<?php echo $data['materia']; ?>" required>
        </div>

        <div class="form-group">
            <label style="color: #000000;">Curso:</label>
            <select class="form-control" name="curso" required>
                <?php
                include('bd.php');
                $sql = "SELECT * FROM cursos WHERE estado = 1 ORDER BY id = '$cur' DESC";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $data['id']; ?>"><?php echo $data['seccion']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label style="color: #000000;">Docente:</label>
            <select class="form-control" name="prof" required>
                <?php
                $sql = "SELECT * FROM usuarios WHERE idRol = 2 ORDER BY id = '$doc' DESC ";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) { ?>
                    <option value="<?php echo $data['id']; ?>"><?php echo $data['usuario']; ?></option>
                <?php } ?>
            </select>
        </div>

        <input type="reset" class="btn btn-secondary" value="Restaurar">

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="materias">
                Actualizar Materia <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>

    <?php
    if (isset($_POST['materias'])) {
        $materia = $_POST['materia'];
        $prof = $_POST['prof'];
        $curso = $_POST['curso'];

        $insertar = "UPDATE `materias` SET `materia`='$materia',`profesor`='$prof',`curso`='$curso' WHERE id = '$idr'";
        $ejecutar = mysqli_query($con, $insertar);
        if ($ejecutar == true) {
            echo "<center><strong><h4>¡ACTUALIZACIÓN EXITOSA!<br></strong></h4></center>";
        }
    }
    ?>

</div>

    <h1>Usuario</h1>

    <?php
    $sql = "SELECT materias.materia, usuarios.usuario AS profesor, cursos.seccion AS curso FROM materias 
    JOIN usuarios ON materias.profesor = usuarios.id
    JOIN cursos ON materias.curso = cursos.id 
    WHERE materias.id = '$idr'";
    $query = mysqli_query($con, $sql);
    ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover mt-4">
        <thead>
            <tr>
                <th scope="col">Materia</th>
                <th scope="col">Profesor</th>
                <th scope="col">Sección</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['materia']; ?></td>
                    <td><?php echo $data['profesor']; ?></td>
                    <td><?php echo $data['curso']; ?></td>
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

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>