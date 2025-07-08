<?php 
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
}

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

require '../seguridad/db_config.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ============================================================================
    // PARÁMETROS DE BÚSQUEDA Y PAGINACIÓN SIMPLIFICADOS
    // ============================================================================
    $query = $_GET['query'] ?? '';
    $page = max(1, intval($_GET['page'] ?? 1));
    $records_per_page = 50; // Cambiado a 50 registros por página
    $offset = ($page - 1) * $records_per_page;

    // ============================================================================
    // CONSTRUCCIÓN SIMPLE DE LA CONSULTA (SOLO BÚSQUEDA GENERAL)
    // ============================================================================
    $where_conditions = [];
    $params = [];

    if (!empty($query)) {
        $where_conditions[] = "(f.cotizacion LIKE :query OR f.nombre_empresa LIKE :query OR f.nit LIKE :query OR f.nombre_cliente LIKE :query)";
        $params[':query'] = "%$query%";
    }

    // Consulta base
    $base_sql = "FROM f055 f LEFT JOIN ensayo_cotizacion ec ON f.cotizacion = ec.cotizacion";
    
    if (!empty($where_conditions)) {
        $base_sql .= " WHERE " . implode(" AND ", $where_conditions);
    }

    // Contar total de registros
    $count_sql = "SELECT COUNT(DISTINCT f.cotizacion) " . $base_sql;
    $count_stmt = $conn->prepare($count_sql);
    foreach ($params as $key => $value) {
        $count_stmt->bindValue($key, $value);
    }
    $count_stmt->execute();
    $total_records = $count_stmt->fetchColumn();

    // Consulta principal con paginación
    $sql = "SELECT f.id, f.cotizacion, f.nombre_empresa, f.nit, f.nombre_cliente, 
    f.direccion, f.ciudad, f.telefono, f.email,
    (SELECT ec2.acreditado FROM ensayo_cotizacion ec2 
     WHERE ec2.cotizacion = f.cotizacion 
     AND ec2.acreditado = 'Si' LIMIT 1) as acreditado_check
    " . $base_sql;        

    $stmt = $conn->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcular paginación
    $total_pages = ceil($total_records / $records_per_page);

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
<link rel="stylesheet" href="..\View\styles\css\registros_informe_resultados_index.css?v=<?= $version ?>">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<div id="toast" class="toast"></div>
<body>
    <div class="center">
        <h1><strong>Registro de Informe de Resultados</strong></h1>
    </div>
    <form id="searchForm" method="get">
    <div class="info">
        <div class="info-left">
            <input type="text" name="query" id="query" placeholder="Buscar No. Cotización" value="<?php echo htmlspecialchars($query ?? ''); ?>">
            <button type="submit" class="btn-search">Buscar</button>
        </div>
        <div class="right">                
            <a class="back-btn" href="../admin/index.php">Volver</a>
        </div>
    </div>
</form>

