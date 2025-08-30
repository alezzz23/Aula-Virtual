<?php
include('bd.php');

$color_principal = "#00558d"; 
$query = "SELECT color FROM personalizar LIMIT 1";
$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $color_principal = $row['color'];
}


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
body {
    font-family: Arial, sans-serif;
    margin: 0px;
}


.btn {
    display: inline-block;
    font-weight: 400;
    color: #858796;
    text-align: center;
    vertical-align: middle;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    background-color: transparent;
    border: 5px solid transparent;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: 0.35rem;
}

h1 {
    color: <?php echo $color_principal; ?>;
    text-align: center;
    margin-bottom: 20px;
}

.container {
    margin-top: 10px;
}

h4 {
    color: #00a82a;
    text-align: center;
    margin-bottom: 20px;
}

h3 {
    color: #696969;
    text-align: center;
    margin-bottom: 20px;
}

h6 {
    color: #585858;
    text-align: center;
    margin-bottom: 20px;
}

.col-md-4 {
    margin: 0 auto;
}

.mb-3 {
    margin-bottom: 1rem;
}

input[type="text"], 
input[type="number"], 
input[type="email"] {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.d-grid {
    display: grid;
}

.gap-2 {
    grid-gap: .5rem;
}

.col-12 {
    grid-column: span 12;
}

.mx-auto {
    margin-left: auto;
    margin-right: auto;
}

.image-task {
    text-align: center;
    margin-bottom: 20px;
}

.card {
    margin-top: 20px;
}

.navbar {
    background-color: <?php echo $color_principal; ?>;
    color: #fff;
}

.navbar-brand {
    color: #fff;
}

a {
    text-decoration: none;
    color: <?php echo ajustarBrillo($color_principal, 10); ?>;
}

a:hover {
    color: <?php echo ajustarBrillo($color_principal, -10); ?>;
}

img {
    display: block;
    margin: 20px auto;
    max-width: 100%;
    height: auto;
}

textarea {
    width: 40%;
    padding: 12px;
    margin: 8px 0;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.btn-secondary {
    background-color: #707070;
    color: rgb(255, 255, 255);
    border: none;
    padding: 7px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    cursor: pointer;
}

.btn-secondary:hover {
    background-color: #969696;
}

textarea {
    width: 40%;
    height: 80px;
    padding: 10px;
    border: 5px solid <?php echo $color_principal; ?>;
    border-radius: 5px;
    font-family: Arial, sans-serif;
    font-size: 16px;
    color: #333;
    background-color: #ffffff;
    resize: vertical;
}

textarea:focus {
    border-color: <?php echo ajustarBrillo($color_principal, 20); ?>;
    box-shadow: 0 0 5px <?php echo $color_principal; ?>80;
    outline: none;
}

.btn-success {
    color: #fff;
    background-color: #00b427;
    border-color: #00b427c2;
}

.btn-success:hover {
    color: #fff;
    background-color: #007910;
    border-color: #007910;
}

.btn-info {
    color: #fff;
    background-color: #4e73df;
    border-color: #4e73df;
}

.btn-info:hover {
    color: #fff;
    background-color: #4261bd;
    border-color: #4261bd;
}

.btn-warning {
    color: #fff;
    background-color: #f6c23e;
    border-color: #f6c23e;
}

.btn-warning:hover {
    color: #fff;
    background-color: #c28b00;
    border-color: #c28b00;
}

.btn-danger {
    color: #fff;
    background-color: #e74a3b;
    border-color: #e74a3b;
}

.btn-danger:hover {
    color: #fff;
    background-color: #e02d1b;
    border-color: #e02d1b;
}

.btn-light {
    color: #ffffff;
    background-color: #00947b;
    border-color: #00947bab;
}

.btn-light:hover {
    color: #ffffff;
    background-color: #007460;
    border-color: #007460;
}

.btn-dark {
    color: #fff;
    background-color: #5a5c69;
    border-color: #5a5c69;
}

.btn-dark:hover {
    color: #fff;
    background-color: #484a54;
    border-color: #42444e;
}

.btn-primary {
    color: #fff;
    background-color: <?php echo $color_principal; ?>;
    border-color: <?php echo $color_principal; ?>;
}

.btn-primary:hover {
    color: #fff;
    background-color: <?php echo ajustarBrillo($color_principal, -20); ?>;
    border-color: <?php echo ajustarBrillo($color_principal, -20); ?>;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 16px;
    color: #333;
}

table, th, td {
    border: 2px solid #ddd;
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background-color: <?php echo $color_principal; ?>;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

caption {
    caption-side: bottom;
    padding: 10px;
    font-size: 14px;
    color: #666;
    text-align: center;
}

.table-responsive {
    overflow-x: auto; 
    margin-bottom: 10px; 
    color: #004085;
}

.bg-gradient-primary {
    background-color: <?php echo $color_principal; ?> !important;
    background-image: none !important;
}

.bg-gray {
    background-color: #808080 !important;
}

/* Efectos de selección de texto */
::selection {
    background: <?php echo $color_principal; ?>;
    color: white;
}

::-moz-selection {
    background: <?php echo $color_principal; ?>;
    color: white;
}
</style>