<?php
session_start();

// Verificar sesión
if (empty($_SESSION["id"])) {     
    header("location:login.php");
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("La conexión a la base de datos falló: " . $conn->connect_error);
}

// Obtener el ID del registro a editar
$registro_id = null;

if (isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id'])) {
    $registro_id = intval($_GET['id']);
} elseif (isset($_POST['registro_id']) && !empty($_POST['registro_id']) && is_numeric($_POST['registro_id'])) {
    $registro_id = intval($_POST['registro_id']);
} elseif (isset($_SESSION['registro_id']) && !empty($_SESSION['registro_id'])) {
    $registro_id = intval($_SESSION['registro_id']);
}

// Si no hay registro_id, intentar obtener el último
if (!$registro_id) {
    try {
        $stmt = $conn->prepare("SELECT id FROM f055 ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $registro_id = $row['id'];
        }
    } catch(Exception $e) {
        error_log("Error al obtener último registro: " . $e->getMessage());
    }
}

// Si todavía no hay registro_id, mostrar error
if (!$registro_id) {
    echo '<div style="padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px; margin: 20px;">';
    echo '<h3>Error: No se pudo determinar el registro a editar</h3>';
    echo '<p>Por favor, asegúrate de que existe al menos un registro en la base de datos.</p>';
    echo '<p><a href="index.php">Volver al formulario principal</a></p>';
    echo '</div>';
    exit();
}

// Actualizar session para mantener consistencia
$_SESSION['registro_id'] = $registro_id;

// Obtener los datos actuales de autorización
$nombre_autoriza = '';
$cargo_autoriza = '';
$version = '';
$vigencia = '';
$datos_completos = [];

try {
    $stmt = $conn->prepare("SELECT * FROM f055 WHERE id = ?");
    $stmt->bind_param("i", $registro_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $datos_completos = $row;
        // Si no existen estos campos en la BD, usar valores por defecto
        $nombre_autoriza = $row['nombre_autoriza'] ?? 'MAURO ENRIQUE HERNÁNDEZ CASTILLO';
        $cargo_autoriza = $row['cargo_autoriza'] ?? 'COORDINADOR TÉCNICO LABORATORIOS';
        $version = $row['version'] ?? '';
        $vigencia = $row['vigencia'] ?? '';
    } else {
        $error = "No se encontró el registro con ID: " . $registro_id;
    }
} catch(Exception $e) {
    $error = "Error al obtener los datos: " . $e->getMessage();
}

