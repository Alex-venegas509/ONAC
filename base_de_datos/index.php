<?php

ob_start();

session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT ensayo_a_realizar FROM tipo_ensayos";
$result = $conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function validar_datos($datos) {
        $datos = trim($datos); 
        $datos = stripslashes($datos); 
        $datos = htmlspecialchars($datos); 
        return $datos;
    }

    $tipo_cliente = $_POST['tipo_cliente'];
    $beneficiario = $_POST['Beneficiario'];
    $id_lab = $_POST['id_lab'];
    $cotizacion = $_POST['cotizacion'];
    $nit = $_POST['nit'];
    $nombre_empresa = $_POST['nombre_empresa'];
    $nombre_cliente = $_POST['nombre_cliente'];
    $cargo = $_POST['cargo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $email = $_POST['email'];
    $id_cliente = $_POST['id_cliente'];
    $descripcion_item_ensayo = $_POST['descripcion_item_ensayo'];
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'];
    $metodo_de_ensayo = $_POST['Metodo_de_ensayo'];
    $acreditado = $_POST['Acreditado'];
    $criterio_aceptacion_item = $_POST['Criterio_de_aceptacion_del_item'];
    $inspeccion_realizada_por = $_POST['Inspeccion_realizada_por'];
    $items_cumplen_condiciones = $_POST['Los_items_cumplen_las_condiciones_de_aceptacion'];
    $observaciones_laboratorio = $_POST['Observaciones_del_laboratorio'];
    $observaciones_cliente = $_POST['Observaciones_del_Cliente'];
    $laboratorio_asociado = $_POST['Laboratorio_Asociado'];
    $fecha_recepcion_item = $_POST['Fecha_de_recepcion_de_Item'];
    $fecha_entrega_resultados = $_POST['entrega_de_resultados'];
    $fecha_entrega_item_analista = $_POST['entrega_item_al_analista'];
    $fecha_ejecucion_ensayo = $_POST['ejecucion_del_ensayo'];
    $no_prefactura = $_POST['no_prefactura'];
    $referencia_pago = $_POST['Referencia_de_pago'];
    $valor_contratado = $_POST['Valor_contratado'];
    $pago_realizado = $_POST['Pago_realizado'];
    $fecha_pago = $_POST['Fecha_de_pago'];
    $fecha_pactada_de_entrega_de_informe_cliente = $_POST['fecha_pactada_de_entrega_de_informe_cliente'];
    $fecha_entrega_informe_cliente = $_POST['informe_cliente'];
    $fecha_emision_informe = $_POST['emision_de_informe'];
    $fecha_recepcion_solicitud = $_POST['Recepcion_de_la_Solicitud'];
    $fecha_cotizacion = $_POST['Fecha_de_Cotizacion'];
    $fecha_aprobacion_cotizacion = $_POST['Aprobacion_de_cotizacion'];
    $aprobacion_cliente = $_POST['aprobacion_cliente'];
    $fecha_recepcion_emision = $_POST['Fecha_de_recepcion_emision'];
    $envio_encuesta_satisfaccion = $_POST['encuesta_de_satisfaccion'];
    $fecha_diligenciamiento = $_POST['Fecha_de_Diligenciamiento'];
    $factura_electronica = $_POST['Factura_electronica'];
    $versionGlobal = validar_datos($_POST['version']);
    $vigenciaGlobal = validar_datos($_POST['vigencia']);

    $exito = true; 
    $errores = []; 

    for ($i = 0; $i < count($tipo_cliente); $i++) {
      $sql = "INSERT INTO ensayo_cotizacion (
        tipo_cliente, beneficiario, id_lab, cotizacion, nit, nombre_empresa, nombre_cliente, cargo, telefono, direccion, ciudad, email, id_cliente, descripcion_item_ensayo, ensayo_a_realizar, metodo_de_ensayo, acreditado, criterio_aceptacion_item, inspeccion_realizada_por, items_cumplen_condiciones, observaciones_laboratorio, observaciones_cliente, laboratorio_asociado, fecha_recepcion_item, fecha_entrega_resultados, fecha_entrega_item_analista, fecha_ejecucion_ensayo, no_prefactura, referencia_pago, valor_contratado, pago_realizado, fecha_pago, fecha_pactada_de_entrega_de_informe_cliente, fecha_entrega_informe_cliente, fecha_emision_informe, fecha_recepcion_solicitud, fecha_cotizacion, fecha_aprobacion_cotizacion, aprobacion_cliente, fecha_recepcion_emision, envio_encuesta_satisfaccion, fecha_diligenciamiento, factura_electronica, version, vigencia
    ) VALUES (
        '" . validar_datos($tipo_cliente[$i]) . "', '" . validar_datos($beneficiario[$i]) . "', '" . validar_datos($id_lab[$i]) . "', '" . validar_datos($cotizacion[$i]) . "',
        '" . validar_datos($nit[$i]) . "', '" . validar_datos($nombre_empresa[$i]) . "', '" . validar_datos($nombre_cliente[$i]) . "', '" . validar_datos($cargo[$i]) . "', '" . validar_datos($telefono[$i]) . "', '" . validar_datos($direccion[$i]) . "', '" . validar_datos($ciudad[$i]) . "', '" . validar_datos($email[$i]) . "',
        '" . validar_datos($id_cliente[$i]) . "', '" . validar_datos($descripcion_item_ensayo[$i]) . "', '" . validar_datos($ensayo_a_realizar[$i]) . "', '" . validar_datos($metodo_de_ensayo[$i]) . "', '" . validar_datos($acreditado[$i]) . "',
        '" . validar_datos($criterio_aceptacion_item[$i]) . "', '" . validar_datos($inspeccion_realizada_por[$i]) . "', '" . validar_datos($items_cumplen_condiciones[$i]) . "', '" . validar_datos($observaciones_laboratorio[$i]) . "', '" . validar_datos($observaciones_cliente[$i]) . "', '" . validar_datos($laboratorio_asociado[$i]) . "', '" . validar_datos($fecha_recepcion_item[$i]) . "',
        '" . validar_datos($fecha_entrega_resultados[$i]) . "', '" . validar_datos($fecha_entrega_item_analista[$i]) . "', '" . validar_datos($fecha_ejecucion_ensayo[$i]) . "', '" . validar_datos($no_prefactura[$i]) . "', '" . validar_datos($referencia_pago[$i]) . "', '" . validar_datos($valor_contratado[$i]) . "', '" . validar_datos($pago_realizado[$i]) . "', '" . validar_datos($fecha_pago[$i]) . "','" . validar_datos($fecha_pactada_de_entrega_de_informe_cliente[$i]) . "','" . validar_datos($fecha_entrega_informe_cliente[$i]) . "', '" . validar_datos($fecha_emision_informe[$i]) . "', '" . validar_datos($fecha_recepcion_solicitud[$i]) . "', '" . validar_datos($fecha_cotizacion[$i]) . "', '" . validar_datos($fecha_aprobacion_cotizacion[$i]) . "', '" . validar_datos($aprobacion_cliente[$i]) . "', '" . validar_datos($fecha_recepcion_emision[$i]) . "', '" . validar_datos($envio_encuesta_satisfaccion[$i]) . "', '" . validar_datos($fecha_diligenciamiento[$i]) . "', '" . validar_datos($factura_electronica[$i]) . "', '$versionGlobal', '$vigenciaGlobal')";
    
      if ($conn->query($sql) !== TRUE) {
          $exito = false; // Si hay un error automaticamente cambia a falso.
          $errores[] = $conn->error; // aqui agregue el error del array.
          
      }
  }
   $conn->close();

    // Limpiar el buffer de salida
    ob_clean();

    // Guardar mensaje en sesión y redirigir INMEDIATAMENTE
    if ($exito) {
        $_SESSION['mensaje_toast'] = 'Registro insertado correctamente.';
        $_SESSION['tipo_toast'] = 'success';
        $_SESSION['mostrar_toast'] = true;
    } else {
        $_SESSION['mensaje_toast'] = 'Error al insertar registro: ' . implode(". ", $errores);
        $_SESSION['tipo_toast'] = 'error';
        $_SESSION['mostrar_toast'] = true;
    }

    // REDIRECCIÓN INMEDIATA SIN OUTPUT
    header("Location: " . $_SERVER['PHP_SELF'] . "?timestamp=" . time());
    exit();
}

