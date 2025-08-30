<?php
include_once '../bd/logout.php';

if($_SESSION["s_usuario"] === null){
  header("Location: ../index.php");
  exit();
}

$userId = $_SESSION["s_userId"];
$descripRol = $_SESSION["s_rol_descripcion"];
$rol = $_SESSION["s_idRol"];
include('bd.php');
$sqlPermiso = "SELECT ver_notas FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso = mysqli_query($con, $sqlPermiso);
$permisoData = mysqli_fetch_array($queryPermiso);
$vernotas = $permisoData['ver_notas'];
$sqlPermiso1 = "SELECT guia FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso1 = mysqli_query($con, $sqlPermiso1);
$permisoData1 = mysqli_fetch_array($queryPermiso1);
$guia = $permisoData1['guia'];
$sqlPermiso2 = "SELECT estado FROM usuarios WHERE id = '$userId' LIMIT 1";
$queryPermiso2 = mysqli_query($con, $sqlPermiso2);
$permisoData2 = mysqli_fetch_array($queryPermiso2);
$estado = $permisoData2['estado'];
$sqlPermiso3 = "SELECT * FROM periodo_clases ORDER BY id DESC LIMIT 1";
$queryPermiso3 = mysqli_query($con, $sqlPermiso3);
$permisoData3 = mysqli_fetch_array($queryPermiso3);
$fecha_i = $permisoData3['fecha_inicio'];
$fecha_f = $permisoData3['fecha_final'];
$id_periodo = $permisoData3['id'];
$sqlPermiso4 = "SELECT * FROM personalizar";
$queryPermiso4 = mysqli_query($con, $sqlPermiso4);
$permisoData4 = mysqli_fetch_array($queryPermiso4);
$logo = $permisoData4['logo'];
$nombre_colegio = $permisoData4['colegio'];

if ($estado != 'Activo') {
    echo "<script>alert('Actualmente no puede ingresar al sistema ya que usted ha sido $estado'); window.location.href='../index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title><?php echo $nombre_colegio ?></title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/style.php" rel="stylesheet">
  <link href="css/sb-admin-2.css" rel="stylesheet">

    <!--datables CSS básico-->
    <link rel="stylesheet" type="text/css" href="vendor/datatables/datatables.min.css"/>
    <!--datables estilo bootstrap 4 CSS-->  
    <link rel="stylesheet"  type="text/css" href="vendor/datatables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css">   
    <link rel="ICON" href="<?php echo $logo ?>">   
    
</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
          <img src="<?php echo $logo ?>" height="60px" width="60px">
        <div class="sidebar-brand-text mx-3"><?php echo $nombre_colegio ?></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item active">
        <a class="nav-link" href="index.php">
          <span>Aula Virtual</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
          <span>Opciones</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
    <?php if ($rol == 1) { ?>
        <div>
        <a class="collapse-item" href="usuarios.php">Usuarios</a>
        <a class="collapse-item" href="cursos.php">Cursos</a>
        <a class="collapse-item" href="horarios.php">Horarios</a>
        <a class="collapse-item" href="alumnos.php">Estudiantes</a>
        <a class="collapse-item" href="eventos.php">Eventos</a>
        <a class="collapse-item" href="ges_notas.php">Gestionar Notas</a>
        <a class="collapse-item" href="ges_asistencia.php">Gestionar Asistencias</a>
        <a class="collapse-item" href="materias.php">Materias</a>
        <a class="collapse-item" href="profesores.php">Profesores</a>
        <a class="collapse-item" href="estado.php">Registros</a>
        </div>
    <?php } elseif ($rol == 2) { ?>
        <div>
            <a class="collapse-item" href="docentes.php">Gestionar Clases</a>
            <?php if ($guia) { ?>
              <a class="collapse-item" href="estudiantes.php">Estudiantes</a>
            <?php } ?>
        </div>
    <?php } elseif ($rol == 3) { ?>
        <div>
            <a class="collapse-item" href="evaluacion.php">Ver Cursos</a>
            <?php if ($vernotas) { ?>
              <a class="collapse-item" href="boleta.php">Boleta</a>
            <?php } ?>
        </div>
        <?php } elseif ($rol == 4) { ?>
          <div>
          <a class="collapse-item" href="asistencias_materias.php">Asistencia</a>
          <a class="collapse-item" href="ges_asistencia.php">Gestionar Asistencias</a>
          <a class="collapse-item" href="cursos_asistencia.php">Cursos</a>
          <a class="collapse-item" href="eventos.php">Eventos</a>
        </div>
        <?php } elseif ($rol == 5) { ?>
          <div>
            <a class="collapse-item" href="notas_materias.php">Notas</a>
            <a class="collapse-item" href="ges_notas.php">Gestionar Notas</a>
            <a class="collapse-item" href="cursos_notas.php">Cursos</a>
            <a class="collapse-item" href="horarios.php">Horarios</a>
            <a class="collapse-item" href="estado.php">Registros</a>
        </div>
    <?php } ?>
    </div>
        </div>
      </li>
    
      
      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
  <!-- Main Content -->
  <div id="content">
    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
      <!-- Sidebar Toggle (Topbar) -->
      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
      </button>
      
      <!-- Año Escolar en el navbar -->
      <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0 mw-100">
        <span class="text-dark font-weight-bold">
          <i class="fas fa-calendar-alt mr-2"></i>Año Escolar: <?php echo $fecha_i . ' - ' . $fecha_f; ?>
        </span>
      </div>

      <!-- Topbar Navbar -->
      <ul class="navbar-nav ml-auto">
        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $_SESSION["s_rol_descripcion"];?>: <?php echo $_SESSION["s_usuario"];?></span>
            <img class="img-profile rounded-circle" src="img/user.png">
          </a>
          <!-- Dropdown - User Information -->
          <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
            <div class="dropdown-divider"></div>
            <?php if ($rol == 1) { ?>
            <a class="dropdown-item" href="entradas.php">
              <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
              Registro E/S
            </a>
            <a class="dropdown-item" href="personalizar.php">
              <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
              Personalizar
            </a>
            <?php } ?>
            <?php if ($rol == 2 || $rol == 3 || $rol == 4 || $rol == 5) { ?>
            <a class="dropdown-item" href="configuracion.php">
              <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
              Configuración
            </a>
            <?php } ?>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Cerrar Sesión
            </a>
          </div>
        </li>
      </ul>
    </nav>
    <!-- End of Topbar -->

    