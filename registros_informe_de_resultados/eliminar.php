<?php
session_start();
if (empty($_SESSION["id"])) {
    echo "Sesión no válida";
    exit;
}

require '../seguridad/db_config.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Eliminar el registro de la base de datos
        $sql = "DELETE FROM f055 WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Verificar si realmente se eliminó algún registro
            if ($stmt->rowCount() > 0) {
                echo "success";
            } else {
                echo "No se encontró el registro a eliminar";
            }
        } else {
            echo "Error al ejecutar la eliminación";
        }
        
    } catch(PDOException $e) {
        echo "Error de base de datos: " . $e->getMessage();
    }
    
    $conn = null;
} else {
    echo "ID de registro no especificado";
}
?>