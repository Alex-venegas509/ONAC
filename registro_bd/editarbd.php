<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$host = "localhost"; 
$usuario = "root"; 
$contrasena = ""; 
$nombre_base_de_datos = "sena"; 
$conn = new mysqli($host, $usuario, $contrasena, $nombre_base_de_datos);

if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM ensayo_cotizacion WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #a0f54b;'>¡No se encontró el registro!</p>";
        exit;
    }
} else {
    echo "<p style='color: black; border: 1px solid #ddd; padding: 12px; text-align: center; font-family: system-ui; background-color: #dc2323;'>¡No se digitó la id para eliminar el registro!</p>";
    exit;
}

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tu código de actualización de datos
    $tipo_cliente = $_POST['tipo_cliente'];
    $beneficiario = $_POST['beneficiario'];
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
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'];
    $acreditado = $_POST['acreditado'];
    $criterio_aceptacion_item = $_POST['criterio_aceptacion_item'];
    $inspeccion_realizada_por = $_POST['inspeccion_realizada_por'];
    $items_cumplen_condiciones = $_POST['items_cumplen_condiciones'];
    $observaciones_laboratorio = $_POST['observaciones_laboratorio'];
    $observaciones_cliente = $_POST['observaciones_cliente'];
    $laboratorio_asociado = $_POST['laboratorio_asociado'];
    $fecha_recepcion_item = $_POST['fecha_recepcion_item'];
    $fecha_entrega_resultados = $_POST['fecha_entrega_resultados'];
    $fecha_entrega_item_analista = $_POST['fecha_entrega_item_analista'];
    $fecha_ejecucion_ensayo = $_POST['fecha_ejecucion_ensayo'];
    $no_prefactura = $_POST['no_prefactura'];
    $referencia_pago = $_POST['referencia_pago'];
    $valor_contratado = $_POST['valor_contratado'];
    $pago_realizado = $_POST['pago_realizado'];
    $fecha_pago = $_POST['fecha_pago'];
    $fecha_pactada_de_entrega_de_informe_cliente = $_POST['fecha_pactada_de_entrega_de_informe_cliente'];
    $fecha_emision_informe = $_POST['fecha_emision_informe'];
    $fecha_entrega_informe_cliente = $_POST['fecha_entrega_informe_cliente'];
    $fecha_recepcion_solicitud = $_POST['fecha_recepcion_solicitud'];
    $fecha_cotizacion = $_POST['fecha_cotizacion'];
    $fecha_aprobacion_cotizacion = $_POST['fecha_aprobacion_cotizacion'];
    $aprobacion_cliente = $_POST['aprobacion_cliente'];
    $fecha_recepcion_emision = $_POST['fecha_recepcion_emision'];
    $envio_encuesta_satisfaccion = $_POST['envio_encuesta_satisfaccion'];
    $fecha_diligenciamiento = $_POST['fecha_diligenciamiento'];
    $factura_electronica = $_POST['factura_electronica'];
    
    $sql_update = "UPDATE ensayo_cotizacion SET 
        tipo_cliente = '$tipo_cliente', 
        beneficiario = '$beneficiario', 
        id_lab = '$id_lab', 
        cotizacion = '$cotizacion', 
        nit = '$nit', 
        nombre_empresa = '$nombre_empresa', 
        nombre_cliente = '$nombre_cliente', 
        cargo = '$cargo', 
        telefono = '$telefono', 
        direccion = '$direccion', 
        ciudad = '$ciudad', 
        email = '$email', 
        id_cliente = '$id_cliente', 
        descripcion_item_ensayo = '$descripcion_item_ensayo', 
        ensayo_a_realizar = '$ensayo_a_realizar', 
        metodo_de_ensayo = '$metodo_de_ensayo', 
        acreditado = '$acreditado', 
        criterio_aceptacion_item = '$criterio_aceptacion_item', 
        inspeccion_realizada_por = '$inspeccion_realizada_por', 
        items_cumplen_condiciones = '$items_cumplen_condiciones', 
        observaciones_laboratorio = '$observaciones_laboratorio', 
        observaciones_cliente = '$observaciones_cliente', 
        laboratorio_asociado = '$laboratorio_asociado', 
        fecha_recepcion_item = '$fecha_recepcion_item', 
        fecha_entrega_resultados = '$fecha_entrega_resultados', 
        fecha_entrega_item_analista = '$fecha_entrega_item_analista', 
        fecha_ejecucion_ensayo = '$fecha_ejecucion_ensayo', 
        no_prefactura = '$no_prefactura', 
        referencia_pago = '$referencia_pago', 
        valor_contratado = '$valor_contratado', 
        pago_realizado = '$pago_realizado', 
        fecha_pago = '$fecha_pago',
        fecha_pactada_de_entrega_de_informe_cliente = '$fecha_pactada_de_entrega_de_informe_cliente',
        fecha_emision_informe = '$fecha_emision_informe',
        fecha_entrega_informe_cliente = '$fecha_entrega_informe_cliente', 
        fecha_recepcion_solicitud = '$fecha_recepcion_solicitud', 
        fecha_cotizacion = '$fecha_cotizacion', 
        fecha_aprobacion_cotizacion = '$fecha_aprobacion_cotizacion', 
        aprobacion_cliente = '$aprobacion_cliente', 
        fecha_recepcion_emision = '$fecha_recepcion_emision', 
        envio_encuesta_satisfaccion = '$envio_encuesta_satisfaccion', 
        fecha_diligenciamiento = '$fecha_diligenciamiento', 
        factura_electronica = '$factura_electronica' 
        WHERE id = $id";
    
   if ($conn->query($sql_update) === TRUE) {
    // Envía respuesta JSON de éxito
    echo json_encode([
        'status' => 'success',
        'message' => 'Datos actualizados correctamente'
    ]);
    exit; // Detiene la ejecución para que no devuelva el HTML de abajo
} else {
    // Envía respuesta JSON de error
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al actualizar: ' . $conn->error
    ]);
    exit;
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="..\View\styles\css\registro_db_editarbd.css?v=<?= $version ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro</title>
</head>
<div id="toast" class="toast"></div>
<body>
    <div class="container">
    <h1>Editar Registro</h1>
    
    <form method="post" action="">
        <div class="form-group">
        <label for="tipo_cliente">Tipo Cliente:</label>
        <input type="text" class="form-control" id="tipo_cliente" name="tipo_cliente" value="<?php echo $row['tipo_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="beneficiario">Beneficiario:</label>
        <input type="text" class="form-control" id="beneficiario" name="beneficiario" value="<?php echo $row['beneficiario']; ?>" >
        </div>
        <div class="form-group">
        <label for="id_lab">ID Lab:</label>
        <input type="text" class="form-control" id="id_lab" name="id_lab" value="<?php echo $row['id_lab']; ?>" >
        </div>
        <div class="form-group">
        <label for="cotizacion">Cotizacion:</label>
        <input type="text" class="form-control" id="cotizacion" name="cotizacion" value="<?php echo $row['cotizacion']; ?>" >
        </div>
        <div class="form-group">
        <label for="nit">NIT:</label>
        <input type="text" class="form-control" id="nit" name="nit" value="<?php echo $row['nit']; ?>" >
        </div>
        <div class="form-group">
        <label for="nombre_empresa">Nombre de la empresa:</label>
        <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" value="<?php echo $row['nombre_empresa']; ?>" >
        </div>
        <div class="form-group">
        <label for="nombre_cliente">Nombre del cliente:</label>
        <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" value="<?php echo $row['nombre_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="cargo">Cargo:</label>
        <input type="text" class="form-control" id="cargo" name="cargo" value="<?php echo $row['cargo']; ?>" >
        </div>
        <div class="form-group">
        <label for="telefono">Telefono:</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $row['telefono']; ?>" >
        </div>
        <div class="form-group">
        <label for="direccion">Direccion:</label>
        <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $row['direccion']; ?>" >
        </div>
        <div class="form-group">
        <label for="ciudad">Ciudad:</label>
        <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo $row['ciudad']; ?>" >
        </div>
        <div class="form-group">
        <label for="email">E-mail:</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" >
        </div>
        <div class="form-group">
        <label for="id_cliente">ID Cliente:</label>
        <input type="text" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo $row['id_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="descripcion_item_ensayo">Descripcion del item de ensayo:</label>
        <textarea class="form-control" id="descripcion_item_ensayo" name="descripcion_item_ensayo" rows="4" ><?php echo $row['descripcion_item_ensayo']; ?></textarea>
        </div>
        <div class="form-group">
        <label for="ensayo_a_realizar">Ensayo a realizar:</label>
        <input type="text" class="form-control" id="ensayo_a_realizar" name="ensayo_a_realizar" value="<?php echo $row['ensayo_a_realizar']; ?>" >
        </div>
        <div class="form-group">
        <label for="metodo_de_ensayo">Metodo de ensayo:</label>
        <input type="text" class="form-control" id="metodo_de_ensayo" name="metodo_de_ensayo" value="<?php echo $row['metodo_de_ensayo']; ?>" >
        </div>
        <div class="form-group">
        <label for="acreditado">Acreditado:</label>
        <input type="text" class="form-control" id="acreditado" name="acreditado" value="<?php echo $row['acreditado']; ?>" >
        </div>
        <div class="form-group">
        <label for="criterio_aceptacion_item">Criterio de aceptacion del item:</label>
        <input type="text" class="form-control" id="criterio_aceptacion_item" name="criterio_aceptacion_item" value="<?php echo $row['criterio_aceptacion_item']; ?>" >
        </div>
        <div class="form-group">
        <label for="inspeccion_realizada_por">Inspeccion realizada por:</label>
        <input type="text" class="form-control" id="inspeccion_realizada_por" name="inspeccion_realizada_por" value="<?php echo $row['inspeccion_realizada_por']; ?>" >
        </div>
        <div class="form-group">
        <label for="items_cumplen_condiciones">Los items cumplen las condiciones de aceptacion:</label>
        <input type="text" class="form-control" id="items_cumplen_condiciones" name="items_cumplen_condiciones" value="<?php echo $row['items_cumplen_condiciones']; ?>" >
        </div>
        <div class="form-group">
        <label for="observaciones_laboratorio">Observaciones del laboratorio:</label>
        <textarea class="form-control" id="observaciones_laboratorio" name="observaciones_laboratorio" rows="4" ><?php echo $row['observaciones_laboratorio']; ?></textarea>
        </div>
        <div class="form-group">
        <label for="observaciones_cliente">Observacion del Cliente:</label>
        <textarea class="form-control" id="observaciones_cliente" name="observaciones_cliente" rows="4" ><?php echo $row['observaciones_cliente']; ?></textarea>
        </div>
        <div class="form-group">
        <label for="laboratorio_asociado">Laboratorio Asociado:</label>
        <input type="text" class="form-control" id="laboratorio_asociado" name="laboratorio_asociado" value="<?php echo $row['laboratorio_asociado']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_recepcion_item">Fecha de recepcion de item:</label>
        <input type="date" class="form-control" id="fecha_recepcion_item" name="fecha_recepcion_item" value="<?php echo $row['fecha_recepcion_item']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_entrega_resultados">Fecha pactada de entrega de resultados por parte del analista:</label>
        <input type="date" class="form-control" id="fecha_entrega_resultados" name="fecha_entrega_resultados" value="<?php echo $row['fecha_entrega_resultados']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_entrega_item_analista">Fecha de entrega ítem al analista:</label>
        <input type="date" class="form-control" id="fecha_entrega_item_analista" name="fecha_entrega_item_analista" value="<?php echo $row['fecha_entrega_item_analista']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_ejecucion_ensayo">Fecha de ejecucion del ensayo:</label>
        <input type="date" class="form-control" id="fecha_ejecucion_ensayo" name="fecha_ejecucion_ensayo" value="<?php echo $row['fecha_ejecucion_ensayo']; ?>" >
        </div>
        <div class="form-group">
        <label for="no_prefactura">No Prefactura:</label>
        <input type="text" class="form-control" id="no_prefactura" name="no_prefactura" value="<?php echo $row['no_prefactura']; ?>" >
        </div>
        <div class="form-group">
        <label for="referencia_pago">Referencia de pago:</label>
        <input type="text" class="form-control" id="referencia_pago" name="referencia_pago" value="<?php echo $row['referencia_pago']; ?>" >
        </div>
        <div class="form-group">
        <label for="valor_contratado">Valor contratado:</label>
        <input type="text" class="form-control" id="valor_contratado" name="valor_contratado" value="<?php echo $row['valor_contratado']; ?>" >
        </div>
        <div class="form-group">
        <label for="pago_realizado">Pago realizado:</label>
        <input type="text" class="form-control" id="pago_realizado" name="pago_realizado" value="<?php echo $row['pago_realizado']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_pago">Fecha de pago:</label>
        <input type="date" class="form-control" id="fecha_pago" name="fecha_pago" value="<?php echo $row['fecha_pago']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_pactada_de_entrega_de_informe_cliente">Fecha pactada de entrega de informe cliente:</label>
        <input type="date" class="form-control" id="fecha_pactada_de_entrega_de_informe_cliente" name="fecha_pactada_de_entrega_de_informe_cliente" value="<?php echo $row['fecha_pactada_de_entrega_de_informe_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_entrega_informe_cliente">Fecha pactada de entrega de informe cliente:</label>
        <input type="date" class="form-control" id="fecha_entrega_informe_cliente" name="fecha_entrega_informe_cliente" value="<?php echo $row['fecha_entrega_informe_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_emision_informe">Fecha de emision de informe:</label>
        <input type="date" class="form-control" id="fecha_emision_informe" name="fecha_emision_informe" value="<?php echo $row['fecha_emision_informe']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_recepcion_solicitud">Fecha de Recepcion de la Solicitud:</label>
        <input type="date" class="form-control" id="fecha_recepcion_solicitud" name="fecha_recepcion_solicitud" value="<?php echo $row['fecha_recepcion_solicitud']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_cotizacion">Fecha de Cotizacion:</label>
        <input type="date" class="form-control" id="fecha_cotizacion" name="fecha_cotizacion" value="<?php echo $row['fecha_cotizacion']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_aprobacion_cotizacion">Fecha de aprobacion de la cotizacion:</label>
        <input type="date" class="form-control" id="fecha_aprobacion_cotizacion" name="fecha_aprobacion_cotizacion" value="<?php echo $row['fecha_aprobacion_cotizacion']; ?>"   >
        </div>
        <div class="form-group">
        <label for="aprobacion_cliente">Aprobacion por parte del cliente:</label>
        <input type="text" class="form-control" id="aprobacion_cliente" name="aprobacion_cliente" value="<?php echo $row['aprobacion_cliente']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_recepcion_emision">Fecha de recepcion / fecha de emision del ensayo:</label>
        <input type="text" class="form-control" id="fecha_recepcion_emision" name="fecha_recepcion_emision" value="<?php echo $row['fecha_recepcion_emision']; ?>" >
        </div>
        <div class="form-group">
        <label for="envio_encuesta_satisfaccion">Fecha de envío de encuesta de satisfaccion:</label>
        <input type="date" class="form-control" id="envio_encuesta_satisfaccion" name="envio_encuesta_satisfaccion" value="<?php echo $row['envio_encuesta_satisfaccion']; ?>" >
        </div>
        <div class="form-group">
        <label for="fecha_diligenciamiento">Fecha de Diligenciamiento:</label>
        <input type="date" class="form-control" id="fecha_diligenciamiento" name="fecha_diligenciamiento" value="<?php echo $row['fecha_diligenciamiento']; ?>" >
        </div>
        <div class="form-group">
        <label for="factura_electronica">NO. Factura electronica Siff Nacion:</label>
        <input type="text" class="form-control" id="factura_electronica" name="factura_electronica" value="<?php echo $row['factura_electronica']; ?>" >
        </div>
        <button type="submit" id="btn-guardar">Guardar Cambios</button>
        <a href="../admin/index.php" class="btn-back">Volver</a>
    </div>
    <script>
    document.getElementById('btn-guardar').addEventListener('click', (e) => { // Agrega 'e' para el evento
    e.preventDefault(); // Evita el envío tradicional del formulario que causa la recarga de la página

    const form = document.querySelector('form');
    const formData = new FormData(form);

    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Verifica si la respuesta HTTP es OK (status 200-299)
        if (!response.ok) {
            // Si la respuesta no es OK, lanza un error con el mensaje de estado HTTP
            throw new Error(`Error de red o servidor: ${response.status} ${response.statusText}`);
        }
        return response.json(); // ¡IMPORTANTE! Cambia a .json()
    })
    .then(result => {
        // console.log("Respuesta del servidor:", result); // Para depuración

        if (result.status === 'success') {
            showToast(result.message, 'success'); // Pasa el tipo explícitamente

            setTimeout(() => {
                window.location.href = "http://localhost/ONAC/registro_bd/index.php";
            }, 3000); // 3 segundos para el éxito antes de redirigir
        } else {
            showToast(result.message, 'error'); // Usa el mensaje de error del JSON
            // NO redirijas en caso de error, para que el usuario pueda ver el mensaje y corregir.
        }
    })
    .catch(error => {
        console.error("Error en la solicitud Fetch:", error);
        showToast("Error en la conexión con el servidor o al procesar la respuesta: " + error.message, 'error');
    });
});

function showToast(message, type = 'success') {
    const toast = document.getElementById("toast");
    toast.textContent = message;

    // Quita cualquier clase de estilo anterior para evitar conflictos
    toast.classList.remove("success", "error");

    // Aplica los estilos y clases según el tipo
    if (type === 'error') {
        toast.style.backgroundColor = '#dc3545'; // Rojo para error
        toast.classList.add("error");
    } else {
        toast.style.backgroundColor = '#00304D'; // Azul oscuro para éxito
        toast.classList.add("success");
    }

    toast.classList.add("show");

    // Define un tiempo de visibilidad mayor para los errores
    const displayTime = (type === 'error') ? 7000 : 3000; // 7 segundos para error, 3 para éxito

    setTimeout(() => {
        toast.style.transform = 'translateY(-20px)'; // Pequeño movimiento para ocultar
        toast.style.opacity = '0'; // Desaparece suavemente
        setTimeout(() => {
            toast.classList.remove("show"); // Quita la clase 'show' una vez oculto
        }, 500); // Pequeño retraso para que la transición de opacidad termine
    }, displayTime);
}    
    </script>
    </form>
</body>
</html>
