<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

require '../seguridad/db_config.php';

$cotizacion = "";
$sql = "";
$params = [];

$no_cotizacion = "";
$sql = "";
$params = [];

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $no_cotizacion = isset($_POST["no_cotizacion"]) ? trim($_POST["no_cotizacion"]) : "";

        if (!empty($no_cotizacion)) {
            $sql = "SELECT * FROM f011 WHERE no_cotizacion LIKE :no_cotizacion";
            $params = [':no_cotizacion' => "%$no_cotizacion%"];
        } else {
            $sql = "SELECT * FROM f011";
        }
    } else {
        $sql = "SELECT * FROM f011 ORDER BY no_cotizacion, id";
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "Conexión fallida: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="..\View\styles\css\registrosf011_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"> 
</head>
<div id="toast" class="toast"></div>
<body>
<form method="POST">
    <div class="center">
      <h3><strong>Listado de Cotizaciones</strong></h3>
    </div>
  <div class="search-wrapper">
    <div class="search-container">
    <input type="text" id="no_cotizacion" name="no_cotizacion" placeholder="No. de cotización" value="<?php echo htmlspecialchars($no_cotizacion ?? ''); ?>">
    <button type="submit" class="btn btn-search">Buscar</button>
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
                <!-- ELIMINADO: ID_Grupo -->
                <th>No. de Cotización</th>
                <th>Fecha de Cotización</th>
                <th>Nombre de la Empresa</th>
                <th>Nombre del Cliente</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>NIT</th>
                <th>Ciudad</th>
                <th>Email</th>
                <th>Observaciones Cliente</th>
                <th>Observaciones Laboratorio</th>
                <th>Respuesta</th>
                <th>ID Lab</th>
                <th>ID Cliente</th>
                <th>Descripción Ítem de Ensayo</th>
                <th>Ensayo a Realizar</th>
                <th>Acreditado</th>
                <th>Método de Ensayo</th>
                <th>Cantidad Ensayos</th>
                <th>Valor Unitario</th>
                <th>Valor Total</th>
                <th>Suma Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($result) > 0) {
                foreach($result as $row) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                    // ELIMINADO: id_grupo
                    echo "<td>" . htmlspecialchars($row["no_cotizacion"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["fecha_cotizacion"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["nombre_empresa"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["nombre_cliente"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["direccion"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["telefono"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["nit"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["ciudad"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["observaciones_cliente"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["observaciones_laboratorio"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["respuesta"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["id_lab"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["id_cliente"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["descripcion_item_ensayo"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["ensayo_a_realizar"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["acreditado"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["metodo_de_ensayo"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["cantidad_ensayos"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["valor_unitario"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["valor_total"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["suma_total"]) . "</td>";
                    echo '<td>';
                    echo '<button class="btn btn-edit" onclick="editarRegistro(' . htmlspecialchars($row["id"]) . ')">Editar</button> ';
                    echo '<button class="btn btn-delete" onclick="eliminarRegistro(' . htmlspecialchars($row["id"]) . ')">Eliminar</button> ';

                    // ACTUALIZADO: Usar PDF unificado con no_cotizacion
                   echo '<a href="../pdf/f011_pdf.php?no_cotizacion=' . urlencode($row["no_cotizacion"]) . '" class="btn btn-pdf">
                        <img src="../img/pdf.png" alt="PDF" style="width:16px; height:16px; vertical-align:middle; margin-right:5px;">
                        PDF
                        </a>';         
                    echo '</td>';
                    echo "</tr>";
                }
            } else {
                // ACTUALIZADO: Cambié colspan de 26 a 25 (eliminamos una columna)
                echo "<tr><td colspan='25'>No hay registros</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
    <script>
        function editarRegistro(id) {
            window.location.href = 'editar.php?id=' + id;
        }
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

            document.getElementById('no_cotizacion').addEventListener('input', function () {
    if (this.value.trim() === '') {
        this.form.submit(); // envía el formulario si está vacío
    }
});
    </script>
</body>
</html>

<?php
$conn = null;
?>