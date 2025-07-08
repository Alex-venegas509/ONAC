<?php
session_start();
?>
<?php
include ("encabezado/encabezado.php");
$host = 'localhost';
$usuario = 'root';  
$password = '';     
$database = 'sena'; 

// Crear una conexión a la base de datos
$db = new mysqli($host, $usuario, $password, $database);

// Comprobar la conexión
if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);
}

if (isset($_GET['id'])) {
    // Obtener el código del equipo a editar
    $id_equipo_seleccionado = $_GET['id'];

    // Obtener los detalles del equipo seleccionado 
    $sql_detalle_equipo = "SELECT * FROM info_general_e WHERE id = ?";
    $stmt_detalle_equipo = mysqli_prepare($db, $sql_detalle_equipo);
    mysqli_stmt_bind_param($stmt_detalle_equipo, 'i', $id_equipo_seleccionado);
    mysqli_stmt_execute($stmt_detalle_equipo);
    $resultado_detalle_equipo = mysqli_stmt_get_result($stmt_detalle_equipo);
    $detalle_equipo = mysqli_fetch_assoc($resultado_detalle_equipo);
}

if (isset($_GET['eliminar'])) {
    $id_equipo_eliminar = $_GET['eliminar'];

    // Eliminar la categoría de la base de datos
    $sql_eliminar_equipo = "DELETE FROM info_general_e WHERE id = ?";
    $stmt_eliminar_equipo = mysqli_prepare($db, $sql_eliminar_equipo);
    mysqli_stmt_bind_param($stmt_eliminar_equipo, 'i', $id_equipo_eliminar);
    $resultado_eliminar_equipo = mysqli_stmt_execute($stmt_eliminar_equipo);

    if ($resultado_eliminar_equipo) {
        echo "
        <script>
            alert('El equipo se ha eliminado correctamente');
            window.location.href = 'vistaEquipos.php';
        </script>";
        exit();
    } else {
        echo "
        <script>
            alert('Error al eliminar el equipo');
            window.location.href = 'vistaEquipos.php';
        </script>";
        exit();
    }
}
?>

<style>/* Estilos generales */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Estilo general */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f7fa;
    color: #333;
    padding: 20px;
}

/* Contenedor principal */
.main-content {
    max-width: 1200px;
    margin: 0 auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.section__content {
    padding-top: 20px;
}

/* Títulos */
h2.title-1 {
    font-size: 28px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
}

h3 {
    color: #555;
    font-size: 20px;
    margin-bottom: 10px;
}

/* Estilo de las tablas */
table {
    width: 100%;
    margin-bottom: 20px;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    font-size: 16px;
    color: #555;
    width: 25%;
    background-color: #f7f7f7;
}

td {
    font-size: 16px;
}

/* Estilo de los inputs */
input[type="text"], input[type="file"], input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    color: #333;
}

/* Botón de submit */
input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Estilo para el input de imagen */
input[type="file"] {
    padding: 6px;
}