function obtenerDatosEncabezado($conn) {
    // Primero intentar obtener de la última cotización
    $sql = "SELECT version, vigencia FROM ensayo_cotizacion 
            WHERE version != '' AND vigencia != '0000-00-00'
            ORDER BY id DESC LIMIT 1";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $datos = $result->fetch_assoc();
        return [
            'codigo' => 'F-065',
            'version' => $datos['version'] ?? '',
            'pagina' => '1 de 1',
            'vigencia' => $datos['vigencia'] ?? ''
        ];
    }
    
    // Valores por defecto si no hay datos
    return [
        'codigo' => 'F-065',
        'version' => '',
        'pagina' => '1 de 1',
        'vigencia' => '0000-00-00'
    ];
}

// Obtener datos del encabezado
$datosEncabezado = obtenerDatosEncabezado($conn);

// SOLO SI NO ES POST, CONTINUAR CON LA PÁGINA
$sql = "SELECT ensayo_a_realizar FROM tipo_ensayos";
$result = $conn->query($sql);

// Manejo de parámetros GET para mostrar mensajes (opcional)
if (isset($_GET['eliminado']) && $_GET['eliminado'] == 'true') {
    $_SESSION['mensaje_toast'] = 'El ensayo ha sido eliminado exitosamente.';
    $_SESSION['tipo_toast'] = 'success';
    $_SESSION['mostrar_toast'] = true;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Ensayo y Cotización</title>
    <link rel="stylesheet" href="..\View\styles\css\base_datos_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
<header class="fixed-header">
    <div class="left">
        <img src="../img/sena.png" alt="Imagen 2">
    </div>
    <div class="center">
        <h3>CENTRO DE MATERIALES Y ENSAYOS</h3>
        <h3>REGIONAL DISTRITO CAPITAL</h3>
            <br>
    <div class="titulo">
        <h4><strong>INGRESO DE ITEMS Y CONTROL DE ENSAYOS</strong></h4>
    </div>
    </div>   
    <div class="right" id="infoBlock">
    <h5 id="codigo">Código: F-065</h5>
    <h5 id="version">Versión: <?= $datosEncabezado['version'] ?></h5>
    <h5 id="pagina">Página 1 de 1</h5>
    <h5 id="vigencia">Inicio de Vigencia: <?= $datosEncabezado['vigencia'] ?></h5>
    <button onclick="abrirModal()" style="background: none; border: none; padding: 0; cursor: pointer;">
  <img src="../img/editar.jpeg" alt="Editar" style="width: 20px; height: 20px;">
</button>
</div>  

<!-- Modal -->
<div id="modalEditar" class="modal">
  <div class="modal-content">
    <span class="close" onclick="cerrarModal()">&times;</span>
    <h3 class="modal-title">Editar Información</h3>
    
    <div class="form-group">
      <label for="inputVersion">Versión:</label>
      <input type="text" id="inputVersion" placeholder="Versión">
    </div>

    <div class="form-group">
      <label for="inputVigencia">Inicio de Vigencia:</label>
      <input type="date" id="inputVigencia" placeholder="aaaa-mm-dd">
    </div>

    <button onclick="guardarCambios()">Guardar</button>
  </div>
</div>
</header>
<div id="toast"><span id="toast-message"></span></div>
<form id="ensayo-cotizacion" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="customer-data variables-analizadas">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tipo de cliente</th>
                    <th>Beneficiario</th>
                    <th>ID Lab</th>
                    <th>Cotización</th>
                    <th>NIT</th>
                    <th>Nombre de la empresa</th>
                    <th>Nombre del cliente</th>
                    <th>Cargo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>E-mail</th>
                    <th>ID cliente</th>
                    <th>Descripción del item del ensayo</th>
                    <th>Ensayo a realizar</th>
                    <th>Método de ensayo</th>
                    <th>Acreditado</th>
                    <th>Criterio de aceptación del ítem</th>
                    <th>Inspección realizada por</th>
                    <th>Los ítems cumplen las condiciones de aceptación</th>
                    <th>Observaciones del laboratorio</th>
                    <th>Observación del Cliente</th>
                    <th>Laboratorio Asociado</th>
                    <th>Fecha de recepción de ítem</th>
                    <th>Fecha pactada de entrega de resultados por parte del analista</th>
                    <th>Fecha de entrega ítem al analista</th>
                    <th>Fecha de ejecución del ensayo</th>
                    <th>No. Prefactura</th>
                    <th>Referencia de pago</th>
                    <th>Valor contratado</th>
                    <th>Pago realizado</th>
                    <th>Fecha de pago</th>
                    <th>Fecha pactada de entrega de informe cliente</th>
                    <th>Fecha de emisión de informe</th>
                    <th>Fecha de entrega del informe al cliente</th>
                    <th>Fecha de Recepción de la Solicitud</th>
                    <th>Fecha de Cotización</th>
                    <th>Fecha de Aprobación de cotización</th>
                    <th>Aprobación por parte del cliente</th>
                    <th>Fecha de recepción / fecha de emisión del ensayo</th>
                    <th>Fecha de envio de encuesta de satisfacción</th>
                    <th>Fecha de Diligenciamiento</th>
                    <th>NO. Factura electronica Siff Nacion</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td><select id="tipo-cliente" name="tipo_cliente[]">
                        <option value="">Seleccione uno</option>
                        <option value="Interno">Interno</option>
                        <option value="Externo">Externo</option>
                    </select></td>
                    <td><select id="Beneficiario" name="Beneficiario[]">
                        <option value="">Seleccione una Opción</option>
                        <option value="Persona Natural">Persona Natural</option>
                        <option value="Empresas">Empresas</option>
                        <option value="Instructor">Instructor</option>
                        <option value="Campesinos">Campesinos</option>
                        <option value="Economia Popular">Economia Popular</option>
                        <option value="Asociaciones">Asociaciones</option>
                        <option value="Emprendedores">Emprendedores</option>
                        <option value="Cooperativas">Cooperativas</option>
                        <option value="Agremiaciones">Agremiaciones</option>
                    </select></td>
                    <td><input type="text" id="id-lab" name="id_lab[]"></td>
                    <td><input type="text" id="cotizacion" name="cotizacion[]"></td>
                    <td>
                        <div class="search-container">
                        <input type="text" placeholder="Buscar..." class="search-input" id="nit" name="nit[]">
                        <button type="button" class="Search"onclick="buscarCliente(this)">Buscar</button>   
                    </div>
                    </td>
                    <td><input type="text" id="nombre-empresa" name="nombre_empresa[]"></td>
                    <td><input type="text" id="nombre-cliente" name="nombre_cliente[]"></td>
                    <td><input type="text" id="cargo" name="cargo[]"></td>
                    <td><input type="tel" id="telefono" name="telefono[]"></td>
                    <td><input type="text" id="direccion" name="direccion[]"></td>
                    <td><input type="text" id="ciudad" name="ciudad[]"></td>
                    <td><input type="email" id="email" name="email[]"></td>
                    <td><input type="text" id="id-cliente" name="id_cliente[]"></td>
                    <td><input type="text" id="descripcion-item-ensayo" name="descripcion_item_ensayo[]"></td>
                    <td>
                        <select htmlspecialchars="" id="ensayo-a-realizar" name="ensayo_a_realizar[]" style="width: 450px;" onchange="llamarEnsayo(this)">
                            <option value="">Seleccione un ensayo</option>
                            <?php
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['ensayo_a_realizar']}'>{$row['ensayo_a_realizar']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td><input type="text" id="Metodo_de_ensayo" name="Metodo_de_ensayo[]"></td>
                    <td><input type="text" id="Acreditado" name="Acreditado[]"></td>
                    <td><input type="text" id="Criterio-de-aceptacion-del-item" name="Criterio_de_aceptacion_del_item[]"></td>
                    <td><input type="text" id="Inspeccion-realizada-por" name="Inspeccion_realizada_por[]"></td>
                    <td><select id="Los-items-cumplen-las-condiciones-de-aceptacion" name="Los_items_cumplen_las_condiciones_de_aceptacion[]">
                        <option value="">Seleccione una opción</option>
                        <option value="SI">SI</option>
                        <option value="NO">NO</option>
                    </select></td>
                    <td><input type="text" id="Observaciones-del-laboratorio" name="Observaciones_del_laboratorio[]"></td>
                    <td><input type="text" id="Observaciones-del-Cliente" name="Observaciones_del_Cliente[]"></td>
                    <td><input type="text" id="Laboratorio-Asociado" name="Laboratorio_Asociado[]"></td>
                    <td><input type="date" id="Fecha-de-recepcion-de-Item" name="Fecha_de_recepcion_de_Item[]" onchange="calcularDias(this)"></td>
                    <td><input type="date" id="entrega-de-resultados" name="entrega_de_resultados[]"></td>
                    <td><input type="date" id="entrega-item-al-analista" name="entrega_item_al_analista[]"></td>
                    <td><input type="date" id="ejecucion-del-ensayo" name="ejecucion_del_ensayo[]"></td>
                    <td><input type="tel" id="no_prefactura" name="no_prefactura[]"></td>
                    <td><input type="text" id="Referencia-de-pago" name="Referencia_de_pago[]"></td>
                    <td><input type="text" id="Valor_contratado" name="Valor_contratado[]"></td>
                    <td><select id="Pago-realizado" name="Pago_realizado[]">
                        <option value="">Seleccione una opción</option>
                        <option value="SI">SI</option>
                        <option value="NO">NO</option>
                    </select></td>
                    <td><input type="date" id="Fecha-de-pago" name="Fecha_de_pago[]"></td>
                    <td><input type="date" id="fecha_pactada_de_entrega_de_informe_cliente" name="fecha_pactada_de_entrega_de_informe_cliente[]"></td>
                    <td><input type="date" id="informe-cliente" name="informe_cliente[]"></td>
                    <td><input type="date" id="emision-de-informe" name="emision_de_informe[]" onchange="calcularDias(this)"></td>
                    <td><input type="date" id="Recepcion-de-la-Solicitud" name="Recepcion_de_la_Solicitud[]"></td>
                    <td><input type="date" id="Fecha-de-Cotizacion" name="Fecha_de_Cotizacion[]"></td>
                    <td><input type="date" id="Aprobacion-de-cotizacion" name="Aprobacion_de_cotizacion[]"></td>
                    <td><select id="aprobacion_cliente" name="aprobacion_cliente[]">
                        <option value="">Seleccione una opción</option>
                        <option value="SI">SI</option>
                        <option value="NO">NO</option>
                    </select></td>
                    <td><input type="text" id="fecha-recepcion-emision-ensayo" name="Fecha_de_recepcion_emision[]" readonly></td>
                    <td><input type="date" id="encuesta-de-satisfaccion" name="encuesta_de_satisfaccion[]"></td>
                    <td><input type="date" id="Fecha-de-Diligenciamiento" name="Fecha_de_Diligenciamiento[]"></td>
                    <td><input type="text" id="Factura-electronica" name="Factura_electronica[]"></td>
                </tr>
            </tbody>
        </table>  
        <div class="container">
            <button type="button" class="button" onclick="agregarFila()">Agregar Fila</button>
            <button type="button" class="buttonDelete" onclick="eliminarFila()">Eliminar Fila</button>
        </div>
        <div class="container2">
            <button type="button" class="btn-descargar"onclick="descargarExcel()">Descargar Excel</button>
            <button type="button" class="btn-subir"onclick="subirExcel()">Subir Excel</button>
            <input type="file" id="archivoExcel" style="display:none" accept=".xlsx" onchange="enviarArchivo(this)">
        </div>
        <div class="button-container">
            <button type="submit" class="btn-register">Guardar</button>
            <a class='btn-editar' href='../registro_bd/index.php?id=" . $row["id"] . "'>Registros</a>
            <a class="back-btn" href="../admin/index.php">Volver</a>
        </div>
    </div>
