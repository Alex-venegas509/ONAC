<?php
session_start();
?>
<?php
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

// Manejo del formulario de actualización de etiquetas
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_labels'])) {
    foreach ($_POST['etiquetas'] as $campo => $etiqueta) {
        $sql_update = "UPDATE etiquetas_campo_e SET etiqueta = ? WHERE campo = ?";
        $stmt_update = mysqli_prepare($db, $sql_update);
        mysqli_stmt_bind_param($stmt_update, 'ss', $etiqueta, $campo);
        mysqli_stmt_execute($stmt_update);
    }
    echo "<script>alert('Etiquetas actualizadas correctamente');
    window.location.href = 'nuevoEquipo.php';
    </script>";
}

// Obtener las etiquetas actuales
$sql_select = "SELECT campo, etiqueta FROM etiquetas_campo_e";
$result = $db->query($sql_select);
$etiquetas = [];
while ($row = $result->fetch_assoc()) {
    $etiquetas[$row['campo']] = $row['etiqueta'];
}

$db->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Etiquetas de Campo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">
    <style>
        .form-container {
            margin: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-control {
            width: 100%;
        }
        

        .floating-buttons {
            position: fixed; /* Fija el botón en la pantalla */
            bottom: 20px; /* Ajusta la distancia desde la parte inferior */
            right: 20px; /* Ajusta la distancia desde la parte derecha */
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 9px; /* Esquinas redondeadas */
            background-color: #39A900; 
            color: black;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.6); /* Sombra para darle un efecto flotante */
            transition: background-color 0.3s; /* Transición suave para el color de fondo */
        }

        .floating-buttons:hover {
            background-color: #007832; /* Color de fondo en hover */
        }

        .floating-buttons:focus {
            outline: none; /* Eliminar el borde por defecto en el foco */
        }


    </style>
</head>
<body>
    <div class="container form-container">
        <h2>Editar Etiquetas de Campo</h2>
        <form action="" method="POST">
            <?php foreach ($etiquetas as $campo => $etiqueta): ?>
                <div class="form-group">
                    <label for="<?php echo $campo; ?>"><?php echo ucfirst(htmlspecialchars($campo)); ?>:</label>
                    <input type="text" id="<?php echo $campo; ?>" name="etiquetas[<?php echo $campo; ?>]" class="form-control" value="<?php echo htmlspecialchars($etiqueta); ?>" required>
                </div>
            <?php endforeach; ?>
            <button type="submit" name="update_labels" class="btn btn-primary">Actualizar Etiquetas</button>
        </form>
    </div>
    <a href="./nuevoEquipo.php">
        <button class="floating-buttons">Regresar</button>
</a>


</body>
</html>
