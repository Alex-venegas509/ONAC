<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "SELECT * FROM f011 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Registro no encontrado.";
        exit;
    }

    $stmt->close();
} else {
    echo "ID de registro no especificado.";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cotización</title>
    <link rel="stylesheet" href="..\View\styles\css\registrosf011_editar.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <div class="container">
    <h1><strong>Editar Cotización</strong></h1>
    <form method="POST" action="guardar_edicion.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <div class="form-group">
        <label for="no_cotizacion">No. de Cotización:</label>
        <input type="text" class="form-control" id="no_cotizacion" name="no_cotizacion" value="<?php echo $row['no_cotizacion']; ?>" required>
        </div>
        <div class="form-group">
        <label for="fecha_cotizacion">Fecha de Cotización:</label>
        <input type="date" class="form-control" id="fecha_cotizacion" name="fecha_cotizacion" value="<?php echo $row['fecha_cotizacion']; ?>" required>
        </div>
        <div class="form-group">
        <label for="nombre_empresa">Nombre de la Empresa:</label>
        <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" value="<?php echo $row['nombre_empresa']; ?>" required>
        </div>
        <div class="form-group">
        <label for="nombre_cliente">Nombre del Cliente:</label>
        <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" value="<?php echo $row['nombre_cliente']; ?>" required>
        </div>
        <div class="form-group">
        <label for="direccion">Dirección:</label>
        <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $row['direccion']; ?>" required>
        </div>
        <div class="form-group">
        <label for="telefono">Teléfono:</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $row['telefono']; ?>" required>
        </div>
        <div class="form-group">
        <label for="nit">NIT:</label>
        <input type="text" class="form-control" id="nit" name="nit" value="<?php echo $row['nit']; ?>" required>
        </div>
        <div class="form-group">
        <label for="ciudad">Ciudad:</label>
        <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo $row['ciudad']; ?>" required>
        </div>
        <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" required>
        </div>
        <div class="form-group">
        <label for="observaciones_cliente">Observaciones del Cliente:</label>
        <textarea class="form-control" id="observaciones_cliente" name="observaciones_cliente" required><?php echo $row['observaciones_cliente']; ?></textarea>
        </div>
        <div class="form-group">
        <label for="observaciones_laboratorio">Observaciones del Laboratorio:</label>
        <textarea class="form-control" id="observaciones_laboratorio" name="observaciones_laboratorio" required><?php echo $row['observaciones_laboratorio']; ?></textarea>
        </div>
        <div class="form-group">
        <label for="respuesta">Respuesta:</label>
        <input type="text" class="form-control" id="respuesta" name="respuesta" value="<?php echo $row['respuesta']; ?>" required>
        </div>
        <div class="form-group">
        <label for="id_lab">ID Lab:</label>
        <input type="text" class="form-control" id="id_lab" name="id_lab" value="<?php echo $row['id_lab']; ?>" required>
        </div>
        <div class="form-group">
        <label for="id_cliente">ID Cliente:</label>
        <input type="text" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo $row['id_cliente']; ?>" required>
        </div>
        <div class="form-group">
        <label for="descripcion_item_ensayo">Descripción Ítem de Ensayo:</label>
        <input type="text" class="form-control" id="descripcion_item_ensayo" name="descripcion_item_ensayo" value="<?php echo $row['descripcion_item_ensayo']; ?>" required>
        </div>
        <div class="form-group">
        <label for="ensayo_a_realizar">Ensayo a Realizar:</label>
        <input type="text" class="form-control" id="ensayo_a_realizar" name="ensayo_a_realizar" value="<?php echo $row['ensayo_a_realizar']; ?>" required>
        </div>
        <div class="form-group">
        <label for="acreditado">Acreditado:</label>
        <input type="text" class="form-control" id="acreditado" name="acreditado" value="<?php echo $row['acreditado']; ?>" required>
        </div>
        <div class="form-group">
        <label for="metodo_de_ensayo">Método de Ensayo:</label>
        <input type="text" class="form-control" id="metodo_de_ensayo" name="metodo_de_ensayo" value="<?php echo $row['metodo_de_ensayo']; ?>" required>
        </div>
        <div class="form-group">
        <label for="cantidad_ensayos">Cantidad de Ensayos:</label>
        <input type="text" class="form-control" id="cantidad_ensayos" name="cantidad_ensayos" value="<?php echo $row['cantidad_ensayos']; ?>" required>
        </div>
        <div class="form-group">
        <label for="valor_unitario">Valor Unitario:</label>
        <input type="text" class="form-control" id="valor_unitario" name="valor_unitario" value="<?php echo $row['valor_unitario']; ?>" required>
        </div>
        <div class="form-group">
        <label for="valor_total">Valor Total:</label>
        <input type="text" class="form-control" id="valor_total" name="valor_total" value="<?php echo $row['valor_total']; ?>" required>
        </div>
        <button type="submit" id="btn-guardar">Guardar Cambios</button>
    </form>
    <button class="btn-back" onclick="window.history.back()">Volver</button>
    </div>
    <script>
        document.getElementById('btn-guardar').addEventListener('click', (e) => { // Agrega 'e' para el evento
    e.preventDefault(); // Evita el envío tradicional del formulario que causa la recarga de la página

    const form = document.querySelector('form');
    const formData = new FormData(form);

    fetch('guardar_edicion.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Verifica si la respuesta HTTP es OK (status 200-299)
        if (!response.ok) {
            // Si la respuesta no es OK, lanza un error con el mensaje de estado HTTP
            throw new Error(`Error de red o servidor: ${response.status} ${response.statusText}`);
        }
        return response.json(); // ¡IMPORTANTE! Cambia a .json()
    })
    .then(result => {
        // console.log("Respuesta del servidor:", result); // Para depuración

        if (result.status === 'success') {
            showToast(result.message, 'success'); // Pasa el tipo explícitamente

            setTimeout(() => {
                window.location.href = "http://localhost/ONAC/registrosf011/index.php";
            }, 3000); // 3 segundos para el éxito antes de redirigir
        } else {
            showToast(result.message, 'error'); // Usa el mensaje de error del JSON
            // NO redirijas en caso de error, para que el usuario pueda ver el mensaje y corregir.
        }
    })
    .catch(error => {
        console.error("Error en la solicitud Fetch:", error);
        showToast("Error en la conexión con el servidor o al procesar la respuesta: " + error.message, 'error');
    });
});

function showToast(message, type = 'success') {
    const toast = document.getElementById("toast");
    toast.textContent = message;

    // Quita cualquier clase de estilo anterior para evitar conflictos
    toast.classList.remove("success", "error");

    // Aplica los estilos y clases según el tipo
    if (type === 'error') {
        toast.style.backgroundColor = '#dc3545'; // Rojo para error
        toast.classList.add("error");
    } else {
        toast.style.backgroundColor = '#00304D'; // Azul oscuro para éxito
        toast.classList.add("success");
    }

    toast.classList.add("show");

    // Define un tiempo de visibilidad mayor para los errores
    const displayTime = (type === 'error') ? 7000 : 3000; // 7 segundos para error, 3 para éxito

    setTimeout(() => {
        toast.style.transform = 'translateY(-20px)'; // Pequeño movimiento para ocultar
        toast.style.opacity = '0'; // Desaparece suavemente
        setTimeout(() => {
            toast.classList.remove("show"); // Quita la clase 'show' una vez oculto
        }, 500); // Pequeño retraso para que la transición de opacidad termine
    }, displayTime);
}
    </script>
</body>
</html>
