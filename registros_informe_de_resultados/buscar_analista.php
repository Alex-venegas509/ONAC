<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}
require '../seguridad/db_config.php';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$query = "";
$result = [];

if (isset($_GET['query']) && !empty($_GET['query'])) {
    $query = $_GET['query'];

    $sql = "SELECT id, cotizacion, fecha_recepcion_item, nombre_empresa, nit, email, 
                   observaciones_cliente, descripcion_item_ensayo, fecha_ejecucion_ensayo, acreditado 
            FROM ensayo_cotizacion 
            WHERE cotizacion LIKE ?";
               
    $stmt = $conn->prepare($sql);

    $search = "%$query%"; 
$stmt->bind_param("s", $search,);
$stmt->execute();
$result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados de Búsqueda</title>
<link rel="stylesheet" href="..\View\styles\css\registros_informe_resultados_buscar.css">
</head>
<body>

<a href="index_analista.php" class="back-btn">Volver</a>

<table border="1">
    <thead>
        <tr>
            <th>ID Registro F055</th>
            <th>No. de Cotización</th>
            <th>NIT</th>
            <th>Nombre de la Empresa</th>
            <th>Email</th>
            <th>Fecha de Recepción Item</th>
            <th>Fecha de Ejecución del Ensayo</th>
            <th>Nombre del Producto</th>
            <th>Acreditado / No Acreditado</th>
            <th>Comentario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($result)) {
            foreach ($result as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["cotizacion"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nit"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nombre_empresa"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["fecha_recepcion_item"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["fecha_ejecucion_ensayo"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["descripcion_item_ensayo"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["acreditado"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["observaciones_cliente"]) . "</td>";
                echo '<td>';
                echo '<button class="btn btn-delete" onclick="eliminarRegistro(' . htmlspecialchars($row["id"]) . ')">Eliminar</button>';
                echo '<button class="btn btn-edit" onclick="editarRegistro(' . htmlspecialchars($row["id"]) . ')">Editar</button>';

                if ($row["acreditado"] == "Si") {
                    echo '<a href="../pdf/F011Acreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar PDF Acreditado</button></a>';
                } else {
                    echo '<a href="../pdf/F011NoAcreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar No Acreditado</button></a>';
                }
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No hay resultados</td></tr>";
        }
        ?>
    </tbody>
</table>

<script>
        function editarRegistro(id) {
            window.location.href = 'editar.php?id=' + id;
        }
        
        function eliminarRegistro(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                window.location.href = 'eliminar.php?id=' + id;
            }
        }
        
        function verDetalles(id) {
            window.location.href = 'detalles.php?id=' + id;
        }
    </script>

</body>
</html>

<?php
$conn->close();
?> 
