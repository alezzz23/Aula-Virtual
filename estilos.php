<?php
// Incluir conexión a la base de datos
include('dashboard/bd.php');

// Obtener color principal de la base de datos
$color_principal = "#00558d"; // Valor por defecto
$query = "SELECT color FROM personalizar LIMIT 1";
$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $color_principal = $row['color'];
}

// Función para ajustar brillo
function ajustarBrillo($hex, $pasos) {
    $pasos = max(-255, min(255, $pasos));
    $hex = str_replace('#', '', $hex);
    
    if(strlen($hex) == 3) {
        $hex = str_repeat(substr($hex,0,1), 2).str_repeat(substr($hex,1,1), 2).str_repeat(substr($hex,2,1), 2);
    }
    
    $r = hexdec(substr($hex,0,2));
    $g = hexdec(substr($hex,2,2));
    $b = hexdec(substr($hex,4,2));
    
    $r = max(0, min(255, $r + $pasos));
    $g = max(0, min(255, $g + $pasos));
    $b = max(0, min(255, $b + $pasos));
    
    return '#'.str_pad(dechex($r), 2, '0', STR_PAD_LEFT)
              .str_pad(dechex($g), 2, '0', STR_PAD_LEFT)
              .str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
}


?>

<style>
@font-face {
  font-family: Poppins-Regular;
  src: url('fuentes/poppins/Poppins-Regular.ttf'); 
}

@font-face {
  font-family: Poppins-Medium;
  src: url('fuentes/poppins/Poppins-Medium.ttf'); 
}

@font-face {
  font-family: Poppins-Bold;
  src: url('fuentes/poppins/Poppins-Bold.ttf'); 
}

@font-face {
  font-family: Poppins-SemiBold;
  src: url('fuentes/poppins/Poppins-SemiBold.ttf'); 
}

*{
	margin: 0px; 
	padding: 0px; 
	box-sizing: border-box;
}

body, html {
	height: 100%;
	font-family: Poppins-Regular, sans-serif;
}

input {
	outline: none;
	border: none;
}

button {
	outline: none !important;
	border: none;
	background: transparent;
}

button:hover {
	cursor: pointer;
}

/*-- contenedor del Login--*/
.container-login {
  width: 100%;  
  min-height: 100vh;
  display: -webkit-flex;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  padding: 15px;
  background: -webkit-linear-gradient(to right, <?php echo $color_principal; ?>, #303030);
  background: linear-gradient(to right, <?php echo $color_principal; ?>, #303030);
}

.wrap-login {
  width: 400px;
  background: #414141;
  border-radius: 20px;
  overflow: hidden;
  padding: 77px 55px 53px 55px;
  -webkit-box-shadow: 25px 40px 28px 0px rgba(0, 0, 0, 0.38);
}

/*----Formulario de user y password----*/
.login-form {
  width: 100%;
}

.login-form-title {
  display: block;
  font-family: Poppins-Bold;
  font-size: 40px;
  color: #d0d0d0;
  line-height: 1.5;
  text-align: center;
}

/*------------------------------------------------------------------
[ Input ]*/
.wrap-input100 {
  width: 100%;
  position: relative;
  border-bottom: 2px solid #d0d0d0;
  margin-bottom: 37px;
}

.input100 {
  font-family: Poppins-Regular;
  font-size: 15px;
  color: #fff;
  line-height: 1.2;
  display: block;
  width: 100%;
  height: 45px;
  background: transparent;
  padding: 0 5px;
}

/*---------------------------------------------*/ 
.focus-efecto {
  position: absolute;
  display: block;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  pointer-events: none;
}

.focus-efecto::before {
  content: "";
  display: block;
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 0;
  height: 4px;
  -webkit-transition: all 0.4s;
  -o-transition: all 0.4s;
  -moz-transition: all 0.4s;
  transition: all 0.4s;
  background: <?php echo $color_principal; ?>;
  background: -webkit-linear-gradient(left, <?php echo $color_principal; ?>, #303030);
  background: -o-linear-gradient(left, <?php echo $color_principal; ?>, #303030);
  background: -moz-linear-gradient(left, <?php echo $color_principal; ?>, #303030);
  background: linear-gradient(left, <?php echo $color_principal; ?>, #303030);
}

.focus-efecto::after {
  font-family: Poppins-Regular;
  font-size: 15px;
  color: #363636;
  line-height: 1.2;
  content: attr(data-placeholder);
  display: block;
  width: 100%;
  position: absolute;
  top: 16px;
  left: 0px;
  padding-left: 5px;
  -webkit-transition: all 0.4s;
  -o-transition: all 0.4s;
  -moz-transition: all 0.4s;
  transition: all 0.4s;
}

.input100:focus + .focus-efecto::after {
  top: -15px;
}

.input100:focus + .focus-efecto::before {
  width: 100%;
}

.has-val.input100 + .focus-efecto::after {
  top: -15px;
}

.has-val.input100 + .focus-efecto::before {
  width: 100%;
}

/*---------------------------------------------*/

/*------------------------------------------------------------------
[ Button ]*/
.container-login-form-btn {
  display: -webkit-box;
  display: -webkit-flex;
  display: -moz-box;
  display: -ms-flexbox;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  padding-top: 13px;
}

.wrap-login-form-btn {
  width: 100%;
  display: block;
  position: relative;
  z-index: 1;
  border-radius: 40px 5px;
  overflow: hidden;
  margin: 0 auto;
}

.login-form-bgbtn {
  position: absolute;
  z-index: -1;
  width: 300%;
  height: 100%;
  background: <?php echo $color_principal; ?>;
  background: -webkit-linear-gradient(right, <?php echo $color_principal; ?>, #303030, <?php echo $color_principal; ?>, #303030);
  background: -o-linear-gradient(right, <?php echo $color_principal; ?>, #303030, <?php echo $color_principal; ?>, #303030);
  background: -moz-linear-gradient(right, <?php echo $color_principal; ?>, #303030, <?php echo $color_principal; ?>, #303030);
  background: linear-gradient(right, <?php echo $color_principal; ?>, #303030, <?php echo $color_principal; ?>, #303030);
  top: 0;
  left: -100%;
  -webkit-transition: all 0.4s;
  -o-transition: all 0.4s;
  -moz-transition: all 0.4s;
  transition: all 0.4s;
}

.login-form-btn {
  font-family: Poppins-Medium;
  font-size: 20px;
  color: #d0d0d0;
  line-height: 1.2;
  text-transform: uppercase;
  display: -webkit-box;
  display: -webkit-flex;
  display: -moz-box;
  display: -ms-flexbox;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 0 20px;
  width: 100%;
  height: 50px;
}

.wrap-login-form-btn:hover .login-form-bgbtn {
  left: 0;
}

/*--- Para dispositivos small responsive ---*/
@media (max-width: 576px) {
  .wrap-login {
    padding: 77px 15px 33px 15px;
  }
}

/* Efectos adicionales para mejor experiencia */
::selection {
  background: <?php echo $color_principal; ?>;
  color: white;
}

::-moz-selection {
  background: <?php echo $color_principal; ?>;
  color: white;
}

/* Efecto hover para inputs */
.input100:hover {
  background-color: rgba(<?php 
    list($r, $g, $b) = sscanf($color_principal, "#%02x%02x%02x");
    echo "$r, $g, $b";
  ?>, 0.05);
}
</style>