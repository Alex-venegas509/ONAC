<?php
session_start();
?>

<?php
include ("../encabezado/encabezado.php");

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
    // Obtener el nombre del equipo a editar
    $id_equipo_seleccionado = $_GET['id'];

    // Obtener los detalles del equipo seleccionado
    $sql_detalle_equipo = "SELECT * FROM info_general_patrones WHERE id = ?";
    $stmt_detalle_equipo = mysqli_prepare($db, $sql_detalle_equipo);
    mysqli_stmt_bind_param($stmt_detalle_equipo, 'i', $id_equipo_seleccionado);
    mysqli_stmt_execute($stmt_detalle_equipo);
    $resultado_detalle_equipo = mysqli_stmt_get_result($stmt_detalle_equipo);
    $detalle_equipo = mysqli_fetch_assoc($resultado_detalle_equipo);
}

// Procesar el formulario de actualización del equipo
if (isset($_POST['actualizar'])) {
    $id = $_POST['id']; // Este campo se obtiene automáticamente
    $nombre = $_POST['nombre'];
    $codigo_referencia = $_POST['codigo_referencia'];
    $codigo_lote = $_POST['codigo_lote'];
    $ubicacion = $_POST['ubicacion'];
    $organismo = $_POST['organismo'];
    $web_organismo = $_POST['web_organismo'];
    $proveedor = $_POST['proveedor'];
    $tel_proveedor = $_POST['tel_proveedor'];
    $email_proveedor = $_POST['email_proveedor'];
    $fecha_emision = $_POST['fecha_emision'];
    $incertidumbre = $_POST['incertidumbre'];
    $precision_ = $_POST['precision_'];
    $exactitud = $_POST['exactitud'];
    $rango_uso = $_POST['rango_uso'];
    $aplicacion = $_POST['aplicacion'];
    $criterios_aceptacion = $_POST['criterios_aceptacion'];
    $imagen = $detalle_equipo['imagen'];  // Mantener la imagen existente por defecto

    // Guardar la nueva imagen en el servidor si se ha subido una
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $target_directory = "imagenes/";
        $file_name = basename($_FILES['imagen']['name']);
        $target_file = $target_directory . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validar tipo de archivo (ejemplo para imágenes JPEG, PNG, JPG)
        $allowed_types = array("jpg", "jpeg", "png");
        if (in_array($file_type, $allowed_types)) {
            // Validar tamaño del archivo (ejemplo: máximo 2MB)
            if ($_FILES['imagen']['size'] <= 2 * 1024 * 1024) {
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target_file)) {
                    $imagen = $target_file; // Guardar la ruta completa del archivo
                } else {
                    echo "Error al subir el archivo. " . print_r(error_get_last(), true);
                }
            } else {
                echo "El archivo es demasiado grande.";
            }
        } else {
            echo "Tipo de archivo no permitido.";
        }
    }

    // Actualizar el equipo en la base de datos
    $sql_actualizar_equipo = "UPDATE info_general_patrones SET nombre = ?, codigo_referencia = ?, codigo_lote = ?, ubicacion = ?, organismo = ?, web_organismo = ?, proveedor = ?, tel_proveedor = ?, email_proveedor = ?, fecha_emision = ?, incertidumbre = ?, precision_ = ?, exactitud = ?, rango_uso = ?, aplicacion = ?, criterios_aceptacion = ?, imagen = ? WHERE id = ?";

    $stmt_actualizar_equipo = $db->prepare($sql_actualizar_equipo);

    if (!$stmt_actualizar_equipo) {
        die("Error en la preparación de la consulta: " . $db->error);
    }

    // Verifica el tipo de datos y usa el formato correcto para los parámetros
    mysqli_stmt_bind_param($stmt_actualizar_equipo, 'sssssssssssssssssi', $nombre, $codigo_referencia, $codigo_lote, $ubicacion, $organismo, $web_organismo, $proveedor, $tel_proveedor, $email_proveedor, $fecha_emision, $incertidumbre, $precision_, $exactitud, $rango_uso, $aplicacion, $criterios_aceptacion, $imagen, $id);

    // Ejecutar la consulta
    $resultado_actualizar_equipo = $stmt_actualizar_equipo->execute();

    if ($resultado_actualizar_equipo) {
        echo "
        <script>
            alert('El equipo se ha actualizado correctamente');
            window.location.href = 'patrones_registrados.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Error al actualizar el equipo: " . $stmt_actualizar_equipo->error . "');
            window.location.href = 'patrones_registrados.php';
        </script>";
    }

    // Cerrar la declaración y la conexión
    $stmt_actualizar_equipo->close();
    $db->close();
}
?>

<style>
    /* General Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}

h1, h2, h3 {
    color: #333;
    font-weight: 600;
}

/* Main Content */
.main-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    margin-top: 30px;
}

.section__content {
    padding: 20px;
}

.container-fluid {
    max-width: 1200px;
    margin: 0 auto;
}

.row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.overview-wrap {
    margin-bottom: 20px;
}

.title-1 {
    font-size: 24px;
    font-weight: bold;
}

/* Form Styles */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

table.vertical-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table.vertical-table th, table.vertical-table td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

table.vertical-table th {
    background-color: #f8f8f8;
    width: 200px;
}

input[type="text"], input[type="file"], input[type="submit"] {
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #fff;
    width: 100%;
}

