<?php
session_start();
if (empty($_SESSION["id"])) {
    exit;
}

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$database = "sena";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["nit"])) {
    $nit = $_GET["nit"];
    $sql = "SELECT * FROM clientes WHERE nit = '$nit'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $cliente = $result->fetch_assoc();
    } else {
        echo "Cliente no encontrado.";
        exit;
    }
} else if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Detecta si viene de JavaScript (fetch) usando el encabezado HTTP
    $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    $nit = $_POST["nit"];
    $nombre_empresa = $_POST["nombre_empresa"];
    $nombre_cliente = $_POST["nombre_cliente"];
    $cargo = $_POST["cargo"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $email = $_POST["email"];
    $clave_pago_pse = $_POST["clave_pago_pse"];
    $actividad_economica = $_POST["actividad_economica"];

    $sql = "UPDATE clientes SET 
        nombre_empresa = ?, 
        nombre_cliente = ?, 
        cargo = ?,
        telefono = ?,
        direccion = ?,
        ciudad = ?,
        email = ?,
        clave_pago_pse = ?,
        actividad_economica = ?
        WHERE nit = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $nombre_empresa, $nombre_cliente, $cargo, $telefono, $direccion, $ciudad, $email, $clave_pago_pse, $actividad_economica, $nit);

    if ($stmt->execute()) {
        if ($isAjax) {
            echo "success";
        } else {
            echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #a0f54b;'>Registro Actualizado Correctamente</p>";
            echo '<a href="index.php" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; transition: background-color 0.3s; margin-top: 1rem; font-family: system-ui;">Volver a la lista</a>';
        }
    } else {
        if ($isAjax) {
            echo "error";
        } else {
            echo "<p style='color: black; font-family: system-ui;background-color: #ef2d27;'>Error al Actualizar el Registro: " . $conn->error . "</p>";
        }
    }

    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="..\View\styles\css\clientes_registro_editar_cliente.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <div class="container">
        <h1><strong>Editar Cliente</strong></h1>
        <form method="post" action="editar_cliente.php">
            <input type="hidden" name="nit" value="<?php echo $cliente['nit']; ?>">
            <div class="form-group">
                <label for="nombre_empresa">Nombre de la Empresa:</label>
                <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" value="<?php echo $cliente['nombre_empresa']; ?>" required>
            </div>
            <div class="form-group">
                <label for="nombre_cliente">Nombre del Cliente:</label>
                <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" value="<?php echo $cliente['nombre_cliente']; ?>" required>
            </div>
           
            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" class="form-control" id="cargo" name="cargo" value="<?php echo $cliente['cargo']; ?>" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $cliente['telefono']; ?>" required>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección:</label>
                <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $cliente['direccion']; ?>" required>
            </div>
            <div class="form-group">
                <label for="ciudad">Ciudad:</label>
                <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo $cliente['ciudad']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" class="form-control" id="email" name="email" value="<?php echo $cliente['email']; ?>" required>
            </div>
            <div class="form-group">
                <label for="clave_pago_pse">Clave de Pago PSE:</label>
                <input type="text" class="form-control" id="clave_pago_pse" name="clave_pago_pse" value="<?php echo $cliente['clave_pago_pse']; ?>" required>
            </div>
            <div class="form-group">
                <label for="actividad_economica">Actividad Económica:</label>
                <input type="text" class="form-control" id="actividad_economica" name="actividad_economica" value="<?php echo $cliente['actividad_economica']; ?>" required>
            </div>
            <button type="button" id="btn-guardar" class="btn btn-primary">Guardar Cambios</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <script>
      document.getElementById('btn-guardar').addEventListener('click', () => {
    const form = document.querySelector('form');
    const formData = new FormData(form);

    fetch(window.location.href, {
    method: 'POST',
    headers: {
        'X-Requested-With': 'XMLHttpRequest' // indica que es una petición AJAX
    },
    body: formData
})
    .then(response => response.text())
    .then(result => {
        if (result.trim() === 'success') {
            showToast("Cambios guardados correctamente.");

            setTimeout(() => {
                window.location.href = "http://localhost/ONAC/clientesregistro.php/index.php";
            }, 3000);
        } else {
            showToast("Error al guardar los cambios.", 'error');
        }
    })
    .catch(error => {
        console.error("Error al guardar:", error);
        showToast("Error en la conexión con el servidor.", 'error');
    });
});

function showToast(message, type = 'success') {
        const toast = document.getElementById("toast");
        toast.textContent = message;

        toast.style.backgroundColor = type === 'error' ? '#dc3545' : '#00304D';
        toast.classList.add("show");

        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }
        </script>
</body>
</html>