</div>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function buscarCliente(button) {
        const row = $(button).closest('tr');
        const nit = row.find('input[name="nit[]"]').val();
        $.ajax({
            url: 'obtener_cliente.php',
            type: 'POST',
            data: { nit: nit },
            success: function(response) {
                const data = JSON.parse(response);
                if (data.error) {
                    alert(data.error);
                } else {
                    row.find('input[name="nombre_empresa[]"]').val(data.nombre_empresa);
                    row.find('input[name="nombre_cliente[]"]').val(data.nombre_cliente);
                    row.find('input[name="cargo[]"]').val(data.cargo);
                    row.find('input[name="telefono[]"]').val(data.telefono);
                    row.find('input[name="direccion[]"]').val(data.direccion);
                    row.find('input[name="ciudad[]"]').val(data.ciudad);
                    row.find('input[name="email[]"]').val(data.email);
                }
            }
        });
    }
    
    function llamarEnsayo(select) {
        const row = $(select).closest('tr');
        const ensayo = $(select).val();
        if (ensayo) {
            $.ajax({
                url: 'llamar_ensayo.php',
                type: 'POST',
                data: { ensayo: ensayo },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.error) {
                        alert(data.error);
                    } else {
                        row.find('input[name="Valor_contratado[]"]').val(data.valor_unitario);
                        row.find('input[name="Metodo_de_ensayo[]"]').val(data.metodo_de_ensayo);
                        row.find('input[name="Acreditado[]"]').val(data.acreditado);
                        row.find('input[name="Laboratorio_Asociado[]"]').val(data.laboratorio);
                        row.find('input[name="Criterio_de_aceptacion_del_item[]"]').val(data.parametros);
                    }
                }
            });
        } else {
            row.find('input[name="Valor_contratado[]"]').val('');
            row.find('input[name="Metodo_de_ensayo[]"]').val('');
            row.find('input[name="Acreditado[]"]').val('');
            row.find('input[name="Laboratorio_Asociado[]"]').val('');
            row.find('input[name="Criterio_de_aceptacion_del_item[]"]').val('');
        }
    }

    function agregarFila() {
        var table = document.querySelector(".data-table tbody");
        var lastRow = table.rows[table.rows.length - 1];
        var newRow = lastRow.cloneNode(true);

        var inputs = newRow.querySelectorAll("input, select");
        inputs.forEach(function(input) {
            if (input.tagName === "INPUT") {
                input.value = "";
            } else if (input.tagName === "SELECT") {
                input.selectedIndex = 0;
            }
        });

        table.appendChild(newRow);
    }

    function eliminarFila() {
        var table = document.querySelector(".data-table tbody");
        var rowCount = table.rows.length;
        if (rowCount > 1) {
            table.deleteRow(rowCount - 1);
        }
    }

    function calcularDias(element) {
        const row = $(element).closest('tr');
        const fechaRecepcion = row.find('input[name="Fecha_de_recepcion_de_Item[]"]').val();
        const fechaEmision = row.find('input[name="emision_de_informe[]"]').val();
        const fechaResultado = row.find('input[name="Fecha_de_recepcion_emision[]"]');

        if (fechaRecepcion && fechaEmision) {
            const date1 = new Date(fechaRecepcion);
            const date2 = new Date(fechaEmision);
            const diferencia = Math.floor((date2 - date1) / (1000 * 60 * 60 * 24)); // Diferencia en días
            fechaResultado.val(diferencia + " días");
        } else {
            fechaResultado.val(''); // Limpiar si no hay fechas seleccionadas
        }
    }
    
