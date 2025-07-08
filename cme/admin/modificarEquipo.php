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

// Procesar el formulario de actualización del equipo
if (isset($_POST['actualizar'])) {
    $id = $_POST['id']; // Este campo se obtiene automáticamente
    $nombre = $_POST['nombre'];
    $codigo = $_POST['codigo']; // Este campo se obtiene automáticamente
    $ubicacion = $_POST['ubicacion'];
    $fabricante = $_POST['fabricante'];
    $web_fabricante = $_POST['web_fabricante'];
    $proveedor = $_POST['proveedor'];
    $tel_proveedor = $_POST['tel_proveedor'];
    $email_proveedor = $_POST['email_proveedor'];
    $software_version = $_POST['software_version'];
    $version_manual = $_POST['version_manual'];
    $version_firmware = $_POST['version_firmware'];
    $capacidad = $_POST['capacidad'];
    $modelo = $_POST['modelo'];
    $serie = $_POST['serie'];
    $unidad = $_POST['unidad'];
    $rango = $_POST['rango'];
    $precision = $_POST['precision'];
    $resolucion = $_POST['resolucion'];
    $patrones = $_POST['patrones'];
    $materiales = $_POST['materiales'];
    $punto_calibre = $_POST['punto_calibre'];
    $cer_calibracion = $_POST['cer_calibracion'];
    $com_intermedias = $_POST['com_intermedias'];
    $imagen = '';
    

     /* Inicializar variable para la imagen para
     Mantener la imagen existente por defecto*/
    $imagen = $detalle_equipo['imagen'];

    // Guardar la imagen en el servidor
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
    } else {
        echo "No se ha subido ningún archivo o hubo un error en la subida.";
    }
    
    // Actualizar el equipo en la base de datos
    $sql_actualizar_equipo = "UPDATE info_general_e SET nombre = ?, codigo = ?, ubicacion = ?, fabricante = ?, web_fabricante = ?, proveedor = ?, tel_proveedor = ?, email_proveedor = ?, software_version = ?, version_manual = ?, version_firmware = ?, capacidad = ?, modelo = ?, serie = ?, unidad = ?, rango = ?, precision_ = ?, resolucion = ?, patrones = ?, materiales = ?, punto_calibre = ?, cer_calibracion = ?, com_intermedias = ?, imagen = ? WHERE id =?";
    $stmt_actualizar_equipo = mysqli_prepare($db, $sql_actualizar_equipo);
    mysqli_stmt_bind_param($stmt_actualizar_equipo, 'ssssssssssssssssssssssssi', $nombre, $codigo, $ubicacion, $fabricante, $web_fabricante, $proveedor, $tel_proveedor, $email_proveedor, $software_version, $version_manual, $version_firmware, $capacidad, $modelo, $serie, $unidad, $rango, $precision, $resolucion, $patrones, $materiales, $punto_calibre, $cer_calibracion, $com_intermedias, $imagen, $id);
    $resultado_actualizar_equipo = mysqli_stmt_execute($stmt_actualizar_equipo);

    if ($resultado_actualizar_equipo) {
        echo "
        <script>
            alert('El equipo se ha actualizado correctamente');
            window.location.href = 'vistaEquipos.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Error al actualizar el equipo: " . $stmt_actualizar_equipo->error . "');
            window.location.href = 'visyaEquipos.php';
        </script>";
    }

    // Cerrar la declaración y la conexión
    $stmt_actualizar_equipo->close();
    $db->close();

}
?>
<style>/* Reset básico */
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

input[type="text"], input[type="file"], input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    color: #333;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

input[type="file"] {
    padding: 6px;
}

.formulario {
    background-color: #fafafa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.vertical-table td input {
    width: 100%;
}

.if-parrafo {
    margin-top: 20px;
}

.floating-buttons {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #00AF00;
    color: black;
    padding: 15px;
    border-radius: 50%;
    border: none;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease;
}

.floating-buttons:hover {
    background-color:rgb(136, 247, 92);
}

