<?php
$host = 'localhost';
$usuario = 'root';
$password = '';
$database = 'cme';

// Crear una conexión a la base de datos
$db = new mysqli($host, $usuario, $password, $database);

// Comprobar la conexión
if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);
}

// Array para errores
$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Escapar la entrada de 'documento'
    $documento = $db->real_escape_string($_POST['documento']);
    $new_password = $db->real_escape_string($_POST['new_password']);

    // Verificar si el documento existe en la base de datos
    $query = "SELECT id FROM usuarios WHERE documento = '$documento'";
    $result = $db->query($query);

    if ($result->num_rows > 0) {
        // Guardar la contraseña sin encriptar
        $update_query = "UPDATE usuarios SET clave = '$new_password' WHERE documento = '$documento'";

        if ($db->query($update_query)) {
            
            echo '<script type="text/javascript">
            alert("Contraseña actualizada correctamente")
            window.location.href="login.php";
            </script>';

        } else {
            $errors[] = "No se pudo actualizar la contraseña. Error: " . $db->error;
        }
    } else {
        $errors[] = "El documento ingresado no está registrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cambio de Contraseña</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Cambio de Contraseña</h2>
    <p class="text-center">Ingresa tu documento y tu nueva contraseña para actualizarla.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="" class="form-signin">
        <div class="form-group">
            <label for="documento">Documento:</label>
            <input id="documento" type="text" class="form-control" name="documento" placeholder="Documento" required>
        </div>
        <div class="form-group">
            <label for="new_password">Nueva Contraseña:</label>
            <input id="new_password" type="text" class="form-control" name="new_password" placeholder="Nueva Contraseña" required>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Cambiar contraseña</button>
    </form>
</div>
</body>
</html>