// Función para aplicar lógica de (S) automática - YA NO SE USA
// function aplicarLogicaS($nombre, $cargo) {
//     return trim($cargo); // Solo devolver el cargo tal como está
// }

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nuevo_nombre = trim($_POST['nombre_autoriza'] ?? '');
        $nuevo_cargo = trim($_POST['cargo_autoriza'] ?? '');
        $nueva_version = $_POST['version'] ?? ''; // NO usar trim() para preservar espacios si los hay
        $nueva_vigencia = !empty($_POST['vigencia']) ? $_POST['vigencia'] : null;
        
        // La versión se guarda como string tal como se escribió
        // Si está vacía, se guarda como NULL
        if ($nueva_version === '' || $nueva_version === null) {
            $nueva_version = null;
        }
        
        // Verificar si las columnas existen, si no las creamos
        $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'nombre_autoriza'");
        if ($check_columns->num_rows == 0) {
            $conn->query("ALTER TABLE f055 ADD COLUMN nombre_autoriza VARCHAR(255) DEFAULT NULL");
        }
        
        $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'cargo_autoriza'");
        if ($check_columns->num_rows == 0) {
            $conn->query("ALTER TABLE f055 ADD COLUMN cargo_autoriza VARCHAR(255) DEFAULT NULL");
        }
        
        $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'version'");
        if ($check_columns->num_rows == 0) {
            $conn->query("ALTER TABLE f055 ADD COLUMN version VARCHAR(10) DEFAULT NULL");
        } else {
            // Verificar si la columna ya existe pero es de tipo incorrecto (INT)
            $column_info = $conn->query("SHOW COLUMNS FROM f055 WHERE Field = 'version'");
            if ($column_info->num_rows > 0) {
                $column_data = $column_info->fetch_assoc();
                if (strpos(strtolower($column_data['Type']), 'int') !== false) {
                    // Convertir la columna de INT a VARCHAR para preservar ceros
                    $conn->query("ALTER TABLE f055 MODIFY COLUMN version VARCHAR(10) DEFAULT NULL");
                }
            }
        }
        
        $check_columns = $conn->query("SHOW COLUMNS FROM f055 LIKE 'vigencia'");
        if ($check_columns->num_rows == 0) {
            $conn->query("ALTER TABLE f055 ADD COLUMN vigencia DATE DEFAULT NULL");
        }
        
        // CAMBIO IMPORTANTE: En lugar de actualizar, buscar el último registro y actualizarlo
        // O mejor aún, insertar en el próximo guardado. Por ahora, actualizar el más reciente.
        $stmt = $conn->prepare("SELECT id FROM f055 ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $ultimo_registro_id = $row['id'];
            
            $stmt = $conn->prepare("UPDATE f055 SET nombre_autoriza = ?, cargo_autoriza = ?, version = ?, vigencia = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nuevo_nombre, $nuevo_cargo, $nueva_version, $nueva_vigencia, $ultimo_registro_id);
            
            if ($stmt->execute()) {
                $_SESSION['mensaje'] = "Información de autorización actualizada correctamente en el registro más reciente";
                
                // Redirigir correctamente a index.php
                header("Location: index.php?updated_auth=1");
                exit();
            } else {
                throw new Exception("Error al actualizar la información: " . $stmt->error);
            }
        } else {
            throw new Exception("No se encontró ningún registro para actualizar");
        }
        
    } catch(Exception $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Autorización - SENA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 10px 0 0 0;
        }
        .debug-info {
            background: #e9ecef;
            border: 1px solid #ced4da;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 14px;
        }
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .instructions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .instructions h3 {
            margin-top: 0;
            color: #495057;
        }
        .logic-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #495057;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ced4da;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        .preview-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .preview-section h3 {
            margin-top: 0;
            color: #495057;
        }
        .autorizacion-preview {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 15px;
        }
        .autorizacion-preview h2 {
            margin: 0 0 15px 0;
            color: #333;
            font-size: 18px;
        }
        .autorizacion-preview h3 {
            margin: 10px 0;
            color: #007bff;
            font-size: 16px;
        }
        .autorizacion-preview p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        .buttons {
            text-align: center;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
        .registro-info {
            background: #e7f3ff;
            border: 1px solid #b3d7ff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .cargo-auto {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Editar Información de Autorización</h1>
            <p>SENA - Regional Distrito Capital - Centro de Materiales y Ensayos</p>
        </div>

        <div class="debug-info">
            <strong>Información del registro:</strong><br>
            ID del registro: <strong><?php echo $registro_id; ?></strong><br>
            Usuario actual: <?php echo $_SESSION["id"]; ?><br>
            Datos encontrados: <?php echo !empty($datos_completos) ? 'SÍ' : 'NO'; ?>
        </div>

        <?php if (!empty($datos_completos)): ?>
        <div class="registro-info">
            <strong>Información del registro:</strong><br>
            Cliente: <?php echo htmlspecialchars($datos_completos['nombre_cliente'] ?? 'No especificado'); ?><br>
            Empresa: <?php echo htmlspecialchars($datos_completos['nombre_empresa'] ?? 'No especificada'); ?><br>
            Cotización: <?php echo htmlspecialchars($datos_completos['cotizacion'] ?? 'No especificada'); ?>
        </div>
        <?php endif; ?>

        <div class="content">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    <br><br>
                    <a href="index.php">← Volver al formulario principal</a>
                </div>
            <?php else: ?>
                
            <div class="instructions">
                <h3>Instrucciones:</h3>
                <ul>
                    <li>Todos los campos son opcionales</li>
                    <li>Edite el nombre y cargo de la persona que autoriza la emisión del informe</li>
                    <li>Configure la versión del documento (acepta formato como 011, 001, etc.)</li>
                    <li>Establezca la fecha de inicio de vigencia</li>
                    <li>El resto de la información (dirección, teléfono, etc.) permanece fija</li>
                    <li>Puede ver una vista previa de cómo aparecerá en el informe</li>
                    <li>Los cambios se reflejarán inmediatamente en el informe principal</li>
                </ul>
            </div>

            <div class="logic-info" style="display: none;">
                <!-- Información sobre lógica automática removida -->
            </div>

            <form method="POST" action="" id="form-autorizacion">
                <input type="hidden" name="registro_id" value="<?php echo $registro_id; ?>">
                
                <div class="form-group">
                    <label for="nombre_autoriza">Nombre completo de quien autoriza:</label>
                    <input 
                        type="text" 
                        name="nombre_autoriza" 
                        id="nombre_autoriza" 
                        class="form-control"
                        value="<?php echo htmlspecialchars($nombre_autoriza); ?>"
                        placeholder="Ej: MAURO ENRIQUE HERNÁNDEZ CASTILLO"
                        oninput="actualizarVista()"
                    >
                    <small style="color: #666; font-size: 12px;">
                        Campo opcional
                    </small>
                </div>

                <div class="form-group">
                    <label for="cargo_autoriza">Cargo:</label>
                    <input 
                        type="text" 
                        name="cargo_autoriza" 
                        id="cargo_autoriza" 
                        class="form-control"
                        value="<?php echo htmlspecialchars($cargo_autoriza); ?>"
                        placeholder="Ej: COORDINADOR TÉCNICO LABORATORIOS"
                        oninput="actualizarVista()"
                    >
                    <small style="color: #666; font-size: 12px;">
                        Campo opcional
                    </small>
                </div>

                <div class="form-group">
                    <label for="version">Versión del documento:</label>
                    <input 
                        type="text" 
                        name="version" 
                        id="version" 
                        class="form-control"
                        value="<?php echo htmlspecialchars($version); ?>"
                        placeholder="Ej: 011, 001, 1, 2..."
                        pattern="[0-9]*"
                        inputmode="numeric"
                        oninput="actualizarVista()"
                    >
                    <small style="color: #666; font-size: 12px;">
                        Acepta formato con ceros (011, 001, etc.) - Campo opcional. Solo números.
                    </small>
                </div>

                <div class="form-group">
                    <label for="vigencia">Fecha de inicio de vigencia:</label>
                    <input 
                        type="date" 
                        name="vigencia" 
                        id="vigencia" 
                        class="form-control"
                        value="<?php echo htmlspecialchars($vigencia); ?>"
                        oninput="actualizarVista()"
                    >
                    <small style="color: #666; font-size: 12px;">
                        Seleccione la fecha desde cuando entra en vigencia este documento (opcional)
                    </small>
                </div>

                <div class="preview-section">
                    <h3>Vista previa:</h3>
                    <div class="autorizacion-preview" id="vista-previa">
                        <h2>AUTORIZA EMISIÓN DEL INFORME</h2>
                        <h3 id="preview-nombre"><?php echo htmlspecialchars($nombre_autoriza); ?></h3>
                        <h3 id="preview-cargo"><?php echo htmlspecialchars($cargo_autoriza); ?></h3>
                        <p>CENTRO DE MATERIALES Y ENSAYOS</p>
                        <p>REGIONAL DISTRITO CAPITAL.</p>
                        <p>SENA</p>
                        <p>Avenida 30 No. 17B-25 Sur.</p>
                        <p>596 00 50 Ext. 14924.</p>
                        <p>Bogotá D.C., Colombia</p>
                        <p>NIT 899 999034-1</p>
                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                            <p id="preview-version" style="font-weight: bold; color: #495057;">
                                <?php echo !empty($version) ? "Versión: " . htmlspecialchars($version) : ""; ?>
                            </p>
                            <p id="preview-vigencia" style="font-weight: bold; color: #495057;">
                                <?php echo !empty($vigencia) ? "Vigencia desde: " . date('d/m/Y', strtotime($vigencia)) : ""; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="buttons">
                    <button type="submit" class="btn btn-primary" id="btn-guardar">
                        Guardar Cambios
                    </button>
                    <a href="index.php?id=<?php echo $registro_id; ?>" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function actualizarVista() {
            const nombre = document.getElementById('nombre_autoriza').value;
            const cargo = document.getElementById('cargo_autoriza').value;
            const version = document.getElementById('version').value;
            const vigencia = document.getElementById('vigencia').value;
            
            document.getElementById('preview-nombre').textContent = nombre || 'NOMBRE NO ESPECIFICADO';
            document.getElementById('preview-cargo').textContent = cargo || 'CARGO NO ESPECIFICADO';
            
            // Actualizar versión
            const previewVersion = document.getElementById('preview-version');
            if (version && version.trim() !== '') {
                previewVersion.textContent = 'Versión: ' + version;
                previewVersion.style.display = 'block';
            } else {
                previewVersion.textContent = '';
                previewVersion.style.display = 'none';
            }
            
            // Actualizar vigencia
            const previewVigencia = document.getElementById('preview-vigencia');
            if (vigencia && vigencia.trim() !== '') {
                const fechaFormateada = new Date(vigencia).toLocaleDateString('es-ES');
                previewVigencia.textContent = 'Vigencia desde: ' + fechaFormateada;
                previewVigencia.style.display = 'block';
            } else {
                previewVigencia.textContent = '';
                previewVigencia.style.display = 'none';
            }
        }
        
        // Confirmar antes de salir si hay cambios sin guardar
        let originalNombre = document.getElementById('nombre_autoriza').value;
        let originalCargo = document.getElementById('cargo_autoriza').value;
        let originalVersion = document.getElementById('version').value;
        let originalVigencia = document.getElementById('vigencia').value;
        
        window.addEventListener('beforeunload', function(e) {
            const nombreActual = document.getElementById('nombre_autoriza').value;
            const cargoActual = document.getElementById('cargo_autoriza').value;
            const versionActual = document.getElementById('version').value;
            const vigenciaActual = document.getElementById('vigencia').value;
            
            if (nombreActual !== originalNombre || 
                cargoActual !== originalCargo || 
                versionActual !== originalVersion || 
                vigenciaActual !== originalVigencia) {
                e.preventDefault();
                e.returnValue = '¿Estás seguro de que quieres salir? Los cambios no guardados se perderán.';
            }
        });
        
        // Validación antes de enviar
        document.getElementById('form-autorizacion').addEventListener('submit', function(e) {
            // Mostrar indicador de carga
            const btnGuardar = document.getElementById('btn-guardar');
            btnGuardar.disabled = true;
            btnGuardar.textContent = 'Guardando...';
            
            // Resetear valores originales
            originalNombre = document.getElementById('nombre_autoriza').value;
            originalCargo = document.getElementById('cargo_autoriza').value;
            originalVersion = document.getElementById('version').value;
            originalVigencia = document.getElementById('vigencia').value;
        });
        
        // Actualizar vista al cargar
        window.addEventListener('load', function() {
            actualizarVista();
        });
        
        // Enfocar el primer campo al cargar
        document.getElementById('nombre_autoriza').focus();
    </script>
</body>
</html>