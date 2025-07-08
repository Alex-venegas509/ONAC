<?php
session_start();
if (empty($_SESSION["id"])) {
exit;
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header('Content-Type: application/json');

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "sena";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $conn->connect_error]);
        exit;
    }

    $nit = $_POST["nit"];
    $nombre_empresa = $_POST["nombre_empresa"];
    $nombre_cliente = $_POST["nombre_cliente"];
    $cargo = $_POST["cargo"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $email = $_POST["email"];
    $clave_pago_pse = $_POST["clave_pago_pse"];
    $fecha_ingreso = $_POST["fecha_ingreso"];
    $actividad_economica = $_POST["actividad_economica"];

    $sql = "INSERT INTO clientes (nit, nombre_empresa, nombre_cliente, cargo, telefono, direccion, ciudad, email, clave_pago_pse, fecha_ingreso, actividad_economica) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("sssssssssss", $nit, $nombre_empresa, $nombre_cliente, $cargo, $telefono, $direccion, $ciudad, $email, $clave_pago_pse, $fecha_ingreso, $actividad_economica);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => '¡Registro exitoso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="..\View\styles\css\L_clientes_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<div id="mensajeBox" class="toast" style="display: none;"></div>
<body>
 <div class="container">
    <img src="../img/sena.png" alt="Logo SENA">
    <h2>Formulario de Registro</h2>
    <form id="registroForm" method="post">
      <input type="text" name="nit" placeholder="NIT" required>
      <input type="text" name="nombre_empresa" placeholder="Nombre de la Empresa" required>
      <input type="text" name="nombre_cliente" placeholder="Nombre del Cliente" required>
      <input type="text" name="cargo" placeholder="Cargo">
      <input type="text" name="telefono" placeholder="Teléfono">
      <input type="text" name="direccion" placeholder="Dirección">
      <input type="text" name="ciudad" placeholder="Ciudad">
      <input type="email" name="email" placeholder="Correo Electrónico">
      <input type="password" name="clave_pago_pse" placeholder="Clave de Pago PSE">
      <input type="date" name="fecha_ingreso" placeholder="dd/mm/aaaa" required>
      <textarea name="actividad_economica" placeholder="Actividad Económica" rows="4"></textarea>
  <div class="botonera">
  <button type="button" class="btn-registrar" onclick="enviarFormulario(event)">Registrar</button>
  <a class="btn-registro" href="../clientesregistro.php/index.php">Registros</a>
  <a class="btn-volver" href="../admin/index.php">Volver</a>
</div>
</form>
</body>
<script>

document.addEventListener('DOMContentLoaded', function() {
   
    setTimeout(function() {
        document.querySelector('.toast').classList.remove('show');
    }, 2000); // 

   
    document.querySelector('.toast').classList.add('show');
});

function enviarFormulario() {
    const form = document.getElementById('registroForm');
    const formData = new FormData(form);

    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const mensajeBox = document.getElementById("mensajeBox");
        mensajeBox.innerText = data.message;
        mensajeBox.className = 'toast show ' + (data.success ? 'success' : 'error');
        mensajeBox.style.display = "block";

        if (data.success) {
            form.reset();
        }

        setTimeout(() => {
            mensajeBox.style.display = "none";
        }, 3000);
    })
    .catch(error => {
        const mensajeBox = document.getElementById("mensajeBox");
        mensajeBox.innerText = "Error inesperado en el envío";
        mensajeBox.className = 'toast show error';
        mensajeBox.style.display = "block";

        setTimeout(() => {
            mensajeBox.style.display = "none";
        }, 3000);
    });
}

</script>
</html>