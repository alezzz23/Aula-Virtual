<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php if ($rol == 1 || $rol == 5) { ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php">
            <i class="fas fa-arrow-left"></i>
        </a>  
    </div>
</nav>

<div class="container mt-4">

<h1 class="text-center mb-4">Periodo de clases</h1>

<?php
// Verificar períodos existentes
$consulta_periodos = "SELECT * FROM periodo_clases ORDER BY id DESC";
$resultado_periodos = mysqli_query($con, $consulta_periodos);
$periodos_existentes = mysqli_fetch_all($resultado_periodos, MYSQLI_ASSOC);

if ($periodos_existentes) {
    echo '<div class="alert alert-info mb-4">';
    echo '<strong>Períodos existentes:</strong><ul class="mb-0">';
    foreach ($periodos_existentes as $periodo) {
        echo '<li>'.$periodo['fecha_inicio'].' - '.$periodo['fecha_final'].'</li>';
    }
    echo '</ul></div>';
}
?>

<form method="post" id="periodoForm">
    <div class="form-grid">
        <input type="hidden" name="informacion" value="Periodo de Clases">
        <div class="form-group">
            <label for="fecha_i">Año de inicio:</label>
            <select name="fecha_i" id="fecha_i" class="form-control" required>
                <?php
                $currentYear = date("Y");
                for($i = $currentYear; $i <= $currentYear + 5; $i++) {
                    echo "<option value='$i'".($i == $currentYear ? " selected" : "").">$i</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="fecha_f">Año de fin:</label>
            <select name="fecha_f" id="fecha_f" class="form-control" required>
                <?php
                for($i = $currentYear + 1; $i <= $currentYear + 6; $i++) {
                    echo "<option value='$i'".($i == $currentYear + 1 ? " selected" : "").">$i</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group full-width">
            <button type="button" class="btn btn-primary" id="btnGuardarPeriodo" onclick="validarPeriodo()">
                <i class="fas fa-save"></i> Guardar Período
            </button>
        </div>
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fecha_i']) && isset($_POST['fecha_f'])) {
    $fecha_i = $_POST['fecha_i'];
    $fecha_f = $_POST['fecha_f'];

    // Verificar si el período exacto ya existe
    $verificar_periodo = "SELECT * FROM periodo_clases WHERE fecha_inicio = '$fecha_i' AND fecha_final = '$fecha_f'";
    $resultado_verificar = mysqli_query($con, $verificar_periodo);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        echo '<div class="alert alert-warning mt-4" role="alert">
                <strong>¡Atención!</strong> Este período de clases ('.$fecha_i.' - '.$fecha_f.') ya existe.
              </div>';
    } else {
        // Insertar el nuevo período
        $query = "INSERT INTO periodo_clases (fecha_inicio, fecha_final) VALUES ('$fecha_i', '$fecha_f')";
        $resultado = mysqli_query($con, $query);

        if ($resultado) {
            echo '<div class="alert alert-success mt-4" role="alert">
                    <strong>¡Éxito!</strong> Período de clases guardado correctamente.
                  </div>';
            // Recargar la página para mostrar el nuevo período
            echo '<script>setTimeout(function(){ window.location.reload(); }, 1500);</script>';
        } else {
            echo '<div class="alert alert-danger mt-4" role="alert">
                    <strong>¡Error!</strong> No se pudo guardar el período de clases.
                  </div>';
        }
    }
}
?>

<!-- Resto del código permanece igual -->
<h1 class="text-center mb-4">Horarios</h1>

<!-- Formulario para agregar/actualizar fechas -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">Agregar o Actualizar Fecha</h5>
    </div>
    <div class="card-body">
        <form action="" name="ejemplo" method="post">
            <div class="mb-3">
                <label for="info" class="form-label">Seleccione el tipo de fecha:</label>
                <select class="btn btn-info" name="info" id="info" required onchange="mostrarLapso(this.value)">
                    <option value="Consejo de Profesores">Consejo de Profesores</option>
                    <option value="Corte de Notas">Corte de Notas</option>
                </select>
            </div>
            <div class="mb-3" id="lapsoContainer" style="display: none;">
                <label for="lapso" class="form-label">Seleccione el lapso:</label>
                <select class="btn btn-info" name="lapso" id="lapso">
                    <option value="1er Lapso">1er Lapso</option>
                    <option value="2do Lapso">2do Lapso</option>
                    <option value="3er Lapso">3er Lapso</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label">Seleccione la fecha y hora:</label>
                <input type="datetime-local" class="form-control" name="fecha" id="fecha" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Fecha
            </button>
        </form>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['info'])) {
    $info = $_POST['info'];
    $fecha = $_POST['fecha'];
    $lapso = ($info == "Corte de Notas" && isset($_POST['lapso'])) ? $_POST['lapso'] : null;

    // Eliminar TODOS los registros existentes del tipo de fecha seleccionado
    $eliminar = "DELETE FROM fechas WHERE informacion = '$info'";
    $ejecutar_eliminar = mysqli_query($con, $eliminar);

    if (!$ejecutar_eliminar) {
        echo '<div class="alert alert-danger mt-4" role="alert">
                <strong>¡Error!</strong> No se pudieron eliminar los registros existentes.
              </div>';
        exit;
    }

    // Insertar la nueva fecha
    $insertar = "INSERT INTO fechas (informacion, fecha, lapso) VALUES ('$info', '$fecha', " . ($lapso ? "'$lapso'" : "NULL") . ")";
    $ejecutar_insertar = mysqli_query($con, $insertar);

    if ($ejecutar_insertar) {
        echo '<div class="alert alert-success mt-4" role="alert">
                <strong>¡Éxito!</strong> Fecha actualizada correctamente.
              </div>';
    } else {
        echo '<div class="alert alert-danger mt-4" role="alert">
                <strong>¡Error!</strong> No se pudo insertar la nueva fecha.
              </div>';
    }
}
?>

<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th scope="col">Tipo de Fecha</th>
                    <th scope="col">Lapso</th>
                    <th scope="col">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM fechas ORDER BY informacion ASC";
                $query = mysqli_query($con, $sql);
                while ($fecha = mysqli_fetch_array($query)) {
                    echo "<tr>
                            <td>{$fecha['informacion']}</td>
                            <td>" . ($fecha['lapso'] ? $fecha['lapso'] : 'N/A') . "</td>
                            <td>{$fecha['fecha']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function validarPeriodo() {
    const fechaInicio = document.getElementById('fecha_i').value;
    const fechaFin = document.getElementById('fecha_f').value;
    
    // Verificar si las fechas son válidas (el año final debe ser mayor que el inicial)
    if (parseInt(fechaFin) <= parseInt(fechaInicio)) {
        alert('El año final debe ser mayor que el año inicial');
        return;
    }
    
    // Mostrar confirmación con los años seleccionados
    const confirmacion = confirm(`¿Está seguro que desea establecer el período escolar ${fechaInicio} - ${fechaFin}?`);
    
    if (confirmacion) {
        // Si el usuario confirma, enviar el formulario
        document.getElementById('periodoForm').submit();
    }
}

function mostrarLapso(tipoFecha) {
    const lapsoContainer = document.getElementById('lapsoContainer');
    if (tipoFecha === "Corte de Notas") {
        lapsoContainer.style.display = 'block';
    } else {
        lapsoContainer.style.display = 'none';
    }
}
</script>

<?php } else { echo "<h1>No eres Administrador o Coordinador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:( </h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"; ?>