/* Estilo del formulario */
.formulario {
    background-color: #fafafa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Tabla con inputs */
.vertical-table td input {
    width: 100%;
}

/* Espaciado entre párrafos */
.if-parrafo {
    margin-top: 20px;
}

/* Botón flotante de regreso */
.floating-buttons {
    position: fixed;
    bottom: 30px;  /* Asegura que esté en la parte inferior */
    right: 30px;   /* Colocando en el lado derecho */
    background-color: #00AF00;  /* Color de fondo verde */
    color: black;
    padding: 15px;
    border-radius: 50%;  /* Lo convierte en círculo */
    border: none;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease;
}

.floating-buttons:hover {
    background-color: rgb(136, 247, 92);  /* Color cuando se pasa el cursor */
}

.floating-buttons:active {
    background-color: rgb(102, 211, 57);  /* Color cuando se hace clic */
}

/* Estilos para la imagen dentro del formulario */
.info-image img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

/* Responsividad para pantallas pequeñas */
@media (max-width: 768px) {
    th, td {
        font-size: 14px;
        padding: 8px;
    }

    input[type="submit"], input[type="text"], input[type="file"] {
        font-size: 14px;
    }

    /* Reducción del tamaño del botón flotante */
    .floating-buttons {
        font-size: 16px;
        padding: 12px;
    }
}
.btn-eliminar {
    background-color: #d9534f; /* Color de fondo rojo */
    color: white; /* Color del texto */
    padding: 10px 20px; /* Espaciado alrededor del texto */
    border: none; /* Sin borde */
    border-radius: 5px; /* Bordes redondeados */
    font-size: 16px; /* Tamaño de fuente */
    cursor: pointer; /* Cambia el cursor al pasar sobre el botón */
    transition: background-color 0.3s ease, transform 0.2s ease; /* Efecto al pasar el cursor */
}

/* Efecto hover para el botón */
.btn-eliminar:hover {
    background-color: #c9302c; /* Color más oscuro de rojo al pasar el cursor */
    transform: scale(1.05); /* Efecto de aumento de tamaño */
}

/* Efecto de foco */
.btn-eliminar:focus {
    outline: none; /* Elimina el borde por defecto al hacer clic */
}
</style>



<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="overview-wrap">
                        <h2 class="title-1">ELIMINAR EQUIPO</h2>
                    </div>
                </div>
            </div>
            <br>
            <?php if (isset($detalle_equipo)) : ?>
                <div class="formulario">
                    <div class="if-parrafo">
                        <h3>1. Información general</h3>
                    </div>
                    <form action="" method="GET">
                        <table class="vertical-table">
                            <tbody>
                                <tr>
                                    <th>Codigo</th>
                                    <td><input type="text" name="codigo" required value="<?php echo htmlspecialchars($detalle_equipo['codigo']); ?>" readonly></td>                     
                                </tr>
                                <tr>
                                    <th>Nombre</th>
                                    <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_equipo['nombre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Ubicación</th>
                                    <td><input type="text" name="ubicacion" required value="<?php echo htmlspecialchars($detalle_equipo['ubicacion']); ?>" readonly></td>
                                </tr>
                                <tr>  
                                    <th>Fabricante</th> 
                                    <td><input type="text" name="fabricante" required value="<?php echo htmlspecialchars($detalle_equipo['fabricante']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Web fabricante</th>
                                    <td><input type="text" name="web_fabricante" required value="<?php echo htmlspecialchars($detalle_equipo['web_fabricante']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Proveedor</th>
                                    <td><input type="text" name="proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Teléfono proveedor</th>
                                    <td><input type="text" name="tel_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['tel_proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Email proveedor</th>
                                    <td><input type="text" name="email_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['email_proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Versión del software</th>
                                    <td><input type="text" name="software_version" required value="<?php echo htmlspecialchars($detalle_equipo['software_version']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Versión manual</th>
                                    <td><input type="text" name="version_manual" required value="<?php echo htmlspecialchars($detalle_equipo['version_manual']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Versión de firmware</th>
                                    <td><input type="text" name="version_firmware" required value="<?php echo htmlspecialchars($detalle_equipo['version_firmware']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Capacidad</th>
                                    <td><input type="text" name="capacidad" required value="<?php echo htmlspecialchars($detalle_equipo['capacidad']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Modelo</th>
                                    <td><input type="text" name="modelo" required value="<?php echo htmlspecialchars($detalle_equipo['modelo']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Serie</th>
                                    <td><input type="text" name="serie" required value="<?php echo htmlspecialchars($detalle_equipo['serie']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Rango</th>
                                    <td><input type="text" name="rango" required value="<?php echo htmlspecialchars($detalle_equipo['rango']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Precisión</th>
                                    <td><input type="text" name="precision" required value="<?php echo htmlspecialchars($detalle_equipo['precision_']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Resolución</th>
                                    <td><input type="text" name="resolucion" required value="<?php echo htmlspecialchars($detalle_equipo['resolucion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Patrones</th>
                                    <td><input type="text" name="patrones" required value="<?php echo htmlspecialchars($detalle_equipo['patrones']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Materiales</th>
                                    <td><input type="text" name="materiales" required value="<?php echo htmlspecialchars($detalle_equipo['materiales']); ?>" readonly></td> 
                                </tr>
                            </tbody>
                        </table>
                        <div class="if-parrafo">
                            <h3>3. Puntos de calibración</h3><br>
                        </div>
                        <table>
                            <tbody>
                            <tr>
                                <th>Punto de calibre</th>
                                <td><input type="text" name="punto_calibre" required value="<?php echo htmlspecialchars($detalle_equipo['punto_calibre']); ?>" readonly></td>
                                    
                            </tr>
                            </tbody>
                        </table><br>
    
                            <div class="if-parrafo">
                             <h3>4. Criterios de aceptación de los certificados de calibración</h3><br>
                            </div>
                        <table>
                            <tbody>
                        <tr>
                            <th>certificados de calibración</th>
                        <td><input type="text" name="cer_calibracion" required value="<?php echo htmlspecialchars($detalle_equipo['cer_calibracion']); ?>" readonly></td>
                        </tr>
                        </tbody>
                        </table><br>

                    <div class="if-parrafo">
                         <h3>5. Criterios de aceptación de las comprobaciones intermedias</h3><br>
                        </div> 
                        <table>
                            <tbody>
                            <tr>
                                <th>Criterios de aceptación</th>
                                <td> <input type="text" name="com_intermedias" required value="<?php echo htmlspecialchars($detalle_equipo['com_intermedias']); ?>" readonly></td>
                            </tr>
                            </tbody>
                        </table><br>
                        <div class="info-image">
            <?php if (!empty($detalle_equipo['imagen'])): ?>
        <img src="<?php echo htmlspecialchars($detalle_equipo['imagen']); ?>" alt="Imagen">
    <?php else: ?>
        No disponible
    <?php endif; ?>
    <table>
    <td><form action="" method="GET" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este equipo?');">
                        <input type="hidden" name="eliminar" value="<?php echo $detalle_equipo['id']; ?>">
                        <button type="submit" class="btn-eliminar">Eliminar Equipo</button>

        </form></td>
</table>
</div>

                    </form>
                </div>
<a href="./vistaEquipos.php">
        <button class="floating-buttons">Regresar</button>
</a>



            <?php else : ?>
                <p>Selecciona un equipo para editar</p>
            <?php endif; ?>
        </div>
    </div>
</div>