@media (max-width: 768px) {
    th, td {
        font-size: 14px;
        padding: 8px;
    }

    input[type="submit"], input[type="text"], input[type="file"] {
        font-size: 14px;
    }
}</style>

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
                           <th>Codigo(no modifique el codigo del equipo)</th>
                        <td><input type="text" name="codigo" required value="<?php echo htmlspecialchars($detalle_equipo['codigo']); ?>"></td>                     
                        </tr>
                        <tr>
                           <th>Nombre</th>
                        <td><input type="text" name="nombre" required value="<?php echo htmlspecialchars($detalle_equipo['nombre']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Ubicacion</th>
                        <td><input type="text" name="ubicacion" required value="<?php echo htmlspecialchars($detalle_equipo['ubicacion']); ?>"></td>
                        </tr>
                        <tr>  
                            <th>Fabricante</th> 
                        <td><input type="text" name="fabricante" required value="<?php echo htmlspecialchars($detalle_equipo['fabricante']); ?>"></td>
                        </tr>
                         <tr>
                            <th>Web fabricante</th>
                        <td><input type="text" name="web_fabricante" required value="<?php echo htmlspecialchars($detalle_equipo['web_fabricante']); ?>"></td>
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
                            <th>Version del software</th>
                        <td><input type="text" name="software_version" required value="<?php echo htmlspecialchars($detalle_equipo['software_version']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Version manual</th>
                        <td><input type="text" name="version_manual" required value="<?php echo htmlspecialchars($detalle_equipo['version_manual']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Version de firmware</th>
                        <td><input type="text" name="version_firmware" required value="<?php echo htmlspecialchars($detalle_equipo['version_firmware']); ?>"></td>
                        </tr>

                        </tbody>
                        </table>
                        <div class="if-parrafo">
                         <h3>2. Características</h3><br>
                        </div>

                    <table class="vertical-table">
                        <tr>
                            <th>Capacidad</th>
                        <td><input type="text" name="capacidad" required value="<?php echo htmlspecialchars($detalle_equipo['capacidad']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Modelo</th>
                        <td><input type="text" name="modelo" required value="<?php echo htmlspecialchars($detalle_equipo['modelo']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Serie</th>
                       <td><input type="text" name="serie" required value="<?php echo htmlspecialchars($detalle_equipo['serie']); ?>"></td> 
                        </tr>
                        <tr>
                            <th>Unidad de reporte</th>
                       <td><input type="text" name="unidad" required value="<?php echo htmlspecialchars($detalle_equipo['unidad']); ?>"></td> 
                        </tr>
                        <tr>
                            <th>Rango</th>
                        <td><input type="text" name="rango" required value="<?php echo htmlspecialchars($detalle_equipo['rango']); ?>"></td>
                        </tr>
                         <tr>
                            <th>Precision</th>
                        <td><input type="text" name="precision" required value="<?php echo htmlspecialchars($detalle_equipo['precision_']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Resolucion</th>
                        <td><input type="text" name="resolucion" required value="<?php echo htmlspecialchars($detalle_equipo['resolucion']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Patrones</th>
                       <td><input type="text" name="patrones" required value="<?php echo htmlspecialchars($detalle_equipo['patrones']); ?>"></td>
                        </tr>
                        <tr>
                            <th>Materiales</th>
                       <td><input type="text" name="materiales" required value="<?php echo htmlspecialchars($detalle_equipo['materiales']); ?>"></td> 
                        </tr>

                    </table>   

                    <div class="if-parrafo">
                         <h3>3. Puntos de calibracion</h3><br>
                        </div>
                    
                    <div class="if-parrafo">
                         <h3>3. Puntos de calibracion</h3><br>
                        </div>
                    <table>
                         <tr>
                            <th>Punto de calibre</th>
                        <td><input type="text" name="punto_calibre" required value="<?php echo htmlspecialchars($detalle_equipo['punto_calibre']); ?>"></td>
                        </tr>
                    </table>
                        
                    <div class="if-parrafo">
                         <h3>4. Criterios de aceptación de los certificados de calibración</h3><br>
                        </div>
                        <table>
                        <tr>
                            <th>certificados de calibración</th>
                        <td><input type="text" name="cer_calibracion" required value="<?php echo htmlspecialchars($detalle_equipo['cer_calibracion']); ?>"></td>
                        </tr>
                        </table>

                    <div class="if-parrafo">
                         <h3>5. Criterios de aceptación de las comprobaciones intermedias</h3><br>
                        </div> 
                        <table>
                            <tr>
                                <th>Criterios de aceptación</th>
                                <td> <input type="text" name="com_intermedias" required value="<?php echo htmlspecialchars($detalle_equipo['com_intermedias']); ?>"></td>
                            </tr>
                        </table>
                        <label for="imagen">Imagen</label>
                        <input type="file" name="imagen" id="imagen" accept="image/*" onchange="validarImagen()">
                        <br>


                        <input type="submit" name="actualizar" value="Actualizar equipo">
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