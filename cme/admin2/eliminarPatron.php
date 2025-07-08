<?php
session_start();
?>
<?php
include ("encabezado/encabezado2.php");
$host = 'localhost';
$usuario = 'root';  
$password = '';     
$database = 'sena'; 

// Crear una conexión a la base de datos
$db = new mysqli($host, $usuario, $password, $database);

// Conexion etiquetas
$sql_select = "SELECT campo, etiqueta FROM etiquetas_campo_p";
$result = $db->query($sql_select);
$etiquetas = [];
while ($row = $result->fetch_assoc()) {
    $etiquetas[$row['campo']] = $row['etiqueta'];
}

// Comprobar la conexión
if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);

}


if (isset($_GET['id'])) {
    // Obtener el código del equipo a editar
    $id_equipo_seleccionado = $_GET['id'];

    // Obtener los detalles del equipo seleccionado 
    $sql_detalle_equipo = "SELECT * FROM info_general_patrones WHERE id = ?";
    $stmt_detalle_equipo = mysqli_prepare($db, $sql_detalle_equipo);
    mysqli_stmt_bind_param($stmt_detalle_equipo, 'i', $id_equipo_seleccionado);
    mysqli_stmt_execute($stmt_detalle_equipo);
    $resultado_detalle_equipo = mysqli_stmt_get_result($stmt_detalle_equipo);
    $detalle_equipo = mysqli_fetch_assoc($resultado_detalle_equipo);
}

if (isset($_GET['eliminar'])) {
    $id_equipo_eliminar = $_GET['eliminar'];

    // Eliminar la categoría de la base de datos
    $sql_eliminar_equipo = "DELETE FROM info_general_patrones WHERE id = ?";
    $stmt_eliminar_equipo = mysqli_prepare($db, $sql_eliminar_equipo);
    mysqli_stmt_bind_param($stmt_eliminar_equipo, 'i', $id_equipo_eliminar);
    $resultado_eliminar_equipo = mysqli_stmt_execute($stmt_eliminar_equipo);

    if ($resultado_eliminar_equipo) {
        echo "
        <script>
            alert('El equipo se ha eliminado correctamente');
            window.location.href = 'patrones_registrados.php';
        </script>";
        exit();
    } else {
        echo "
        <script>
            alert('Error al eliminar el equipo');
            window.location.href = 'patrones_registrados.php';
        </script>";
        exit();
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">

<style>
    /* Estilos generales */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f7fc;
    color: #333;
}

h2.title-1 {
    font-size: 2.5rem;
    font-weight: bold;
    color: #007832;
}

h3 {
    font-size: 1.5rem;
    font-weight: 500;
    color: #333;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
    font-weight: bold;
}

td input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fafafa;
}

td input:readonly {
    background-color: #e9ecef;
}

td input:focus {
    border-color: #007832;
    outline: none;
}

/* Diseño de contenedor de información */
.info-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.info-image {
    text-align: center;
    margin-top: 20px;
}