<div class="table-wrapper">
<table border="1" id="resultsTable">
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
                if (!empty($row["id"]) && !empty($row["cotizacion"])) {
                    $es_acreditado = (!empty($row["acreditado_check"]) && $row["acreditado_check"] === 'Si');
                    
                    echo "<tr id='fila-" . htmlspecialchars($row["id"]) . "'>";
                    echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["cotizacion"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["nombre_empresa"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["nit"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["nombre_cliente"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["direccion"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["ciudad"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["telefono"] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row["email"] ?? '') . "</td>";
                    echo "<td>";
                    if ($es_acreditado) {
                        echo "<span class='acreditado-si'>Sí</span>";
                    } else {
                        echo "<span class='acreditado-no'>No</span>";
                    }
                    echo "</td>";
                    echo '<td>';
                    echo '<div class="btn-container">';
                    echo '<button class="btn btn-edit" onclick="editarRegistro(' . htmlspecialchars($row["id"]) . ')">Editar</button>';
                    echo '<div class="btn-group">';
                    echo '<button class="btn btn-danger btn-eliminar" data-id="' . htmlspecialchars($row["id"]) . '">Eliminar</button>';
                    echo '<button class="btn btn-view" onclick="verDetalles(' . htmlspecialchars($row["id"]) . ')">Detalles</button>';
                    
                    // ============================================================================
                    // BOTONES PDF CORREGIDOS
                    // ============================================================================
                    $cotizacion_url = urlencode($row["cotizacion"]);
                    
                    // Botón VER PDF (abre en nueva ventana)
                    echo '<a href="../pdf/generar_pdf.php?cotizacion=' . $cotizacion_url . '" target="_blank" class="btn btn-pdf">Ver PDF</a>';
                    
                    // Botón DESCARGAR PDF (descarga automáticamente)
                    echo "<a href=\"../pdf/generar_pdf.php?cotizacion=$cotizacion_url&download=1\" class=\"btn btn-download\">
                        <img src=\"../img/pdf.png\" alt=\"PDF\" style=\"width:16px; height:16px; vertical-align:middle; margin-right:5px;\">
                        PDF
                        </a>";
                    echo '</div>'; 
                    echo '</div>'; 
                    echo '</td>';
                    echo "</tr>";
                }
            }
        } else {
            $mensaje_vacio = "No se encontraron registros";
            if (!empty($query)) {
                $mensaje_vacio = "No se encontraron registros con la búsqueda aplicada";
            }
            echo "<tr><td colspan='11' style='text-align: center; padding: 20px; color: #666;'>$mensaje_vacio</td></tr>";
        }
        ?>
    </tbody>
</table>
    </div>
<!-- ============================================================================ -->
<!-- PAGINACIÓN -->
<!-- ============================================================================ -->
<?php if ($total_pages > 1): ?>
<div class="pagination">
    <?php
    // Construir URL base para paginación
    $url_params = [];
    if (!empty($query)) $url_params['query'] = $query;
    
    $base_url = $_SERVER['PHP_SELF'] . (!empty($url_params) ? '?' . http_build_query($url_params) . '&' : '?');
    
    // Botón Primera página
    if ($page > 1) {
        echo '<a href="' . $base_url . 'page=1">« Primera</a>';
        echo '<a href="' . $base_url . 'page=' . ($page - 1) . '">‹ Anterior</a>';
    }
    
    // Páginas numeradas
    $start_page = max(1, $page - 2);
    $end_page = min($total_pages, $page + 2);
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        if ($i == $page) {
            echo '<span class="current">' . $i . '</span>';
        } else {
            echo '<a href="' . $base_url . 'page=' . $i . '">' . $i . '</a>';
        }
    }
    
    // Botón Última página
    if ($page < $total_pages) {
        echo '<a href="' . $base_url . 'page=' . ($page + 1) . '">Siguiente ›</a>';
        echo '<a href="' . $base_url . 'page=' . $total_pages . '">Última »</a>';
    }
    ?>
</div>
<?php endif; ?>

<br>

<script>
// ============================================================================
// FUNCIONES JAVASCRIPT MEJORADAS
// ============================================================================

function editarRegistro(id) {
    window.location.href = 'editar.php?id=' + id;
}

function verDetalles(id) {
    window.location.href = 'detalles.php?id=' + id;
}

$(document).ready(function() {

    // ============================================================================
    // LÓGICA PARA LIMPIAR BÚSQUEDA Y RECARGAR TABLA COMPLETA
    // ============================================================================
    const queryInput = document.getElementById('query'); // Usamos document.getElementById para claridad aquí
    if (queryInput) {
        queryInput.addEventListener('input', function () {
            // Cuando el valor del input esté vacío (después de trim para quitar espacios)
            if (this.value.trim() === '') {
                const url = new URL(window.location.href);
                // Eliminar el parámetro 'query' de la URL
                url.searchParams.delete('query');
                // Redirigir a la URL sin el parámetro 'query'
                window.location.href = url.toString();
            }
        });
    }

    // ============================================================================
    // ELIMINACIÓN CON AJAX MEJORADA
    // ============================================================================
    document.querySelectorAll('.btn-danger').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                fetch('../registros_informe_de_resultados/eliminar.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + encodeURIComponent(id)
                })
                .then(response => response.text())
                .then(result => {
    if (result.trim() === 'success') { // Aquí se compara con "success"
        showToast("Registro eliminado correctamente.");
        button.closest('tr').remove();
    } else {
        showToast("Error al eliminar el registro.", 'error'); // Si no es "success", muestra error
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

    // ============================================================================
    // FEEDBACK VISUAL PARA BOTONES PDF
    // ============================================================================
    $('.btn-pdf, .btn-download').on('click', function() {
        var btn = $(this);
        var originalText = btn.text();
        
        btn.prop('disabled', true).text('⏳ Procesando...');
        
        setTimeout(function() {
            btn.prop('disabled', false).text(originalText);
        }, 3000);
    });

    // ============================================================================
    // ENVÍO DEL FORMULARIO CON LOADING
    // ============================================================================
    $('#searchForm').on('submit', function() {
        // Asegúrate de que tienes un elemento con id="loading" si lo usas
        // $('#loading').show(); 
        $('#resultsTable tbody').css('opacity', '0.5');
    });
});
</script>

</body>
</html>

<?php
$conn = null;
?>