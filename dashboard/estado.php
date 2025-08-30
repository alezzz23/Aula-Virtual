<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!-- Estilos personalizados -->
<link rel="stylesheet" href="css/style.php">
<style>
    .dashboard-container {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .section-title {
        color: #2c3e50;
        margin: 30px 0 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3498db;
    }
    .btn-group-custom {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }
    .btn-custom {
        min-width: 150px;
        padding: 12px 20px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
    .unauthorized-access {
        text-align: center;
        padding: 50px;
        background-color: #f8d7da;
        border-radius: 10px;
        margin: 50px auto;
        max-width: 600px;
    }
    .unauthorized-access h1 {
        color: #721c24;
    }
    .unauthorized-access h4 {
        color: #856404;
        margin-top: 20px;
    }
    .navbar-custom {
        background: linear-gradient(135deg, <?php echo $color_principal; ?>, #2c3e50);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }
</style>

<?php 
include('bd.php'); 
$rol = $_SESSION["s_idRol"];
?>

<?php if ($rol == 1 || $rol == 5): ?>


    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand ms-auto" href="index.php">
                <i class="fas fa-arrow-left me-2"></i>
            </a> 
            <span class="navbar-brand ms-auto fw-bold">Panel de Registros</span> 
        </div>
    </nav>

    <div class="card shadow mb-5">
        <div class="card-body">
            <h2 class="section-title">
                <i class="fas fa-user-graduate me-2"></i>Estado de los Estudiantes
            </h2>
            
            <div class="btn-group-custom">
                <a href="registro.php?estado=Activo" class="btn btn-success btn-custom">
                    <i class="fas fa-check-circle me-2"></i>Activos
                </a>
                <a href="registro.php?estado=Retirado" class="btn btn-danger btn-custom">
                    <i class="fas fa-times-circle me-2"></i>Retirados
                </a>
                <a href="registro.php?estado=Graduado" class="btn btn-info btn-custom">
                    <i class="fas fa-graduation-cap me-2"></i>Graduados
                </a>
            </div>

            <?php if ($rol == 1) { ?>

            <h2 class="section-title">
                <i class="fas fa-book me-2"></i>Cursos y Materias deshabilitadas
            </h2>
            
            <div class="btn-group-custom">
                <a href="reg_cursos.php?estado=0" class="btn btn-dark btn-custom">
                    <i class="fas fa-list-alt me-2"></i>Cursos
                </a>
                <a href="reg_materias.php?estado=0" class="btn btn-warning btn-custom">
                    <i class="fas fa-book-open me-2"></i>Materias
                </a>
            </div>
            <?php } ?>
        </div>
    </div>

<?php else: ?>
    <div class="unauthorized-access">
        <h1><i class="fas fa-exclamation-triangle"></i> Acceso no autorizado</h1>
        <h4>No tienes permisos para acceder a esta sección</h4>
        <a href="index.php" class="btn btn-primary mt-4">
            <i class="fas fa-home me-2"></i>Volver al inicio
        </a>
    </div>
<?php endif; ?>

<?php require_once "vistas/parte_inferior.php"?>