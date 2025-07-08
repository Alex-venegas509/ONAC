<?php
session_start();
if (empty($_SESSION["id"])) {
exit;
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$host = "localhost"; 
$usuario = "root"; 
$contrasena = ""; 
$nombre_base_de_datos = "sena"; 
$conn = new mysqli($host, $usuario, $contrasena, $nombre_base_de_datos);
if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}

$nit = "";
if (isset($_POST['buscar'])) {
    $nit = $_POST['nit'];
    $sql = "SELECT * FROM ensayo_cotizacion WHERE nit LIKE '%$nit%'";
} else {
    $sql = "SELECT * FROM ensayo_cotizacion";
}

$result = $conn->query($sql);

// Manejar eliminación vía POST (para JavaScript)
if (isset($_POST['id']) && !isset($_POST['buscar'])) {
    $id = intval($_POST['id']); // Usar intval para seguridad
    $sql = "DELETE FROM ensayo_cotizacion WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo "success"; // Respuesta que espera el JavaScript
        exit; // Importante: terminar la ejecución aquí
    } else {
        echo "error"; // Respuesta de error
        exit;
    }
}

// Manejar eliminación vía GET (para enlaces directos)
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']); // Usar intval para seguridad
    $sql = "DELETE FROM ensayo_cotizacion WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #a0f54b;'>Registro Eliminado Exitosamente</p>";
        // Redireccionar para evitar reenvío del formulario
        echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 2000);</script>";
    } else {
        echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #ef2d27;'>Error al Eliminar el Registro: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Datos</title>
    <link rel="stylesheet" href="..\View\styles\css\registro_db_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <h1><strong>Datos Registrados</strong></h1>
    
    <!-- Formulario de búsqueda -->
    <form method="POST" action="">
    <div class="search-wrapper">
        <div class="search-container">
        <input type="text" id="nit" name="nit" placeholder="No. de Nit" value="<?php echo $nit; ?>">
        <button type="submit" name="buscar">Buscar</button>
    </div>
        <div class = "right">
        <a href="../excel/excel_registro_bd.php" class="download-button">
  <img src="../img/excel.jpeg" alt="icono" class="btn-icon">
  Descargar
</a>
        <a href="../admin/index.php" class="button">Volver</a>
        </div>
    </div>
    </form>
    <div class="table-wrapper">
    <table>
        <thead>
        <tr>
            <th>Tipo Cliente</th>
            <th>Beneficiario</th>
            <th>ID Lab</th>
            <th>Cotizacion</th>
            <th>NIT</th>
            <th>Nombre de la empresa</th>
            <th>Nombre del cliente</th>
            <th>Cargo</th>
            <th>Telefono</th>
            <th>Direccion</th>
            <th>Ciudad</th>
            <th>E-mail</th>
            <th>ID cliente</th>
            <th>Descripcion del item del ensayo</th>
            <th>Ensayo a realizar</th>
            <th>Metodo de ensayo</th>
            <th>Acreditado</th>
            <th>Criterio de aceptacion del item</th>
            <th>Inspeccion realizada por</th>
            <th>Los items cumplen las condiciones de aceptacion</th>
            <th>Observaciones del laboratorio</th>
            <th>Observación del Cliente</th>
            <th>Laboratorio Asociado</th>
            <th>Fecha de recepcion de item</th>
            <th>Fecha pactada de entrega de resultados por parte del analista</th>
            <th>Fecha de entrega item al analista</th>
            <th>Fecha de ejecucion del ensayo</th>
            <th>No. Prefactura</th>
            <th>Referencia de pago</th>
            <th>Valor contratado</th>
            <th>Pago realizado</th>
            <th>Fecha de pago</th>
            <th>Fecha pactada de entrega de informe cliente</th>
            <th>Fecha de emision de informe</th>
            <th>Fecha de entrega del informe al cliente</th>
            <th>Fecha de Recepcion de la Solicitud</th>
            <th>Fecha de Cotizacion</th>
            <th>Fecha de aprobacion de la cotizacion</th>
            <th>Aprobacion por parte del cliente</th>
            <th>Fecha de recepcion / fecha de emision del ensayo</th>
            <th>Fecha de envio de encuesta de satisfaccion</th>
            <th>Fecha de Diligenciamiento</th>
            <th>NO. Factura electronica Siff Nacion</th>
            <th>Acciones</th>
        </tr>
        <?php
        // Mostrar datos
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                // Mostrar los datos de cada columna
                echo "<td>" . $row["tipo_cliente"] . "</td>";
                echo "<td>" . $row["beneficiario"] . "</td>";
                echo "<td>" . $row["id_lab"] . "</td>";
                echo "<td>" . $row["cotizacion"] . "</td>";
                echo "<td>" . $row["nit"] . "</td>";
                echo "<td>" . $row["nombre_empresa"] . "</td>";
                echo "<td>" . $row["nombre_cliente"] . "</td>";
                echo "<td>" . $row["cargo"] . "</td>";
                echo "<td>" . $row["telefono"] . "</td>";
                echo "<td>" . $row["direccion"] . "</td>";
                echo "<td>" . $row["ciudad"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["id_cliente"] . "</td>";
                echo "<td>" . $row["descripcion_item_ensayo"] . "</td>";
                echo "<td>" . $row["ensayo_a_realizar"] . "</td>";
                echo "<td>" . $row["metodo_de_ensayo"] . "</td>";
                echo "<td>" . $row["acreditado"] . "</td>";
                echo "<td>" . $row["criterio_aceptacion_item"] . "</td>";
                echo "<td>" . $row["inspeccion_realizada_por"] . "</td>";
                echo "<td>" . $row["items_cumplen_condiciones"] . "</td>";
                echo "<td>" . $row["observaciones_laboratorio"] . "</td>";
                echo "<td>" . $row["observaciones_cliente"] . "</td>";
                echo "<td>" . $row["laboratorio_asociado"] . "</td>";
                echo "<td>" . $row["fecha_recepcion_item"] . "</td>";
                echo "<td>" . $row["fecha_entrega_resultados"] . "</td>";
                echo "<td>" . $row["fecha_entrega_item_analista"] . "</td>";
                echo "<td>" . $row["fecha_ejecucion_ensayo"] . "</td>";
                echo "<td>" . $row["no_prefactura"] . "</td>";
                echo "<td>" . $row["referencia_pago"] . "</td>";
                echo "<td>" . $row["valor_contratado"] . "</td>";
                echo "<td>" . $row["pago_realizado"] . "</td>";
                echo "<td>" . $row["fecha_pago"] . "</td>";
                echo "<td>" . $row["fecha_pactada_de_entrega_de_informe_cliente"] . "</td>";
                echo "<td>" . $row["fecha_emision_informe"] . "</td>";
                echo "<td>" . $row["fecha_entrega_informe_cliente"] . "</td>";
                echo "<td>" . $row["fecha_recepcion_solicitud"] . "</td>";
                echo "<td>" . $row["fecha_cotizacion"] . "</td>";
                echo "<td>" . $row["fecha_aprobacion_cotizacion"] . "</td>";
                echo "<td>" . $row["aprobacion_cliente"] . "</td>";
                echo "<td>" . $row["fecha_recepcion_emision"] . "</td>";
                echo "<td>" . $row["envio_encuesta_satisfaccion"] . "</td>";
                echo "<td>" . $row["fecha_diligenciamiento"] . "</td>";
                echo "<td>" . $row["factura_electronica"] . "</td>";
             
                echo "<td><div class='action-buttons'>
                        <a class='btn-editar' href='../registro_bd/editarbd.php?id=" . $row["id"] . "'>Editar</a>
                        <a class='btn-eliminar' data-id='{$row['id']}'>Eliminar</a>
                    </div></td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='40'>No hay registros encontrados</td></tr>";
        }
        ?>
        </thead>
    </table>
    </div>
    <script>
        function editarRegistro(id) {
            window.location.href = 'editar.php?id=' + id;
        }

        document.querySelectorAll('.btn-eliminar').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            fetch('../registro_bd/index.php', {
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
