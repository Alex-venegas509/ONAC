<?php
session_start();

// Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear conexión con la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar si la conexión falló
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener los datos del formulario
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
$uso_previsto = $_POST['uso_previsto_mrc'];
$valor_certificado = $_POST['valor_certificado'];
$incertidumbre = $_POST['incertidumbre'];
$precicion = $_POST['precision_'];
$exactitud = $_POST['exactitud'];
$rango_uso = $_POST['rango_uso'];
$aplicacion = $_POST['aplicacion'];
$criterios_aceptacion = $_POST['criterios_aceptacion'];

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

$sql = "INSERT INTO info_general_patrones(nombre, codigo_referencia, codigo_lote, ubicacion, organismo, web_organismo, proveedor, tel_proveedor, email_proveedor, fecha_emision, uso_previsto_mrc, valor_certificado, incertidumbre, precision_, exactitud, rango_uso, aplicacion, criterios_aceptacion, imagen)
VALUES ('$nombre','$codigo_referencia', '$codigo_lote', '$ubicacion', '$organismo', '$web_organismo', '$proveedor', '$tel_proveedor', '$email_proveedor', '$fecha_emision', '$uso_previsto', '$valor_certificado', '$incertidumbre', '$precicion', '$exactitud', '$rango_uso', '$aplicacion', '$criterios_aceptacion', '$imagenRutaBD') ";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Registro exitoso.');
            window.location.href = 'patrones_registrados.php';
          </script>";
} else {
    echo "<script>
            alert('Error. No se pudo hacer el registro.');
            window.location.href = 'registrarPatron.php';
          </script>";
}

?>