</script>
<script>
  function descargarExcel() {
    window.location.href = '../excel/excel_descargar_bd.php';
  }
  function subirExcel() {
    document.getElementById('archivoExcel').click();
  }

  function enviarArchivo(input) {
  if (input.files.length > 0) {
    const archivo = input.files[0];
    const formData = new FormData();
    formData.append('archivo', archivo);

    fetch('../excel/excel_subir_bd.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.length > 0) {
        const tbody = document.querySelector('tbody');
        const filaPredeterminada = tbody.querySelector('tr');

        data.forEach((fila, index) => {
          if (index === 0) {
            // Rellenar la fila predeterminada con el primer registro
            llenarFilaConDatos(filaPredeterminada, fila);
          } else {
            // Clonar la fila y llenar con datos para registros siguientes
            const nuevaFila = filaPredeterminada.cloneNode(true);
            llenarFilaConDatos(nuevaFila, fila);
            tbody.appendChild(nuevaFila);
          }
        });
      } else {
        alert("El archivo está vacío.");
      }
    })
    .catch(error => {
      console.error(error);
      alert('Hubo un error al subir el archivo.');
    });
  }
}

function llenarFilaConDatos(fila, datos) {
  fila.querySelector('[name="tipo_cliente[]"]').value = datos[0] || '';
  fila.querySelector('[name="Beneficiario[]"]').value = datos[1] || '';
  fila.querySelector('[name="id_lab[]"]').value = datos[2] || '';
  fila.querySelector('[name="cotizacion[]"]').value = datos[3] || '';
  fila.querySelector('[name="nit[]"]').value = datos[4] || '';
  fila.querySelector('[name="nombre_empresa[]"]').value = datos[5] || '';
  fila.querySelector('[name="nombre_cliente[]"]').value = datos[6] || '';
  fila.querySelector('[name="cargo[]"]').value = datos[7] || '';
  fila.querySelector('[name="telefono[]"]').value = datos[8] || '';
  fila.querySelector('[name="direccion[]"]').value = datos[9] || '';
  fila.querySelector('[name="ciudad[]"]').value = datos[10] || '';
  fila.querySelector('[name="email[]"]').value = datos[11] || '';
  fila.querySelector('[name="id_cliente[]"]').value = datos[12] || '';
  fila.querySelector('[name="descripcion_item_ensayo[]"]').value = datos[13] || '';
  fila.querySelector('[name="ensayo_a_realizar[]"]').value = datos[14] || '';
  fila.querySelector('[name="Metodo_de_ensayo[]"]').value = datos[15] || '';
  fila.querySelector('[name="Acreditado[]"]').value = datos[16] || '';
  fila.querySelector('[name="Criterio_de_aceptacion_del_item[]"]').value = datos[17] || '';
  fila.querySelector('[name="Inspeccion_realizada_por[]"]').value = datos[18] || '';
  fila.querySelector('[name="Los_items_cumplen_las_condiciones_de_aceptacion[]"]').value = datos[19] || '';
  fila.querySelector('[name="Observaciones_del_laboratorio[]"]').value = datos[20] || '';
  fila.querySelector('[name="Observaciones_del_Cliente[]"]').value = datos[21] || '';
  fila.querySelector('[name="Laboratorio_Asociado[]"]').value = datos[22] || '';
  fila.querySelector('[name="Fecha_de_recepcion_de_Item[]"]').value = datos[23] || '';
  fila.querySelector('[name="entrega_de_resultados[]"]').value = datos[24] || '';
  fila.querySelector('[name="entrega_item_al_analista[]"]').value = datos[25] || '';
  fila.querySelector('[name="ejecucion_del_ensayo[]"]').value = datos[26] || '';
  fila.querySelector('[name="no_prefactura[]"]').value = datos[27] || '';
  fila.querySelector('[name="Referencia_de_pago[]"]').value = datos[28] || '';
  fila.querySelector('[name="Valor_contratado[]"]').value = datos[29] || '';
  fila.querySelector('[name="Pago_realizado[]"]').value = datos[30] || '';
}

