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

// Obtener el template actual
$observaciones_template = '';

try {
    // Buscar el template más reciente
    $stmt = $conn->prepare("SELECT observaciones_template FROM f055 WHERE observaciones_template IS NOT NULL AND observaciones_template != '' ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $observaciones_template = $row['observaciones_template'];
    }
} catch(Exception $e) {
    error_log("Error al obtener template: " . $e->getMessage());
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['observaciones_template'])) {
    try {
        $nuevo_template = trim($_POST['observaciones_template']);
        
        // Validar que no esté vacío
        if (empty($nuevo_template)) {
            throw new Exception("El template de observaciones no puede estar vacío");
        }
        
        // Verificar si la columna observaciones_template existe, si no la creamos
        $check_column = $conn->query("SHOW COLUMNS FROM f055 LIKE 'observaciones_template'");
        if ($check_column->num_rows == 0) {
            $conn->query("ALTER TABLE f055 ADD COLUMN observaciones_template TEXT DEFAULT NULL");
        }
        
        // Actualizar el template en el registro más reciente o crear uno nuevo
        $stmt = $conn->prepare("SELECT id FROM f055 ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $ultimo_id = $row['id'];
            // Actualizar el registro más reciente con el nuevo template
            $stmt = $conn->prepare("UPDATE f055 SET observaciones_template = ? WHERE id = ?");
            $stmt->bind_param("si", $nuevo_template, $ultimo_id);
        } else {
            throw new Exception("No hay registros en la base de datos para actualizar el template");
        }
        
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Template de observaciones actualizado correctamente";
            header("Location: index.php?updated_template=1");
            exit();
        } else {
            throw new Exception("Error al actualizar el template: " . $stmt->error);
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
    <title>Editar Template de Observaciones - SENA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1000px;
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
        .instructions ul {
            margin-bottom: 0;
        }
        .instructions li {
            margin-bottom: 8px;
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
        .observaciones-editor {
            width: 100%;
            min-height: 400px;
            padding: 15px;
            border: 2px solid #ced4da;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.5;
            resize: vertical;
            box-sizing: border-box;
        }
        .observaciones-editor:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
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
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Editar Template Global de Observaciones</h1>
            <p>SENA - Regional Distrito Capital - Centro de Materiales y Ensayos</p>
        </div>

        <div class="content">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
                
            <div class="warning-box">
                <h3>⚠️ IMPORTANTE - Template Global:</h3>
                <ul>
                    <li><strong>Este editor modifica el TEMPLATE GLOBAL</strong> de observaciones</li>
                    <li>Los cambios aquí se aplicarán como <strong>base para TODOS los registros</strong></li>
                    <li>Este template aparecerá como base en el formulario principal</li>
                    <li>Cada registro podrá tener observaciones específicas adicionales</li>
                    <li>Use numeración secuencial para las observaciones</li>
                </ul>
            </div>

            <form method="POST" action="" id="form-observaciones">
                <div class="form-group">
                    <label for="observaciones_template">Template Global de Observaciones:</label>
                    <textarea 
                        name="observaciones_template" 
                        id="observaciones_template" 
                        class="observaciones-editor"
                        placeholder="Ingrese el template de observaciones que se usará como base para todos los registros..."
                        required
                    ><?php echo htmlspecialchars($observaciones_template); ?></textarea>
                </div>

                <div class="buttons">
                    <button type="submit" class="btn btn-primary" id="btn-guardar">
                        Actualizar Template Global
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-resize del textarea
        const textarea = document.getElementById('observaciones_template');
        
        function autoResize() {
            if (textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.max(400, textarea.scrollHeight) + 'px';
            }
        }
        
        if (textarea) {
            textarea.addEventListener('input', autoResize);
            window.addEventListener('load', autoResize);
            textarea.focus();
            
            // Confirmar antes de salir si hay cambios sin guardar
            let originalContent = textarea.value;
            
            window.addEventListener('beforeunload', function(e) {
                if (textarea.value !== originalContent) {
                    e.preventDefault();
                    e.returnValue = '¿Estás seguro de que quieres salir? Los cambios no guardados se perderán.';
                }
            });
            
            document.getElementById('form-observaciones').addEventListener('submit', function() {
                originalContent = textarea.value;
            });
        }
        
        // Validación antes de enviar
        document.getElementById('form-observaciones').addEventListener('submit', function(e) {
            const observaciones = document.getElementById('observaciones_template').value.trim();
            
            if (observaciones === '') {
                e.preventDefault();
                alert('El template de observaciones no puede estar vacío');
                return false;
            }
            
            const btnGuardar = document.getElementById('btn-guardar');
            btnGuardar.disabled = true;
            btnGuardar.textContent = 'Guardando Template...';
        });
    </script>
</body>
</html>