input[type="file"] {
    padding: 8px;
    font-size: 14px;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: #fff;
    cursor: pointer;
    border: none;
    font-weight: bold;
    transition: background-color 0.3s;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Floating Button */
.floating-buttons {
    background-color: #007BFF;
    color: white;
    font-size: 16px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 20px;
    float: right;
}

.floating-buttons:hover {
    background-color: #0056b3;
}

/* Section Headings */
.if-parrafo h3 {
    font-size: 20px;
    margin-top: 30px;
    font-weight: 600;
    color: #333;
}

/* Error Alerts */
.alert {
    color: red;
    font-weight: bold;
    margin-top: 20px;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }

    .overview-wrap {
        text-align: center;
    }

    .floating-buttons {
        width: 100%;
        text-align: center;
    }

    .main-content {
        padding: 15px;
    }
}

</style>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="overview-wrap">
                        <h2 class="title-1">ACTUALIZAR EQUIPO</h2>
                    </div>
                </div>
            </div>
            <br>
            <?php if (isset($detalle_equipo)) : ?>
                <table class="vertical-table">
                    <tbody>
                <div class="formulario">
                     <div class="if-parrafo">
                        <h3>1. Información general</h3>
                     </div>
                        <table class="vertical-table">
                    <form action="" method="POST" enctype="multipart/form-data">
            <!--/**Se usa readonly para que el campo codigo se muestre como texto pero no sea editable por el usuario. */ -->
                        
                        <tr>
                           <th>id(no modifique el "ID" del equipo)</th>
                        <td><input type="text" name="id" required value="<?php echo htmlspecialchars($detalle_equipo['id']); ?>" readonly></td>
                        </tr>
                        <tr>
                           <th>Nombre(no modifique el nombre del equipo)</th>
                        <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_equipo['nombre']); ?>" ></td>
                        </tr>
                        <tr>
                           <th>Codigo de Referencia</th>
                        <td><input type="text" name="codigo_referencia" required value="<?php echo htmlspecialchars($detalle_equipo['codigo_referencia']); ?>"></td>                     
                        </tr>
                        <tr>
                            <th>Ubicacion</th>
                        <td><input type="text" name="ubicacion" required value="<?php echo htmlspecialchars($detalle_equipo['ubicacion']); ?>"></td>
                        </tr>
                        <tr>  
                            <th>Codigo Lote</th> 
                        <td><input type="text" name="codigo_lote" required value="<?php echo htmlspecialchars($detalle_equipo['codigo_lote']); ?>"></td>
                        </tr>
                         <tr>
                            <th>Organismo</th>
                        <td><input type="text" name="organismo" required value="<?php echo htmlspecialchars($detalle_equipo['organismo']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Web organismo</th>
                        <td><input type="text" name="web_organismo" required value="<?php echo htmlspecialchars($detalle_equipo['web_organismo']); ?>"></td>
                        </tr>
                        <tr>
                        <th>Proveedor</th>
                        <td><input type="text" name="proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['proveedor']); ?>"></td>
                        </tr>
                        <tr>
                            <th>tel_proveedor</th>
                        <td><input type="text" name="tel_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['tel_proveedor']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Email proveedor</th>
                        <td><input type="text" name="email_proveedor" required value="<?php echo htmlspecialchars($detalle_equipo['email_proveedor']); ?>"></td>
                        </tr>
                        <tr>
                             <th>Fecha Emision</th>
                        <td><input type="text" name="fecha_emision" required value="<?php echo htmlspecialchars($detalle_equipo['fecha_emision']); ?>"></td>
                        </tr>

                        </tbody>
                        </table>
                        <div class="if-parrafo">
                         <h3>2. Características</h3><br>
                        </div>

                    <table class="vertical-table">
                        <tr>
                            <th>Incertidumbre</th>
                        <td><input type="text" name="incertidumbre" required value="<?php echo htmlspecialchars($detalle_equipo['incertidumbre']); ?>"></td>
                        </tr>

                            <th>Exactitud</th>
                       <td><input type="text" name="exactitud" required value="<?php echo htmlspecialchars($detalle_equipo['exactitud']); ?>"></td> 
                        </tr>
                        <tr>
                            <th>Rango de uso</th>
                       <td><input type="text" name="rango_uso" required value="<?php echo htmlspecialchars($detalle_equipo['rango_uso']); ?>"></td> 
                        </tr>
                        <tr>
                            <th>Aplicacion</th>
                        <td><input type="text" name="aplicacion" required value="<?php echo htmlspecialchars($detalle_equipo['aplicacion']); ?>"></td>
                        </tr>
                         <tr>
                            <th>Precision</th>
                        <td><input type="text" name="precision_" required value="<?php echo htmlspecialchars($detalle_equipo['precision_']); ?>"></td>
                        </tr>
                        </table>

                    <div class="if-parrafo">
                         <h3>3. Criterios de aceptación de los certificados o ficha del fabricante</h3><br>
                        </div>
                    <table>
                         <tr>
                            <th>Criterios de aceptación</th>
                        <td><input type="text" name="criterios_aceptacion" required value="<?php echo htmlspecialchars($detalle_equipo['criterios_aceptacion']); ?>"></td>
                        </tr>
                    </table>
                        
                    <label for="imagen">Imagen</label>
                    <input type="file" name="imagen" id="imagen" accept="image/*" onchange="validarImagen()">
                    <br><br>

                    <input type="submit" name="actualizar" value="Actualizar Equipo de Computo">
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

<script>
    function validarImagen() {
        const imagenInput = document.getElementById('imagen');
        const archivo = imagenInput.files[0];

        if (archivo) {
            const img = new Image();
            img.onload = function() {
                if (img.height > 336) {
                    alert("La altura de la imagen no debe ser mayor a 336px.");
                    imagenInput.value = ''; // Limpiar el input de imagen
                }
            };
            img.src = URL.createObjectURL(archivo); // Cargar la imagen
        }
    }
</script>
 