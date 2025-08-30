<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php include('bd.php');?>

<link rel="stylesheet" href="css/style.php">

<!--INICIO del cont principal-->

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
      <a class="navbar-brand ml-auto" style="color: #fff;">Personalizar</a>
    </div>
</nav>

<h1>Personalizar Colegio</h1>

<div class="container">
    <form action="" name="ejemplo" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="">Nombre del Colegio:</label>
            <input type="text" class="form-control" name="nombre_colegio" placeholder="Colegio" required>
            <label for="">Logo:</label>
            <input type="file" class="form-control" name="logo" placeholder="" required>
            <label for="">Color:</label>
            <input type="color" class="form-control" name="color" placeholder="color" required>
            <br>
            <input type="reset" class="btn btn-secondary" value="Restaurar">
        </div>

        <div class="d-grid gap-2 col-12 mx-auto">
            <button type="submit" class="btn btn-primary mt-3 mb-2" name="usuario">
                Personalizar
                <i class="bi bi-arrow-right-circle"></i>
            </button>
        </div>
    </form>


<?php
if (isset($_POST['usuario'])) {
    $sql_select = "SELECT * FROM personalizar LIMIT 1";
    $query_select = mysqli_query($con, $sql_select);
    
    if(mysqli_num_rows($query_select) > 0) {
        $row = mysqli_fetch_assoc($query_select);
        $old_logo_path = $row['logo'];
        
        if(file_exists($old_logo_path)) {
            unlink($old_logo_path);
        }
        
        $sql_delete = "DELETE FROM personalizar";
        mysqli_query($con, $sql_delete);
    }
    
    $nombre_colegio = mysqli_real_escape_string($con, $_POST['nombre_colegio']);
    $color = mysqli_real_escape_string($con, $_POST['color']);
    $logo_name = $_FILES['logo']['name'];
    $logo_tmp = $_FILES['logo']['tmp_name'];
    
    if (!file_exists('img')) {
        mkdir('img', 0777, true);
    }
    
    $extension = pathinfo($logo_name, PATHINFO_EXTENSION);
    $new_logo_name = 'logo_' . time() . '.' . $extension;
    $destino = "img/" . $new_logo_name;
    
    if(move_uploaded_file($logo_tmp, $destino)) {

        $insertar = "INSERT INTO personalizar (colegio, logo, color) VALUES ('$nombre_colegio', '$destino', '$color')";
        $ejecutar = mysqli_query($con, $insertar);
        
        if ($ejecutar) {
            echo "<div class='alert alert-success'>¡Datos actualizados correctamente!</div>";
        } else {
            echo "<div class='alert alert-danger'>¡Error al insertar: " . mysqli_error($con) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>¡Error al subir el archivo!</div>";
    }
}

// Mostrar los datos actuales
$sql = "SELECT * FROM personalizar LIMIT 1";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($query);
?>

</div>

<?php if($row): ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Información del Colegio</h5>
        </div>
        <div class="card-body">
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($row['colegio']); ?></p>
            <p><strong>Logo:</strong> <img src="<?php echo htmlspecialchars($row['logo']); ?>" alt="Logo" width="100" class="img-thumbnail"></p>
            <p><strong>Color principal:</strong> 
                <span style="display:inline-block; width:30px; height:30px; background-color:<?php echo htmlspecialchars($row['color']); ?>; border:1px solid #ccc;"></span>
                <?php echo htmlspecialchars($row['color']); ?>
            </p>
            <strong>Fecha de Creación:</strong> 
            <?php echo htmlspecialchars($row['fecha']); ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!--FIN del cont principal-->
<?php require_once "vistas/parte_inferior.php"?>