<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>

<!--INICIO del cont principal-->

<style>
    .justified-text {
    text-align: justify;
}
</style>

<link rel="stylesheet" href="css/style.php">

<div class="container">
    <h1>Aula Virtual</h1>

    <div class="card">
        <div class="card-body">
            <?php
            include('bd.php');
            $sql = "SELECT * FROM eventos ORDER BY fecha DESC";
            $query = mysqli_query($con, $sql);

            while ($data = mysqli_fetch_array($query)) {
                $tipoArchivo = explode('/', $data['tipoArchivo'])[0];
                echo "<div class='event'>";
                echo "<h3>" . $data['titulo'] . "</h3>";
                echo "<p class='justified-text'>" . $data['descripcion'] . "</p>";
                if ($tipoArchivo == 'image') {
                    echo "<img src='files/eventos/" . $data['archivo'] . "' alt='" . $data['titulo'] . "' class='img-fluid'>";
                } elseif ($tipoArchivo == 'video') {
                    echo "<video src='files/eventos/" . $data['archivo'] . "' controls class='img-fluid'></video>";
                }
                echo "<p><small>Publicado el: " . $data['fecha'] . "</small></p>";
                echo "</div><hr>";
            }
            ?>
        </div>
    </div>
</div>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>