function mostrarToast(mensaje, tipo = 'success') {
    const toast = document.getElementById("toast");
    const mensajeSpan = document.getElementById("toast-message");

    // Limpiar clases anteriores
    toast.classList.remove('success', 'error', 'warning');
    
    // Agregar clase según el tipo
    toast.classList.add(tipo);
    
    // Establecer mensaje
    mensajeSpan.textContent = mensaje;
    
    // Mostrar con animación
    toast.style.display = 'block';
    setTimeout(() => {
        toast.classList.add("show");
    }, 100);

    // Ocultar automáticamente después de 3 segundos
    setTimeout(() => {
        ocultarToast();
    }, 3000);
}

function ocultarToast() {
    const toast = document.getElementById("toast");
    toast.classList.remove("show");
    setTimeout(() => {
        toast.style.display = 'none';
    }, 400);
}

// VERIFICAR MENSAJES AL CARGAR LA PÁGINA
document.addEventListener('DOMContentLoaded', function() {
    // Verificar si hay mensajes en la sesión para mostrar
    <?php if (isset($_SESSION['mensaje_toast'])): ?>
        mostrarToast(
            '<?php echo addslashes($_SESSION['mensaje_toast']); ?>', 
            '<?php echo $_SESSION['tipo_toast']; ?>'
        );
        <?php 
        unset($_SESSION['mensaje_toast']);
        unset($_SESSION['tipo_toast']);
        ?>
    <?php endif; ?>
});
</script>

