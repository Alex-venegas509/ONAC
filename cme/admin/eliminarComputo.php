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
    $sql_detalle_equipo = "SELECT * FROM info_general_c WHERE id = ?";
    $stmt_detalle_equipo = mysqli_prepare($db, $sql_detalle_equipo);
    mysqli_stmt_bind_param($stmt_detalle_equipo, 'i', $id_equipo_seleccionado);
    mysqli_stmt_execute($stmt_detalle_equipo);
    $resultado_detalle_equipo = mysqli_stmt_get_result($stmt_detalle_equipo);
    $detalle_equipo = mysqli_fetch_assoc($resultado_detalle_equipo);
}

if (isset($_GET['eliminar'])) {
    $id_equipo_eliminar = $_GET['eliminar'];

    // Eliminar la categoría de la base de datos
    $sql_eliminar_equipo = "DELETE FROM info_general_c WHERE id = ?";
    $stmt_eliminar_equipo = mysqli_prepare($db, $sql_eliminar_equipo);
    mysqli_stmt_bind_param($stmt_eliminar_equipo, 'i', $id_equipo_eliminar);
    $resultado_eliminar_equipo = mysqli_stmt_execute($stmt_eliminar_equipo);

    if ($resultado_eliminar_equipo) {
        echo "
        <script>
            alert('El equipo se ha eliminado correctamente');
            window.location.href = 'vistaComputadores.php';
        </script>";
        exit();
    } else {
        echo "
        <script>
            alert('Error al eliminar el equipo');
            window.location.href = 'vistaComputadores.php';
        </script>";
        exit();
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">

<style>
    body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    background-color: #f8f9fa;
    color: #333;
}

h2.title-1 {
    font-size: 2em;
    color: #39A900; /* Color verde */
}

h3 {
    color: #39A900; /* Color verde */
    font-size: 1.5em;
}

.container-fluid {
    padding: 20px;
}

/* Estilo para los formularios */
.formulario {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th,
table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

table th {
    background-color: #00AF00;
    color: white;
    font-weight: bold;
}

table td input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: #f0f0f0;
    color: #333;
}

/* Estilo para las imágenes */
.info-image {
    text-align: center;
    margin-top: 20px;
}

.info-image img {
    max-width: 300px;
    height: auto;
    border-radius: 8px;
}

/* Botones flotantes */
.floating-buttons {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #39A900;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    cursor: pointer;
    font-size: 16px;
}

.floating-buttons:hover {
    background-color: #007832;
}

.floating-buttons:focus {
    outline: none;
}

/* Para mejorar la visualización de los formularios */
.formulario input:disabled {
    background-color: #e9ecef;
    color: #6c757d;
}

.info-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.info-container .info-table,
.info-container .info-image {
    flex: 1;
}

/* Mensaje si no se selecciona un equipo */
p {
    color: #e74c3c;
    font-size: 1.2em;
    font-weight: bold;
    text-align: center;
}

</style>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="overview-wrap">
                        <h2 class="title-1">ELIMINAR EQUIPO DE COMPUTO</h2>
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
                                    <th>Nombre</th>
                                    <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_equipo['nombre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Codigo</th>
                                    <td><input type="text" name="codigo" required value="<?php echo htmlspecialchars($detalle_equipo['codigo']); ?>" readonly></td>                     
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
                                    <td><input type="text" name="software" required value="<?php echo htmlspecialchars($detalle_equipo['software']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Versión del software</th>
                                    <td><input type="text" name="version" required value="<?php echo htmlspecialchars($detalle_equipo['version']); ?>" readonly></td>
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
    <td>
        <form action="" method="GET" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este equipo?');">
                        <input type="hidden" name="eliminar" value="<?php echo $detalle_equipo['id']; ?>">
                        <button type="submit" class="btn btn-danger">Eliminar Equipo</button>
        </form>
    </td>
</table>
</div>

                    </form>
                </div>
                <a href="./vistaComputadores.php">
        <button class="floating-buttons">Regresar</button>
</a>




            <?php else : ?>
                <p>Selecciona un equipo para editar</p>
            <?php endif; ?>
        </div>
    </div>
</div>