.info-image img {
    max-width: 100%;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.info-content {
    display: flex;
    gap: 30px;
}

/* Botón flotante */
.floating-buttons {
    position: fixed;
    bottom: 20px;
    right: 20px;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 9px;
    background-color: #39A900;
    color: white;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    transition: background-color 0.3s;
}

.floating-buttons:hover {
    background-color: #007832;
}

.floating-buttons:focus {
    outline: none;
}

.btn-danger {
    padding: 10px 20px;
    font-size: 16px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn-danger:hover {
    background-color: #c82333;
}

.btn-danger:focus {
    outline: none;
}

/* Tabla de detalles del equipo */
.vertical-table {
    width: 100%;
    border-collapse: collapse;
}

.vertical-table th, .vertical-table td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

.vertical-table th {
    background-color: #f2f2f2;
}

/* Estilos específicos para el formulario */
.formulario {
    margin-top: 30px;
}

.formulario .if-parrafo {
    margin-bottom: 20px;
}

form table {
    margin-bottom: 20px;
}

form input[type="submit"] {
    background-color: #007832;
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

form input[type="submit"]:hover {
    background-color: #005b3c;
}

/* Para los botones de confirmación de eliminación */
form input[type="submit"]:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}

a {
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Estilo de las alertas */
.alert {
    padding: 20px;
    background-color: #f44336;
    color: white;
    margin-bottom: 20px;
    border-radius: 5px;
    text-align: center;
}

.alert.success {
    background-color: #4CAF50;
}

.alert.info {
    background-color: #2196F3;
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
                                    <th><?php echo htmlspecialchars($etiquetas['nombre']); ?></th>
                                    <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_equipo['nombre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['codigo_referencia']); ?></th>
                                    <td><input type="text" name="codigo_referencia" required value="<?php echo htmlspecialchars($detalle_equipo['codigo_referencia']); ?>" readonly></td>                     
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['codigo_lote']); ?></th>
                                    <td><input type="text" name="codigo_lote" required value="<?php echo htmlspecialchars($detalle_equipo['codigo_lote']); ?>" readonly></td>
                                </tr>
                                <tr>  
                                    <th><?php echo htmlspecialchars($etiquetas['ubicacion']); ?></th> 
                                    <td><input type="text" name="ubicacion" required value="<?php echo htmlspecialchars($detalle_equipo['ubicacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['organismo']); ?></th>
                                    <td><input type="text" name="organismo" required value="<?php echo htmlspecialchars($detalle_equipo['organismo']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['web_organismo']); ?></th>
                                    <td><input type="text" name="web_organismo" required value="<?php echo htmlspecialchars($detalle_equipo['web_organismo']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['proveedor']); ?></th>
                                    <td><input type="text" name="proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['tel_proveedor']); ?></th>
                                    <td><input type="text" name="tel_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['tel_proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['email_proveedor']); ?></th>
                                    <td><input type="text" name="email_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['email_proveedor']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['fecha_emision']); ?></th>
                                    <td><input type="text" name="fecha_emision" required value="<?php echo htmlspecialchars($detalle_equipo['fecha_emision']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['uso_previsto_mrc']); ?></th>
                                    <td><input type="text" name="uso_previsto_mrc" required value="<?php echo htmlspecialchars($detalle_equipo['uso_previsto_mrc']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['valor_certificado']); ?></th>
                                    <td><input type="text" name="valor_certificado" required value="<?php echo htmlspecialchars($detalle_equipo['valor_certificado']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['incertidumbre']); ?></th>
                                    <td><input type="text" name="incertidumbre" required value="<?php echo htmlspecialchars($detalle_equipo['incertidumbre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['precision_']); ?></th>
                                    <td><input type="text" name="precision_" required value="<?php echo htmlspecialchars($detalle_equipo['precision_']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['exactitud']); ?></th>
                                    <td><input type="text" name="exactitud" required value="<?php echo htmlspecialchars($detalle_equipo['exactitud']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['rango_uso']); ?></th>
                                    <td><input type="text" name="rango_uso" required value="<?php echo htmlspecialchars($detalle_equipo['rango_uso']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['aplicacion']); ?></th>
                                    <td><input type="text" name="aplicacion" required value="<?php echo htmlspecialchars($detalle_equipo['aplicacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th><?php echo htmlspecialchars($etiquetas['criterios_aceptacion']); ?></th>
                                    <td><input type="text" name="criterios_aceptacion" required value="<?php echo htmlspecialchars($detalle_equipo['criterios_aceptacion']); ?>" readonly></td>
                                </tr>
                                <tr>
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
                <a href="./patrones_registrados.php">
        <button class="floating-buttons">Regresar</button>
</a>




            <?php else : ?>
                <p>Selecciona un equipo para editar</p>
            <?php endif; ?>
        </div>
    </div>
</div>
