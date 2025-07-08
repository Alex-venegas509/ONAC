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
<head>    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Administrador</title>
    <title>Menú Desplegable</title>
    <link rel="stylesheet" href="..\View\styles\css\admin_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="left">
        <h3>Grupo de investigación del Centro de Materiales y Ensayos SENA GYMES<h3>
        <h3>Semillero de investigación en programación de software y sistemas SIPSA</h3>
    </div>
    <div class="center">
        <h2><strong>CENTRO DE MATERIALES Y ENSAYOS</strong></h2>
        <h2><strong>REGIONAL DISTRITO CAPITAL</strong></h2>
        <h1><strong>Administrador</strong></h1>
    </div>
    <div class="right">
        <img src="../img/sena.png" alt="Imagen 2">
         
    </div>
</header>
<div class="contenedor-boton">
  <div class="menu-container">
    <button class="menu-button" id="menuBtn">☰ Menú</button>
    <div class="menu-dropdown" id="menuDropdown">
      <a href="../clientesregistro.php/index.php">
        Clientes Registrados
        <span>Listado completo de clientes</span>
      </a>
      <a href="../registrosf011/index.php">
        Registros F-011
        <span>Consulta rápida de registros F-011</span>
      </a>
      <a href="../registros_informe_de_resultados/index.php">
        Informe de Resultados
        <span>Revisión de informes</span>
      </a>
      <a href="../registro_bd/index.php">
        Registros Base de Datos
        <span>Datos almacenados en la base</span>
      </a>
      <a href="../resultados_evaluacion_capacidad/index.php">
        Evaluación de Capacidad
        <span>Ver resultados y evaluaciones</span>
      </a>
      <a href="../resultados_hoja_ruta/index.php">
        Hoja de Ruta
        <span>Acceso a registros hoja de ruta</span>
      </a>
    </div>
  </div>
  <a class="bottonSalida" href="../controlador/destruirseccion.php">Cerrar Sesión</a>
</div>
<div class="contenedor-principal">
  <div class="fila fila-1">
    <div class="modulo">
        <img src="../img/registro_de_clientes.png" alt="registro" class="icono">
        <div class="contenido">
        <h2>REGISTRO DE CLIENTES</h2>
        <ul>
            <li>En este modulo podrás registrar un nuevo cliente o empresa.</li>
        </ul>
        <a href="../L_Clientes/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    <div class="modulo">
        <img src="../img/Base_de_datos.png" alt="bd" class="icono">
        <div class="contenido">
        <h2>BASE DATOS </h2>
        <ul>
            <li>Aquí podrás registrar los datos pertinentes a cada ensayo.</li>
        </ul>
        <a href="../base_de_datos/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    <div class="modulo">
        <img src="../img/cotización.png" alt="cotización" class="icono">
        <div class="contenido">
        <h2>F-011 COTIZACION</h2>
        <ul>
            <li>Aquí podrás realizar las cotizaciones de los ensayos.</li>
        </ul>
        <a href="../F11_cotizacion/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    </div>
    <div class="fila fila-2">
    <div class="modulo">
        <img src="../img/informe_de_resultados.png" alt="informe" class="icono">
        <div class="contenido">
        <h2>F-055 INFORME DE RESULTADOS</h2>
        <ul>
            <li>Aquí podrás registrar los resultados de cada ensayo.</li>
        </ul>
        <a href="../Informe_de_resultados/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    <div class="modulo">
        <img src="../img/evaluacion_capacidad.png" alt="evaluación" class="icono">
        <div class="contenido">
        <h2>F-006 EVALUACION CAPACIDAD</h2>
        <ul>
            <li>Formulario correspondiente a la evaluación de capacidad.</li>
        </ul>
        <a href="../evaluacion_de_capacidad/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    <div class="modulo">
        <img src="../img/Hoja_de_ruta.png" alt="hoja ruta" class="icono">
        <div class="contenido">
        <h2>F-065 HOJA DE RUTA ITEM DE ENSAYO </h2>
        <ul>
            <li>Formulario correspondientes a la hoja de ruta </li>
        </ul>
        <a href="../hoja_de_calculo/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
     <div class="modulo">
        <img src="../img/cme.jpg" alt="bd" class="icono icono-cme">
        <div class="contenido">
        <h2>EQUIPOS Y PATRONES</h2>
        <ul>
            <li>Ingreso a valoración de equipos.</li>
        </ul>
        <a href="../cme" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    </div>
    <div class="fila fila-3">
    <div class="modulo">
        <img src="../img/Tipos_de_ensayos.png" alt="tipos" class="icono">
        <div class="contenido">
        <h2>TIPOS DE ENSAYO</h2>
        <ul>
            <li>En este modulo podrás visualizar los servicios disponibles </li>
        </ul>
        <a href="../tipo_ensayo/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
    <div class="modulo">
        <img src="../img/roles.png" alt="roles" class="icono">
        <div class="contenido">
        <h2>ROLES</h2>
        <ul>
            <li>En este modulo se mostrará los registros que se hicieron en el login </li>
        </ul>
        <a href="../tipo/index.php" class="ingresar-btn">Ingresar</a>
    </div>
    </div>
</div>
</div>
<script>
    const btn = document.getElementById('menuBtn');
  const dropdown = document.getElementById('menuDropdown');

  btn.addEventListener('click', () => {
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  });

  // Cierra el menú si clickeas fuera
  document.addEventListener('click', (e) => {
    if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });
</script>
</body>
</html>