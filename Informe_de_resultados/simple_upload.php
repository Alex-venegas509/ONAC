<?php session_start();

// Verificar sesión
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("La conexión a la base de datos falló: " . $conn->connect_error);
}
// Verificar sesión
if (empty($_SESSION["id"])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

// Configuración
$maxFileSize = 5 * 1024 * 1024; // 5MB
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
$uploadBaseDir = 'uploads/ensayos/';

// Mapeo de ensayos a carpetas
$ensayoFolders = [
    'ETT' => 'traccion',
    'EDD' => 'dureza', 
    'EAQ' => 'quimico',
    'STEM' => 'metalografico',
    'STED' => 'densidad'
];

try {
    // Validar datos recibidos
    if (!isset($_FILES['image']) || !isset($_POST['ensayo']) || !isset($_POST['slot'])) {
        throw new Exception('Datos incompletos');
    }

    $ensayo = trim($_POST['ensayo']);
    $slot = intval($_POST['slot']);
    $cotizacion = trim($_POST['cotizacion']) ?: 'temp_' . time();
    
    // Validar ensayo
    if (!array_key_exists($ensayo, $ensayoFolders)) {
        throw new Exception('Tipo de ensayo no válido');
    }
    
    // Validar slot
    if ($slot < 1 || $slot > 3) {
        throw new Exception('Número de slot no válido');
    }

    $file = $_FILES['image'];
    
    // Validar errores de subida
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo');
    }
    
    // Validar tamaño
    if ($file['size'] > $maxFileSize) {
        throw new Exception('El archivo es muy grande. Máximo 5MB');
    }
    
    // Validar tipo MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        throw new Exception('Tipo de archivo no permitido');
    }
    
    // Obtener extensión
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
        throw new Exception('Extensión no permitida');
    }
    
    // Crear estructura de carpetas
    $ensayoFolder = $ensayoFolders[$ensayo];
    $targetDir = $uploadBaseDir . $ensayoFolder . '/';
    
    if (!file_exists($targetDir)) {
        if (!mkdir($targetDir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio');
        }
    }
    
    // Generar nombre único del archivo
    $timestamp = time();
    $randomString = substr(md5(uniqid(rand(), true)), 0, 8);
    $fileName = $cotizacion . '_' . $ensayo . '_' . $slot . '_' . $timestamp . '_' . $randomString . '.' . $extension;
    $targetPath = $targetDir . $fileName;
    
    // Verificar si ya existe un archivo para esta combinación y eliminarlo
    $pattern = $targetDir . $cotizacion . '_' . $ensayo . '_' . $slot . '_*';
    $existingFiles = glob($pattern);
    foreach ($existingFiles as $existingFile) {
        if (file_exists($existingFile)) {
            unlink($existingFile);
        }
    }
    
    // Mover archivo
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception('Error al guardar el archivo');
    }
    
    // Optimizar imagen (opcional)
    optimizeImage($targetPath, $mimeType);
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'message' => 'Imagen guardada correctamente',
        'filename' => $fileName,
        'filepath' => $targetPath,
        'ensayo' => $ensayo,
        'slot' => $slot,
        'size' => filesize($targetPath)
    ]);
    
} catch (Exception $e) {
    // Eliminar archivo si se subió pero falló algo
    if (isset($targetPath) && file_exists($targetPath)) {
        unlink($targetPath);
    }
    
    error_log("Error en simple_upload.php: " . $e->getMessage());
    
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Optimizar imagen
 */
function optimizeImage($filepath, $mimeType, $quality = 85) {
    try {
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($filepath);
                if ($image) {
                    imagejpeg($image, $filepath, $quality);
                    imagedestroy($image);
                }
                break;
                
            case 'image/png':
                $image = imagecreatefrompng($filepath);
                if ($image) {
                    imagepng($image, $filepath, 6);
                    imagedestroy($image);
                }
                break;
        }
    } catch (Exception $e) {
        error_log('Error optimizando imagen: ' . $e->getMessage());
    }
}
?>