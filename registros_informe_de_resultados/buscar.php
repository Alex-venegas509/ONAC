<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit();
}
require '../seguridad/db_config.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "";
    $result = [];

    if (isset($_GET['query']) && !empty($_GET['query'])) {
        $query = $_GET['query'];

        // Consulta corregida con las columnas que sí existen (basada en tu index.php)
        $sql = "SELECT f.id, f.cotizacion, f.nombre_empresa, f.nit, f.nombre_cliente, f.direccion, f.ciudad, 
                f.telefono, f.email, ec.acreditado 
                FROM f055 f
                LEFT JOIN ensayo_cotizacion ec ON f.cotizacion = ec.cotizacion
                WHERE f.cotizacion LIKE :query OR f.nombre_empresa LIKE :query OR f.nit LIKE :query OR f.nombre_cliente LIKE :query
                GROUP BY f.id ORDER BY f.id ASC";
                   
        $stmt = $conn->prepare($sql);
        $searchParam = "%$query%";
        $stmt->bindParam(':query', $searchParam, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Resultados de Búsqueda</title>
<link rel="stylesheet" href="..\View\styles\css\registros_informe_resultados_buscar.css">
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
        <h1>Resultados de Búsqueda</h1>
    </header>
</div>

<!-- Contenedor para mostrar mensajes -->
<div id="mensaje" style="display: none; padding: 10px; border-radius: 5px; margin: 10px 0; text-align: center; font-weight: bold;"></div>

<a href="index.php" class="back-btn">Volver</a>

<?php if (!empty($query)): ?>
    <p><strong>Búsqueda:</strong> "<?php echo htmlspecialchars($query); ?>"</p>
<?php endif; ?>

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
        if (!empty($result) && count($result) > 0) {
            foreach ($result as $row) {
                if (!empty($row["id"])) {
                    echo "<tr id='fila-" . htmlspecialchars($row["id"]) . "'>";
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
                    echo '<button class="btn btn-danger btn-eliminar" data-id="' . htmlspecialchars($row["id"]) . '">Eliminar</button> ';
                    echo '<button class="btn btn-view" onclick="verDetalles(' . htmlspecialchars($row["id"]) . ')">Ver detalles</button>';
                    
                    if ($row["acreditado"] == "Si") {
                        echo '<a href="../pdf/F011Acreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar PDF Acreditado</button></a>';
                    } else {
                        echo '<a href="../pdf/F011NoAcreditado.php?id=' . htmlspecialchars($row["id"]) . '"><button class="btn btn-pdf">Descargar No Acreditado</button></a>';
                    }
                    echo '</div>'; // Cierre de btn-group
                    echo '</div>'; // Cierre de btn-container
                    echo '</td>';
                    echo "</tr>";
                }
            }
        } else {
            if (!empty($query)) {
                echo "<tr><td colspan='11'>No se encontraron resultados para: \"" . htmlspecialchars($query) . "\"</td></tr>";
            } else {
                echo "<tr><td colspan='11'>Ingrese un término de búsqueda</td></tr>";
            }
        }
        ?>
    </tbody>
</table>

<script>
// Funciones para los botones
function editarRegistro(id) {
    window.location.href = 'editar.php?id=' + id;
}

function verDetalles(id) {
    window.location.href = 'detalles.php?id=' + id;
}

// AJAX para eliminación
$(document).ready(function() {
    $('.btn-eliminar').on('click', function(e) {
        e.preventDefault();
        
        var id = $(this).data('id');
        var fila = $('#fila-' + id);
        
        if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
            $.ajax({
                type: 'GET',
                url: 'eliminar.php',
                data: { id: id },
                beforeSend: function() {
                    $('#mensaje').text('Eliminando registro...').css({
                        'background-color': '#fff3cd',
                        'color': '#856404',
                        'border': '1px solid #ffeaa7'
                    }).fadeIn();
                },
                success: function(response) {
                    console.log("Respuesta del servidor:", response);
                    
                    if (response.trim() === 'success') {
                        $('#mensaje').text('¡Registro eliminado exitosamente!').css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border': '1px solid #c3e6cb'
                        }).fadeIn();
                        
                        // Eliminar la fila con animación
                        fila.fadeOut('slow', function() {
                            $(this).remove();
                        });
                        
                        setTimeout(function() {
                            $('#mensaje').fadeOut();
                        }, 3000);
                        
                    } else {
                        $('#mensaje').text('Error: ' + response).css({
                            'background-color': '#f8d7da',
                            'color': '#721c24',
                            'border': '1px solid #f5c6cb'
                        }).fadeIn();
                        
                        setTimeout(function() {
                            $('#mensaje').fadeOut();
                        }, 5000);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error AJAX:", status, error);
                    $('#mensaje').text('Ocurrió un error al eliminar. Por favor intente nuevamente.').css({
                        'background-color': '#f8d7da',
                        'color': '#721c24',
                        'border': '1px solid #f5c6cb'
                    }).fadeIn();
                    
                    setTimeout(function() {
                        $('#mensaje').fadeOut();
                    }, 3000);
                }
            });
        }
    });
});
</script>

</body>
</html>

<?php
$conn = null;
?>