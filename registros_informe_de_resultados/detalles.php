<?php 
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
}

require '../seguridad/db_config.php';

// Verificar que el ID está presente
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID no proporcionado";
    exit;
}

$id = $_GET['id'];

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener todos los campos de la tabla f055 para el ID proporcionado
    $sql = "SELECT * FROM f055 WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$registro) {
        echo "No se encontró el registro con ID: $id";
        exit;
    }
    
    // Adicionalmente, buscar información relacionada en ensayo_cotizacion
    $sql_cotizacion = "SELECT * FROM ensayo_cotizacion WHERE cotizacion = :cotizacion";
    $stmt_cotizacion = $conn->prepare($sql_cotizacion);
    $stmt_cotizacion->bindParam(':cotizacion', $registro['cotizacion'], PDO::PARAM_STR);
    $stmt_cotizacion->execute();
    $info_cotizacion = $stmt_cotizacion->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Informe de Resultados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            background-color: #fff;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .left {
            flex: 1;
            font-size: 16px;
            font-family: 'Calibri regular', sans-serif;
            color: #000000
        }
        
        .center {
            flex: 2;
            text-align: center;
        }
        
        .right {
            flex: 1;
            text-align: right;
        }
        
        #onac {
            height: 80px;
        }
        
        h1, h2 {
            margin: 5px 0;
            color: #333;
        }
        
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .section {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #444;
            background-color: #f9f9f9;
            padding: 8px;
            border-radius: 4px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        
        .detail-label {
            width: 300px;
            font-weight: bold;
            color: #555;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .buttons {
            margin-top: 20px;
            text-align: center;
        }
        
        .btn {
            padding: 10px 20px;
            margin: 0 5px;
            border: none;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 18px;
            font-family: 'Calibri Regular', sans-serif;
        }
        
        .btn-back {
            background-color: #00304D;
        }
        
        .btn-back:hover {
            background-color: #001B36;
        }
        
        .btn-edit {
            background-color: #39A900;
        }
        
        .btn-edit:hover {
            background-color: #007832;
        }
        
        .btn-download { background-color: #007832; }

        .btn-download:hover {
            background-color: #39A900;
        }
        
        .empty-data {
            color: #999;
            font-style: italic;
        }
        
        /* Estilos para imágenes/anexos */
        .anexo-img {
            max-width: 200px;
            max-height: 200px;
            margin: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
    </style>
</head>
<body>

<header>
    <div class="left">
        <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
        <h2>REGIONAL DISTRITO CAPITAL</h2>
    </div>
    <div class="center">
        <h1>Detalles del Informe</h1>
    </div>
    <div class="right">        
        <img id="onac" src="../img/sena.png" alt="Logo SENA">
    </div>
</header>

<div class="container">
    <?php
    // Agrupar los datos en secciones lógicas para mejor visualización
    
    // Datos generales (siempre se muestran)
    echo '<div class="section">';
    echo '<div class="section-title">Información General</div>';
    
    $infoGeneral = [
        'id' => 'ID',
        'cotizacion' => 'Número de Cotización',
        'nombre_empresa' => 'Nombre de Empresa',
        'nit' => 'NIT',
        'nombre_cliente' => 'Nombre del Cliente',
        'direccion' => 'Dirección',
        'ciudad' => 'Ciudad',
        'telefono' => 'Teléfono',
        'email' => 'Email'
    ];
    
    foreach ($infoGeneral as $campo => $etiqueta) {
        if (isset($registro[$campo]) && !empty($registro[$campo])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
            echo '</div>';
        }
    }
    echo '</div>'; // Fin sección información general
    
    // Información de ensayo de tracción-tensión (ETT)
    $hasDatosETT = false;
    foreach ($registro as $campo => $valor) {
        if (strpos($campo, 'ETT') === 0 && !empty($valor)) {
            $hasDatosETT = true;
            break;
        }
    }
    
    if ($hasDatosETT || !empty($registro['tipo_ensayo_traccion_tension'])) {
        echo '<div class="section">';
        echo '<div class="section-title">Ensayo de Tracción-Tensión</div>';
        
        if (!empty($registro['tipo_ensayo_traccion_tension'])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">Tipo de Ensayo:</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro['tipo_ensayo_traccion_tension']) . '</div>';
            echo '</div>';
        }
        
        $camposETT = [
            'ETTfecha_recepcion' => 'Fecha de Recepción',
            'ETTfecha_emision' => 'Fecha de Emisión',
            'ETTfecha_ejecucion_ensayo' => 'Fecha de Ejecución',
            'ETTciudad' => 'Ciudad',
            'ETTanalista' => 'Analista',
            'ETTequipo_utilizado' => 'Equipo Utilizado',
            'ETTmetdoprepacionensa' => 'Método de Preparación del Ensayo',
            'ETTlugrejecu' => 'Lugar de Ejecución',
            'ETTobservaciones_laboratorio' => 'Observaciones de Laboratorio',
            'ETTobservaciones_cliente' => 'Observaciones del Cliente'
        ];
        
        foreach ($camposETT as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                
                // Si es una fecha, formatearla apropiadamente
                if (strpos($campo, 'fecha') !== false) {
                    $fecha = date('d/m/Y', strtotime($registro[$campo]));
                    echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
                } else {
                    echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                }
                
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección ETT
    }
    
    // Información de Datos Identificación del Ensayo (DIE)
    $hasDatosDIE = false;
    foreach ($registro as $campo => $valor) {
        if (strpos($campo, 'DIE') === 0 && !empty($valor)) {
            $hasDatosDIE = true;
            break;
        }
    }
    
    if ($hasDatosDIE) {
        echo '<div class="section">';
        echo '<div class="section-title">Datos de Identificación del Ensayo</div>';
        
        $camposDIE = [
            'DIEidlab' => 'ID Laboratorio',
            'DIEidclient' => 'ID Cliente',
            'DIEdesitensayo' => 'Descripción del Ensayo',
            'DIEpramtromdio' => 'Parámetro Medido',
            'DIEunidades' => 'Unidades',
            'DIErotnidos' => 'Rotulados'
        ];
        
        foreach ($camposDIE as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección DIE
    }
    
    // Información de Resultados de Ensayo (RDE)
    $hasDatosRDE = false;
    foreach ($registro as $campo => $valor) {
        if (strpos($campo, 'RDE') === 0 && !empty($valor)) {
            $hasDatosRDE = true;
            break;
        }
    }
    
    if ($hasDatosRDE) {
        echo '<div class="section">';
        echo '<div class="section-title">Resultados del Ensayo</div>';
        
        $camposRDE = [
            'RDEidlab' => 'ID Laboratorio',
            'RDEidclient' => 'ID Cliente',
            'RDEdscrpitmensyo' => 'Descripción del Ensayo',
            'RDEprmtromdido' => 'Parámetro Medido',
            'RDEunidades' => 'Unidades',
            'RDErsultdsobtnds' => 'Resultados Obtenidos',
            'RDEincrtdmbrexpnddauexp' => 'Incertidumbre Expandida',
            'RDEmtdoensyo' => 'Método de Ensayo',
            'RDEacredit' => 'Acreditado'
        ];
        
        foreach ($camposRDE as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección RDE
    }
    
    // Ensayo de Dureza (EDD)
    $hasDatosEDD = false;
    foreach ($registro as $campo => $valor) {
        if ((strpos($campo, 'EDD') === 0 || $campo === 'tipo_ensayo_dureza_HRBW') && !empty($valor)) {
            $hasDatosEDD = true;
            break;
        }
    }
    
    if ($hasDatosEDD) {
        echo '<div class="section">';
        echo '<div class="section-title">Ensayo de Dureza</div>';
        
        if (!empty($registro['tipo_ensayo_dureza_HRBW'])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">Tipo de Ensayo:</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro['tipo_ensayo_dureza_HRBW']) . '</div>';
            echo '</div>';
        }
        
        $camposEDD = [
            'EDDfecha_recepcion' => 'Fecha de Recepción',
            'EDDfecha_emision' => 'Fecha de Emisión',
            'EDDfecha_ejecucion' => 'Fecha de Ejecución',
            'EDDciudad' => 'Ciudad',
            'EDDanalis' => 'Analista',
            'EDDequipo_utilizado' => 'Equipo Utilizado',
            'EDDmtdopreprcionesyo' => 'Método de Preparación del Ensayo',
            'EDDlgarejecu' => 'Lugar de Ejecución',
            'EDDobservaciones_laboratorio' => 'Observaciones de Laboratorio',
            'EDDobservaciones_cliente' => 'Observaciones del Cliente'
        ];
        
        foreach ($camposEDD as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                
                // Si es una fecha, formatearla apropiadamente
                if (strpos($campo, 'fecha') !== false) {
                    $fecha = date('d/m/Y', strtotime($registro[$campo]));
                    echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
                } else {
                    echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                }
                
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección EDD
    }
    
    // Resultados Ensayo Dureza (REDE)
    $hasDatosREDE = false;
    foreach ($registro as $campo => $valor) {
        if (strpos($campo, 'REDE') === 0 && !empty($valor)) {
            $hasDatosREDE = true;
            break;
        }
    }
    
    if ($hasDatosREDE) {
        echo '<div class="section">';
        echo '<div class="section-title">Resultados Ensayo de Dureza</div>';
        
        $camposREDE = [
            'REDEidlab' => 'ID Laboratorio',
            'REDEidclient' => 'ID Cliente',
            'REDEdscrpitmensyo' => 'Descripción del Ensayo',
            'REDEprmtromdido' => 'Parámetro Medido',
            'REDEunidad' => 'Unidad',
            'REDErsultdsobtnds' => 'Resultados Obtenidos',
            'REDEinctdmbrexpnddauexp' => 'Incertidumbre Expandida',
            'REDEmtdoesyo' => 'Método de Ensayo',
            'REDEacredit' => 'Acreditado'
        ];
        
        foreach ($camposREDE as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección REDE
    }
    
    // Ensayo de Análisis Químico (EAQ)
    $hasDatosEAQ = false;
    foreach ($registro as $campo => $valor) {
        if ((strpos($campo, 'EAQ') === 0 || $campo === 'tipo_ensayo_analisis_quimico') && !empty($valor)) {
            $hasDatosEAQ = true;
            break;
        }
    }
    
    if ($hasDatosEAQ) {
        echo '<div class="section">';
        echo '<div class="section-title">Ensayo de Análisis Químico</div>';
        
        if (!empty($registro['tipo_ensayo_analisis_quimico'])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">Tipo de Ensayo:</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro['tipo_ensayo_analisis_quimico']) . '</div>';
            echo '</div>';
        }
        
        $camposEAQ = [
            'EAQfecha_recepcion' => 'Fecha de Recepción',
            'EAQfecha_emision' => 'Fecha de Emisión',
            'EAQfecha_ejecucion_ensayo' => 'Fecha de Ejecución',
            'EAQciudad' => 'Ciudad',
            'EAQanalista' => 'Analista',
            'EAQequipo_utilizado' => 'Equipo Utilizado',
            'EAQmtdoprparcion' => 'Método de Preparación',
            'EAQlugrejecu' => 'Lugar de Ejecución',
            'EAQidlab' => 'ID Laboratorio',
            'EAQidclient' => 'ID Cliente',
            'EAQdscrpconidensyo' => 'Descripción del Ensayo',
            'EAQpramtro_mddo' => 'Parámetro Medido',
            'EAQunidades' => 'Unidades',
            'EAQrsltds_obtnds' => 'Resultados Obtenidos',
            'EAQincrtdmbrexpnauexspdd' => 'Incertidumbre Expandida',
            'EAQmtdo_ensyo' => 'Método de Ensayo',
            'EAQacrdtdo' => 'Acreditado',
            'EAQobservaciones_laboratorio' => 'Observaciones de Laboratorio',
            'EAQobservaciones_cliente' => 'Observaciones del Cliente'
        ];
        
        foreach ($camposEAQ as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                
                // Si es una fecha, formatearla apropiadamente
                if (strpos($campo, 'fecha') !== false) {
                    $fecha = date('d/m/Y', strtotime($registro[$campo]));
                    echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
                } else {
                    echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                }
                
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección EAQ
    }
    
    // Ensayo Metalográfico (STEM)
    $hasDatosSTEM = false;
    foreach ($registro as $campo => $valor) {
        if ((strpos($campo, 'STEM') === 0 || $campo === 'tipo_ensayo_metalografico') && !empty($valor)) {
            $hasDatosSTEM = true;
            break;
        }
    }
    
    if ($hasDatosSTEM) {
        echo '<div class="section">';
        echo '<div class="section-title">Ensayo Metalográfico</div>';
        
        if (!empty($registro['tipo_ensayo_metalografico'])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">Tipo de Ensayo:</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro['tipo_ensayo_metalografico']) . '</div>';
            echo '</div>';
        }
        
        $camposSTEM = [
            'STEMfecha_recepcion' => 'Fecha de Recepción',
            'STEMfecha_emision' => 'Fecha de Emisión',
            'STEMfecha_ejecucion_ensayo' => 'Fecha de Ejecución',
            'STEManalista' => 'Analista',
            'STEMequipo_utilizado' => 'Equipo Utilizado',
            'STEMmtodopreparacionensa' => 'Método de Preparación',
            'STEMlugrejecu' => 'Lugar de Ejecución'
        ];
        
        foreach ($camposSTEM as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                
                // Si es una fecha, formatearla apropiadamente
                if (strpos($campo, 'fecha') !== false) {
                    $fecha = date('d/m/Y', strtotime($registro[$campo]));
                    echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
                } else {
                    echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                }
                
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección STEM
    }
    
    // Resultados Ensayo Metalográfico (REEM)
    $hasDatosREEM = false;
    foreach ($registro as $campo => $valor) {
        if ((strpos($campo, 'REEM') === 0 || strpos($campo, 'REMEMFH') === 0) && !empty($valor)) {
            $hasDatosREEM = true;
            break;
        }
    }
    
    if ($hasDatosREEM) {
        echo '<div class="section">';
        echo '<div class="section-title">Resultados Ensayo Metalográfico</div>';
        
        $camposREEM = [
            'REEMidlab' => 'ID Laboratorio',
            'REEMidclient' => 'ID Cliente',
            'REEMdscrpcinensyo' => 'Descripción del Ensayo',
            'REEMprmtromdido' => 'Parámetro Medido',
            'REEMunidadades' => 'Unidades',
            'REEMrsultdsobtnds' => 'Resultados Obtenidos',
            'REEMincrtdmbrexpnauexspdd' => 'Incertidumbre Expandida',
            'REEMmtdoensyo' => 'Método de Ensayo',
            'REEMacredi' => 'Acreditado',
            'REMEMFHobservaciones_laboratorio' => 'Observaciones de Laboratorio',
            'REMEMFHobservaciones_cliente' => 'Observaciones del Cliente'
        ];
        
        foreach ($camposREEM as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección REEM
    }
    
    // Ensayo de Densidad (STED)
    $hasDatosSTED = false;
    foreach ($registro as $campo => $valor) {
        if ((strpos($campo, 'STED') === 0 || $campo === 'tipo_ensayo_densidad') && !empty($valor)) {
            $hasDatosSTED = true;
            break;
        }
    }
    
    if ($hasDatosSTED) {
        echo '<div class="section">';
        echo '<div class="section-title">Ensayo de Densidad</div>';
        
        if (!empty($registro['tipo_ensayo_densidad'])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">Tipo de Ensayo:</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro['tipo_ensayo_densidad']) . '</div>';
            echo '</div>';
        }
        
        $camposSTED = [
            'STEDfecha_recepcion' => 'Fecha de Recepción',
            'STEDfecha_emision' => 'Fecha de Emisión',
            'STEDfecha_ejecucion_ensayo' => 'Fecha de Ejecución',
            'STEDanalista' => 'Analista',
            'STEDciudad' => 'Ciudad',
            'STEDequipo_utiizado' => 'Equipo Utilizado',
            'STEDmetdoprepacionensa' => 'Método de Preparación',
            'STEDlugrejecu' => 'Lugar de Ejecución',
            'STEDobservaciones_laboratorio' => 'Observaciones de Laboratorio',
            'STEDobservaciones_cliente' => 'Observaciones del Cliente'
        ];
        
        foreach ($camposSTED as $campo => $etiqueta) {
            if (isset($registro[$campo]) && !empty($registro[$campo])) {
                echo '<div class="detail-row">';
                echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
                
                // Si es una fecha, formatearla apropiadamente
                if (strpos($campo, 'fecha') !== false) {
                    $fecha = date('d/m/Y', strtotime($registro[$campo]));
                    echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
                } else {
                    echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
                }
                
                echo '</div>';
            }
        }
        echo '</div>'; // Fin sección STED
    }
    
    // Resultados Ensayo Densidad (RED)
    $hasDatosRED = false;
    foreach ($registro as $campo => $valor) {
        if (strpos($campo, 'RED') === 0 && strpos($campo, 'REDE') !== 0 && !empty($valor)) {
            $hasDatosRED = true;
            break;
        }
    }
    
    if ($hasDatosRED) {
        echo '<div class="section">';
        echo '<div class="section-title">Resultados Ensayo de Densidad</div>';
        
        $camposRED = [
            'REDidlab' => 'ID Laboratorio',
            'REDidclient' => 'ID Cliente',
            'REDdescrip' => 'Descripción',
            'REDpramtromddo' => 'Parámetro Medido',
            'REDunidades' => 'Unidades',
            'REDrsltdsobtndos' => 'Resultados Obtenidos',
            'REDincertid' => 'Incertidumbre',
            'REDmtdoensyo' => 'Método de Ensayo',
            'REDacredit' => 'Acreditado'
        ];
        foreach ($camposRED as $campo => $etiqueta) {
        if (isset($registro[$campo]) && !empty($registro[$campo])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
            echo '<div class="detail-value">' . htmlspecialchars($registro[$campo]) . '</div>';
            echo '</div>';
        }
    }
    echo '</div>'; // Fin sección RED
}

// Información adicional sobre la cotización (si está disponible)
if (!empty($info_cotizacion)) {
    echo '<div class="section">';
    echo '<div class="section-title">Información de Cotización</div>';
    
    $camposCotizacion = [
        'cotizacion' => 'Número de Cotización',
        'nombre_empresa' => 'Empresa',
        'fecha' => 'Fecha de Cotización',
        'total' => 'Total',
        'estado' => 'Estado',
        'observaciones' => 'Observaciones'
    ];
    
    foreach ($camposCotizacion as $campo => $etiqueta) {
        if (isset($info_cotizacion[$campo]) && !empty($info_cotizacion[$campo])) {
            echo '<div class="detail-row">';
            echo '<div class="detail-label">' . htmlspecialchars($etiqueta) . ':</div>';
            
            // Si es una fecha, formatearla apropiadamente
            if ($campo === 'fecha') {
                $fecha = date('d/m/Y', strtotime($info_cotizacion[$campo]));
                echo '<div class="detail-value">' . htmlspecialchars($fecha) . '</div>';
            } else {
                echo '<div class="detail-value">' . htmlspecialchars($info_cotizacion[$campo]) . '</div>';
            }
            
            echo '</div>';
        }
    }
    echo '</div>'; // Fin sección información de cotización
}

// Observaciones generales (si existen)
if (!empty($registro['observaciones_generales'])) {
    echo '<div class="section">';
    echo '<div class="section-title">Observaciones Generales</div>';
    echo '<div class="detail-row">';
    echo '<div class="detail-value">' . nl2br(htmlspecialchars($registro['observaciones_generales'])) . '</div>';
    echo '</div>';
    echo '</div>'; // Fin sección observaciones generales
}

// Sección para mostrar anexos/imágenes (si existen)
$camposAnexos = ['Anexos', 'ftoone', 'ftotwo', 'ftothree', 'ftofour'];
$hayAnexos = false;

foreach ($camposAnexos as $campo) {
    if (isset($registro[$campo]) && !empty($registro[$campo]) && $registro[$campo] != 'NULL') {
        $hayAnexos = true;
        break;
    }
}

if ($hayAnexos) {
    echo '<div class="section">';
    echo '<div class="section-title">Anexos y Fotografías</div>';
    echo '<p>Este informe contiene anexos o fotografías que pueden ser visualizados en el documento PDF.</p>';
    echo '</div>'; // Fin sección anexos
}
?>

<div class="buttons">
    <a 
  href="../pdf/generar_pdf.php?cotizacion=<?php echo urlencode($cotizacion); ?>&download=1"
  class="btn btn-download">
    <img src="../img/pdf.png" alt="PDF" class="btn-icon" style="width:20px; height:20px; vertical-align:middle; margin-right:5px">
    PDF
    </a>
    <a href="editar.php?id=<?php echo $id; ?>" class="btn btn-edit">Editar</a>
    <a href="javascript:history.back()" class="btn btn-back">Volver</a>   
</div>

</div>

</body>
</html>