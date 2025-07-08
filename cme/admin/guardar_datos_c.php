<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$codigo = $_POST['codigo'];
$ubicacion = $_POST['ubicacion'];
$fabricante = $_POST['fabricante'];
$web_fabricante = $_POST['web_fabricante'];
$proveedor = $_POST['proveedor'];
$tel_proveedor = $_POST['tel_proveedor'];
$email_proveedor = $_POST['email_proveedor'];
$software = $_POST['software'];
$version = $_POST['version'];
$version_manual = $_POST['version_manual'];
$version_firmware = $_POST['version_firmware'];
$capacidad = $_POST['capacidad'];
$modelo = $_POST['modelo'];
$serie = $_POST['serie'];
$unidad = $_POST['reporte'];
$rango = $_POST['rango'];
$precision = $_POST['presicion'];
$resolucion = $_POST['resolucion'];
$patrones = $_POST['patrones'];
$materiales = $_POST['materiales'];
$punto_calibre = $_POST['punto_calibre'];
$cer_calibracion = $_POST['cer_calibracion'];
$com_intermedias = $_POST['com_intermedias'];

$imagenRutaBD = NULL;
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
    $imagen = $_FILES['imagen'];
    $imagenNombre = basename($imagen['name']);
    $imagenRuta = 'imagenes/' . $imagenNombre;

    if (move_uploaded_file($imagen['tmp_name'], $imagenRuta)) {
        $imagenRutaBD = $imagenRuta;
    } else {
        echo "Error al mover el archivo de imagen.";
        exit;
    }
}

$sql = "INSERT INTO info_general_c (nombre, codigo, ubicacion, fabricante, web_fabricante, proveedor, tel_proveedor, email_proveedor, software, version, version_manual, version_firmware, capacidad, modelo, serie, unidad, rango, precision_, resolucion, patrones, materiales, punto_calibre, cer_calibracion, com_intermedias, imagen) 
VALUES ('$nombre', '$codigo', '$ubicacion', '$fabricante', '$web_fabricante', '$proveedor', '$tel_proveedor', '$email_proveedor', '$software', '$version', '$version_manual', '$version_firmware', '$capacidad', '$modelo', '$serie', '$unidad', '$rango', '$precision', '$resolucion', '$patrones', '$materiales', '$punto_calibre', '$cer_calibracion', '$com_intermedias', '$imagenRutaBD')";

if ($conn->query($sql) === TRUE) {
    echo "Nuevo registro creado con éxito";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
