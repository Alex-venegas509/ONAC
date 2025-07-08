<?php session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
}

require '../seguridad/db_config.php';
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = '';
    if (isset($_GET['query'])) {
        $query = $_GET['query'];
    }

    // Consulta modificada para mostrar solo las columnas necesarias y unir con ensayo_cotizacion para obtener acreditado
    // Usamos GROUP BY para evitar duplicados y ORDER BY para ordenar por ID
    $sql = "SELECT f.id, f.cotizacion, f.nombre_empresa, f.nit, f.nombre_cliente, f.direccion, f.ciudad, 
            f.telefono, f.email, ec.acreditado 
            FROM f055 f
            LEFT JOIN ensayo_cotizacion ec ON f.cotizacion = ec.cotizacion";
    
    // Si hay una consulta de búsqueda, añadimos condiciones
    if (!empty($query)) {
        $sql .= " WHERE f.cotizacion LIKE :query OR f.nombre_empresa LIKE :query OR f.nit LIKE :query OR f.nombre_cliente LIKE :query";
    }

    // Añadimos GROUP BY para evitar duplicados y ORDER BY para ordenar por ID
    $sql .= " GROUP BY f.id ORDER BY f.id ASC";
    
    $stmt = $conn->prepare($sql);
    
    // Vinculamos el parámetro de búsqueda si existe
    if (!empty($query)) {
        $searchParam = "%$query%";
        $stmt->bindParam(':query', $searchParam, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Conexión fallida: " . $e->getMessage();
    die();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Informe de Resultados</title>
<link rel="stylesheet" href="..\View\styles\css\registros_informe_resultados_index.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<br>
<header>
      <div class="left">
      <img id="onac" src="../img/sena.png" alt="Imagen 1">
      </div>
      <div class="center">
        <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
        <h2>REGIONAL DISTRITO CAPITAL</h2>
      </div>
      <div class="right">
        <h1>Registro de Informe de Resultados</h1>
    </header>
    </div>
    <form action="buscar_analista.php" method="get">
    <div class="search-container">
        <input type="text" name="query" placeholder="Buscar..." id="search-input">
        <button type="submit" class="btn btn-search">Buscar</button>
    </div>
    </form>

<table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>No. de Cotización</th>
                <th>Nombre de la Empresa</th>
                <th>NIT</th>
                <th>Nombre del Contacto</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Teléfono</th>
                <th>E-mail</th>
                <th>Acreditado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
            if (count($result) > 0) {
                foreach($result as $row) {
                    // Solo mostramos filas que tengan datos (no completamente vacías)
                    if (!empty($row["id"])) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["cotizacion"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["nombre_empresa"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["nit"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["nombre_cliente"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["direccion"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["ciudad"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["telefono"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["email"] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row["acreditado"] ?? 'No') . "</td>";
                        echo '<td>';
                        echo '<div class="btn-container">';
                        echo '<button class="btn btn-edit" onclick="editarRegistro(' . htmlspecialchars($row["id"]) . ')">Editar</button>';
                        echo '<div class="btn-group">';
                        echo '<button class="btn btn-delete" onclick="eliminarRegistro(' . htmlspecialchars($row["id"]) . ')">Eliminar</button> ';
                        echo '<button class="btn btn-view" onclick="verDetalles(' . htmlspecialchars($row["id"]) . ')">Ver detalles</button>';
                        
                        // Validación para descargar PDF dependiendo del valor de acreditado
                        // Usamos el operador de fusión de null (??) para proporcionar un valor predeterminado
                        if (($row["acreditado"] ?? 'No') == "Si") {
                            echo '<a href="../pdf/F055Acreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar PDF Acreditado</button></a>';
                        } else {
                            echo '<a href="../pdf/F055NoAcreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar PDF No Acreditado</button></a>';
                        }
                        
                        echo '</div>'; // Cierre de btn-group
                        echo '</div>'; // Cierre de btn-container
                        echo '</td>';
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='11'>No hay registros</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <a class="back-btn" href="../cliente/index.php">Volver</a>
    <br>
    <script>
        function editarRegistro(id) {
            window.location.href = 'editar_analista.php?id=' + id;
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
$conn = null;
?>