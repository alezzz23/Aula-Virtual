<?php require_once "vistas/parte_superior.php"?>
<?php require_once "css/style.php"?>
<?php require_once "action/config.php"?>

<!--INICIO del cont principal-->

<link rel="stylesheet" href="css/style.php">

<?php
    include('bd.php');
    $rol = $_SESSION["s_idRol"];
    $userId = $_SESSION["s_userId"];
    $sql = "SELECT user_sessions.id, user_sessions.userRole, user_sessions.login_time, user_sessions.logout_time, usuarios.usuario AS usuario
    FROM user_sessions 
    JOIN usuarios ON usuarios.id = user_sessions.userId
    ORDER BY user_sessions.id DESC";
    $query = mysqli_query($con, $sql);
    ?>

<?php if($rol == 1){ ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
    <a class="navbar-brand ms-auto" style="color: #fff;" href="index.php"><i class="fas fa-arrow-left"></i></a> 
    <div class="col-md-4">
            <input type="text" id="search" class="form-control" placeholder="Buscar Usuario o Rol">
        </div>
        <a class="btn btn-danger" style="color: #fff;" href="action/usuarios/borrar_registro.php?id=<?php echo urlencode(encrypt($userId, ENCRYPTION_KEY, ENCRYPTION_METHOD)); ?>">Borrar Registro</a>
    </div>
</nav>

<div class="container">
    <h1>Registro de Entradas y Salidas</h1>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Usuario</th>
                <th scope="col">Rol</th>
                <th scope="col">Fecha de Entrada</th>
                <th scope="col">Cierre de Sesión</th>
            </tr>
        </thead>
        <tbody id="tablaAdmins">
            <?php
            while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $data['usuario']; ?></td>
                    <td><?php echo $data['userRole']; ?></td>
                    <td><?php echo $data['login_time']; ?></td>
                    <td><?php echo $data['logout_time']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('search').addEventListener('keyup', function() {
    var searchValue = this.value.toLowerCase();
    var tableRows = document.getElementById('tablaAdmins').getElementsByTagName('tr');

    for (var i = 0; i < tableRows.length; i++) {
        var row = tableRows[i];
        var userCell = row.getElementsByTagName('td')[0];
        var roleCell = row.getElementsByTagName('td')[1];
        if (userCell && roleCell) {
            var userName = userCell.textContent.toLowerCase();
            var userRole = roleCell.textContent.toLowerCase();
            if (userName.indexOf(searchValue) > -1 || userRole.indexOf(searchValue) > -1) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }
});

document.getElementById('deleteBtn').addEventListener('click', function() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'action/usuarios/borrar_registro.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.send();
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            alert('Registros eliminados excepto el activo');
            location.reload();
        }
    };
});
</script>

<?php } else { echo "<h1>No eres Administrador</h1>";
echo "<h4>En nombre de Dios te ordeno a salir de aquí >:</h4>"; }?>

<!--FIN del cont principal-->

<?php require_once "vistas/parte_inferior.php"?>