<script>
function abrirModal() {
    const versionTexto = document.getElementById("version").innerText;
    const vigenciaTexto = document.getElementById("vigencia").innerText;

    // Elimina todo antes de los dos puntos y el espacio
    const versionLimpia = versionTexto.split(":")[1]?.trim() || "";
    const vigenciaLimpia = vigenciaTexto.split(":")[1]?.trim() || "";

    document.getElementById("inputVersion").value = versionLimpia;
    document.getElementById("inputVigencia").value = vigenciaLimpia;

    document.getElementById("modalEditar").style.display = "block";
}

function cerrarModal() {
    document.getElementById("modalEditar").style.display = "none";
}

function guardarCambios() {
    const version = document.getElementById("inputVersion").value;
    const vigencia = document.getElementById("inputVigencia").value;

    // 1. Actualizar la UI del encabezado
    const versionElement = document.getElementById("version");
    const vigenciaElement = document.getElementById("vigencia");
    
    if (versionElement) versionElement.innerText = "Versión: " + version;
    if (vigenciaElement) vigenciaElement.innerText = "Inicio de Vigencia: " + vigencia;
    
    // 2. Actualizar campos ocultos (con verificación de existencia)
    const hiddenVersion = document.getElementById("hiddenVersion");
    const hiddenVigencia = document.getElementById("hiddenVigencia");
    
    if (hiddenVersion) hiddenVersion.value = version;
    if (hiddenVigencia) hiddenVigencia.value = vigencia;
    
    // 3. Actualizar todos los inputs de versión y vigencia en las filas
    const versionInputs = document.querySelectorAll('input[name="version[]"]');
    const vigenciaInputs = document.querySelectorAll('input[name="vigencia[]"]');
    
    versionInputs.forEach(input => input.value = version);
    vigenciaInputs.forEach(input => input.value = vigencia);

    // 4. Cerrar modal y mostrar confirmación
    cerrarModal();
    mostrarToast("Los cambios se aplicarán al guardar el formulario principal");
    
    // Opcional: Guardar en sessionStorage para persistencia temporal
    sessionStorage.setItem('encabezado_version', version);
    sessionStorage.setItem('encabezado_vigencia', vigencia);

    // Enviar datos al servidor
    fetch('guardar_encabezado.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `version=${encodeURIComponent(version)}&vigencia=${encodeURIComponent(vigencia)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarToast('Datos guardados correctamente', 'success');
            // Recargar para asegurar consistencia
            setTimeout(() => location.reload(), 1000);
        } else {
            mostrarToast('Error al guardar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarToast('Error de conexión', 'error');
    });
}

</script>
</body>
</html>
