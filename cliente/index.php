<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="..\View\styles\css\cliente_index.css?v=<?= $version ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Analista</title> 
</head>
<body>
<header>
    <div class="left">
        <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
        <h2>REGIONAL DISTRITO CAPITAL</h2>
    </div>
    <div class="center">
        <h1>ANALISTA</h1>
    </div>
    <div class="right">
        <img src="../img/sena.png" alt="Imagen 2"> 
    </div>
    </header>
    <a  class="bottonSalida" href="../controlador/destruirseccion.php"  >Cerrar Sesión</a>
    <div class="container">
        <div class="modulo">
            <h2>Informe de Resultados</h2>
            <ul>
                <li>Aquí podrás registrar los resultados de cada ensayo.</li>
            </ul>
            <a href="../Informe_de_resultados/index_analista.php" class="ingresar-btn">Ingresar</a>
        </div>
        <div class="modulo">
            <h2>Registros del Informe de resultados</h2>
            <ul>
                <li>Registros guardados correspondientes al Informe de resultados. </li>
            </ul>
            <a href="../registros_informe_de_resultados/index_analista.php" class="ingresar-btn">Ingresar</a>
        </div>
    </div>
</body>
</html>