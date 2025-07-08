<?php
// generar_pdf.php
// Archivo para generar y descargar PDFs de hoja de ruta - Versión Windows

// Verificar que se envió un ID válido
$cotizacion = isset($_GET['cotizacion']) ? $_GET['cotizacion'] : ''; // Obtener como string, y si no existe, un string vacío

if (empty($cotizacion)) { // Si la cadena está vacía
    die("Error: Cotización inválido o no proporcionado.");
}

try {
    // Configurar rutas para Windows
    $script_python = __DIR__ . "\\pdf_hoja_ruta.py";      // Script Python
    $temp_dir = __DIR__ . "\\temp_pdfs\\";                // Directorio temporal
    
    // Crear directorio temporal si no existe
    if (!file_exists($temp_dir)) {
        if (!mkdir($temp_dir, 0755, true)) {
            throw new Exception("No se pudo crear el directorio temporal: $temp_dir");
        }
    }
    
    // Verificar que el script Python existe
    if (!file_exists($script_python)) {
        throw new Exception("Script Python no encontrado en: $script_python");
    }
    
    // Nombre del archivo PDF a generar
    $pdf_filename = "hoja_de_ruta_" . $cotizacion . ".pdf";
    $pdf_path = $temp_dir . $pdf_filename;
    
    // Eliminar PDF anterior si existe
    if (file_exists($pdf_path)) {
        unlink($pdf_path);
    }
    
    // Construir comando para Windows
    $working_dir = __DIR__;
    
    // En Windows usamos 'python' (no python3)
    $command = sprintf(
    'cd /d "%s" && python "%s" "%s" "%s" 2>&1', // Cambia %d a %s y añade comillas alrededor de %s
    $working_dir,
    $script_python,
    $cotizacion, // Ahora es una cadena, se pasa entre comillas
    $pdf_path
    );
    
    // Ejecutar el script Python
    $output = shell_exec($command);
    
    // Verificar si el PDF se generó correctamente
    if (!file_exists($pdf_path)) {
        throw new Exception("Error al generar el PDF.\n\nComando ejecutado:\n$command\n\nSalida del script:\n" . $output);
    }
    
    // Verificar que el archivo no esté vacío
    if (filesize($pdf_path) == 0) {
        unlink($pdf_path);
        throw new Exception("El PDF generado está vacío.\n\nSalida del script:\n" . $output);
    }
    
    // Enviar headers para descarga del PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $pdf_filename . '"');
    header('Content-Length: ' . filesize($pdf_path));
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    // Limpiar cualquier salida previa
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Leer y enviar el archivo
    readfile($pdf_path);
    
    // Limpiar - eliminar archivo temporal después de un breve delay
    register_shutdown_function(function() use ($pdf_path) {
        if (file_exists($pdf_path)) {
            sleep(1); // Breve pausa para asegurar que el archivo se envió
            unlink($pdf_path);
        }
    });
    
} catch (Exception $e) {
    // Limpiar cualquier salida previa
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Manejar errores
    header('Content-Type: text/html; charset=utf-8');
    echo "<!DOCTYPE html>";
    echo "<html><head><title>Error - Generación PDF</title>";
    echo "<style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .error { color: #d32f2f; border-left: 4px solid #d32f2f; padding-left: 15px; }
        .info { background: #e3f2fd; padding: 15px; border-radius: 4px; margin: 20px 0; }
        pre { background: #f5f5f5; padding: 15px; border-radius: 4px; overflow: auto; font-size: 12px; }
        .btn { display: inline-block; padding: 10px 20px; background: #1976d2; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .btn:hover { background: #1565c0; }
    </style>";
    echo "</head><body>";
    
    echo "<div class='container'>";
    echo "<h1 class='error'>Error al generar PDF</h1>";
    echo "<p><strong>Mensaje de error:</strong></p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p><strong>Cotización solicitado:</strong> " . $cotizacion . "</p>";
    
    // Información de debug
    echo "<div class='info'>";
    echo "<h2>Información de debug:</h2>";
    echo "<ul>";
    echo "<li><strong>Script Python:</strong> " . (file_exists($script_python ?? '') ? "Existe" : "No existe") . " <br><code>" . ($script_python ?? 'N/A') . "</code></li>";
    echo "<li><strong>Directorio temporal:</strong> " . (file_exists($temp_dir ?? '') ? "Existe" : "No existe") . " <br><code>" . ($temp_dir ?? 'N/A') . "</code></li>";
    echo "<li><strong>Directorio de trabajo:</strong> <code>" . __DIR__ . "</code></li>";
    
    if (isset($command)) {
        echo "<li><strong>Comando ejecutado:</strong><br><code>" . htmlspecialchars($command) . "</code></li>";
    }
    
    // Verificar archivos Python en el directorio
    $python_files = glob(__DIR__ . "\\*.py");
    echo "<li><strong>Archivos Python encontrados:</strong> ";
    if (empty($python_files)) {
        echo "Ninguno";
    } else {
        echo "<ul>";
        foreach ($python_files as $file) {
            echo "<li>" . basename($file) . "</li>";
        }
        echo "</ul>";
    }
    echo "</li>";
    
    echo "</ul>";
    echo "</div>";
    
    echo "<a href='javascript:history.back()' class='btn'>← Volver</a>";
    echo "</div>";
    echo "</body></html>";
}
?>