<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

// Conectar a la base de datos utilizando la conexión existente
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$filter = $_POST['filter'] ?? $_GET['filter'] ?? '';

$sql = $filter ? 
    "SELECT * FROM hoja_de_ruta WHERE no_item LIKE '%" . $conn->real_escape_string($filter) . "%'" :
    "SELECT * FROM hoja_de_ruta";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista Hoja de Ruta</title>
    <link rel="stylesheet" href="..\View\styles\css\resultados_hoja_ruta_index.css?v=<?= $version ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <h2><strong>Listado de Hojas de Ruta</strong></h2>
<form method="POST" action="">
    <div class="info">
        <div class="info-left">
            <input type="text" id="filter" name="filter" placeholder="Buscar por ítem" value="<?= htmlspecialchars($filter) ?>">        
            <button type="submit" class="button-buscar">Buscar</button>
        </div>
        <div class="right">
            <a class="back-btn" href="../admin/index.php">Volver</a>
        </div>
    </div>
</form>
    <div class="table-wrapper">
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cotización</th>
                <th>No Ítem</th>
                <th>ID Cliente</th>
                <th>Verificación F011</th>
                <th>Fecha Verificación</th>
                <th>Descripción item ensayo</th>
                <th>Ensayo a realizar</th>
                <th>Método de ensayo</th>
                <th>Cantidad de ensayos</th>
                <th>Id Lab</th>
                <th>fecha recepción Ítem</th>
                <th>fecha entrega Resultados</th>
                <th>No Ítem 2</th>
                <th>Labortatorio ingresa ítems</th>
                <th>Fecha entrega ítems analista</th>
                <th>Hora entrega items</th>
                <th>Nombre analista recibe items</th>
                <th>Fecha ejecución de ensayo</th>
                <th>Fecha entrega items ensayo</th>
                <th>Obs. Laboratorio</th>
                <th>Obs. Cliente</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['cotizacion'] . "</td>";
                        echo "<td>" . $row['no_item'] . "</td>";
                        echo "<td>" . $row['id_cliente'] . "</td>";
                        echo "<td>" . $row['verificacion_f011_cotizacion'] . "</td>";
                        echo "<td>" . $row['fecha_verificacion'] . "</td>";
                        echo "<td>" . $row['descripcion_item_ensayo'] . "</td>";
                        echo "<td>" . $row['ensayo_a_realizar'] . "</td>";
                        echo "<td>" . $row['metodo_de_ensayo'] . "</td>";
                        echo "<td>" . $row['cantidad_ensayos'] . "</td>";
                        echo "<td>" . $row['id_lab'] . "</td>";
                        echo "<td>" . $row['fecha_recepcion_item'] . "</td>";
                        echo "<td>" . $row['fecha_entrega_resultados'] . "</td>";
                        echo "<td>" . $row['no_item_2'] . "</td>";
                        echo "<td>" . $row['laboratorio_ingresa_items'] . "</td>";
                        echo "<td>" . $row['fecha_entrega_items_analista'] . "</td>";
                        echo "<td>" . $row['hora_entrega_items'] . "</td>";
                        echo "<td>" . $row['nombre_analista_recibe_items'] . "</td>";
                        echo "<td>" . $row['fecha_ejecucion_ensayo'] . "</td>";
                        echo "<td>" . $row['fecha_entrega_items_ensayo'] . "</td>";
                        echo "<td>" . $row['observaciones_laboratorio'] . "</td>";
                        echo "<td>" . $row['observaciones_cliente'] . "</td>";
                        echo "<td>";
                        echo "<td>
                        <button class='btn btn-edit' onclick=\"window.location.href='../resultados_hoja_ruta/editar.php?id=" . $row['id'] . "'\">Editar</button>
                        <button type='button' class='btn btn-delete' data-id='{$row['id']}'>Eliminar</button>
                        <a href='../pdf/generar_pdf_py.php?cotizacion={$row['cotizacion']}' target='_blank' class='btn btn-pdf'>
                        <img src='../img/pdf.png' alt='PDF' style='width:16px; height:16px; vertical-align:middle; margin-right:5px;'>
                        PDF
                        </a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='15'>No hay datos disponibles</td></tr>";
                }
                $conn->close();
                ?>
        </tbody>
    </table>
    </div>           
    <script>
    document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            fetch('../resultados_hoja_ruta/eliminar.php', {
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

           document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('filter'); 
    if (input) {
        input.addEventListener('input', function () {
            if (this.value.trim() === '') {
                this.form.submit(); // envía el formulario si el campo está vacío
            }
        });
    }
});
    </script>
</body>
</html>