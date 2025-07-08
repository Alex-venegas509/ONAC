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

$nit = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nit = trim($_POST["nit"]); // elimina espacios en blanco

    if (!empty($nit)) {
        // Si hay algo en el input, buscar por coincidencia
        $sql = "SELECT * FROM clientes WHERE nit LIKE '%$nit%'";
    } else {
        // Si el campo está vacío, mostrar todo
        $sql = "SELECT * FROM clientes";
    }
} else {
    // Si no se ha enviado el formulario, mostrar todo
    $sql = "SELECT * FROM clientes";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lista de Clientes</title>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="..\View\styles\css\clientes_registro_index.css?v=<?= $version ?>">
    </head>
    <div id="toast" class="toast"></div>
    <body>
        <h1><strong>Lista de Clientes</strong></h1>

        <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <div class="contenedor">
  <div class="buscar-nit">
    <input type="text" id="nit" name="nit" placeholder="No. de Nit" value="<?php echo $nit; ?>">
    <button type="submit">Buscar</button>
  </div>

  <div class="buttons">
        <a href="../excel/excel_cliente.php" class="download-button">
  <img src="../img/excel.jpeg" alt="icono" class="btn-icon">
  Descargar
</a>
    <a href="../L_Clientes/index.php" class="btn-Ag">Nuevo Cliente</a>
    <a href="../admin/index.php" class="btn-Back">Volver</a>    
  </div>
</div>
        </form>
       <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>NIT</th>
                    <th>Nombre de la Empresa</th>
                    <th>Nombre del Cliente</th>
                    <th>Cargo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Email</th>
                    <th>Clave de Pago PSE</th>
                    <th>Fecha de Ingreso</th>
                    <th>Actividad Económica</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row["nit"]; ?></td>
                        <td><?php echo $row["nombre_empresa"]; ?></td>
                        <td><?php echo $row["nombre_cliente"]; ?></td>
                        <td><?php echo $row["cargo"]; ?></td>
                        <td><?php echo $row["telefono"]; ?></td>
                        <td><?php echo $row["direccion"]; ?></td>
                        <td><?php echo $row["ciudad"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td><?php echo $row["clave_pago_pse"]; ?></td>
                        <td><?php echo $row["fecha_ingreso"]; ?></td>
                        <td><?php echo $row["actividad_economica"]; ?></td>
                        <td>
                        <div class="buttons_container">
                        <a href="editar_cliente.php?nit=<?php echo $row['nit']; ?>" class="btn-edit">Editar</a>
                        <button type="button" class="btn-delete" data-id="<?php echo $row['nit']; ?>">Eliminar</button>
                        </div>
                    </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
        </div>
        <script>
            document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            fetch('../clientesregistro.php/eliminar_registro.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === 'success') {
                    showToast("Registro eliminado correctamente.");
                    button.closest('tr').remove();
                } else {
                    showToast("Error al eliminar el registro.", 'error');
                }
            })
            .catch(error => {
                console.error('Error en la petición:', error);
                showToast("Error en la conexión con el servidor.", 'error');
            });
        }
    });
});

function showToast(message, type = 'success') {
    const toast = document.getElementById("toast");
    toast.textContent = message;

    toast.style.backgroundColor = type === 'error' ? '#dc3545' : '#00304D';
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000); // se oculta después de 3 segundos
}

            document.getElementById('nit').addEventListener('input', function () {
    if (this.value.trim() === '') {
        this.form.submit(); // envía el formulario si está vacío
    }
});
        </script>
    </body>
    </html>
    <?php
} else {
    echo "<p>No se encuentran clientes registrados.</p>";
    echo '<button type="button" class="btn-custom" onclick="history.back()">Volver</button>';
}
$conn->close();
?>
