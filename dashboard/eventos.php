<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1 || $rol == 4) { ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
        <a class="navbar-brand ml-auto" style="color: #fff;">Eventos</a>
        <div class="col-md-2">
    <input type="text" id="buscar" class="form-control" placeholder="Buscar...">
</div>
    </div>
</nav>
<br><br>

<div class="container">
    <h1>Publicar Evento</h1>

    <form name="evento" method="POST" enctype="multipart/form-data">
        <div class="card">
            <div class="mb-3">
                <input type="text" name="titulo" autocomplete="off" class="form-control mb-3" placeholder="Encabezado" required>
                <input class="form-control mb-3" type="file" name="archivo" accept="image/*,video/*" required>
                <textarea id="comentario" name="descripcion" class="form-control mb-3" placeholder="Descripción" rows="5"></textarea>
                <input type="reset" value="Cancelar" class="btn btn-danger">
                <input type="submit" name="enviar" value="Enviar" class="btn btn-primary">
            </div>
        </div>
    </form>

<?php
if (isset($_POST['enviar'])) {

    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $archivo = $_FILES['archivo']['name'];
    $tipoArchivo = $_FILES['archivo']['type'];
    $rutaTemporal = $_FILES['archivo']['tmp_name'];
    $rutaDestino = "files/eventos/" . $archivo;

    if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
        
        $sql = "INSERT INTO eventos (titulo, descripcion, archivo, tipoArchivo) VALUES ('$titulo', '$descripcion', '$archivo', '$tipoArchivo')";
        $query = mysqli_query($con, $sql);

        if ($query) {
            echo "<center><strong><h4>¡Evento publicado con éxito!<br></strong></h4></center>";
        } else {
            echo "<center><strong><h4>Error al publicar el evento.<br></strong></h4></center>";
        }
    } else {
        echo "<center><strong><h4>Error al subir el archivo.<br></strong></h4></center>";
    }
}
?>

<?php
$sql = ("SELECT COUNT(*) AS total FROM eventos");
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query); 
?>

<h1>Publicaciones(<?php echo $row['total']?>)</h1>

</div>

<?php
$sql = "SELECT * FROM eventos ORDER BY fecha DESC";
$query = mysqli_query($con, $sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Titulo</th>
                <th scope="col">Fecha</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody id="tablaEventos">
            <?php while ($data = mysqli_fetch_array($query)) { ?>
            <tr>
                <td><?php echo $data['titulo']; ?></td>
                <td><?php echo $data['fecha']; ?></td>
                <td><a href="action/enlaces/borrar_evento.php?id=<?php echo urlencode(encrypt($data['id'], ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>" class="btn btn-danger">
                            <i class="bi bi-pencil"></i>Borrar</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById('buscar').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#tablaEventos tr');

        rows.forEach(function(row) {
            var titulo = row.cells[0].innerText.toLowerCase();
            var fecha = row.cells[1].innerText.toLowerCase();

            if (titulo.includes(value) || fecha.includes(value)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>
