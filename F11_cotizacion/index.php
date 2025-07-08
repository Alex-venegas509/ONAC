<?php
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
// Obtener registro_id solo para cargar datos del formulario (NO para observaciones)
$registro_id = null;
$datos_registro = [];

// Prioridad: GET > POST > SESSION
if (isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id'])) {
    $registro_id = intval($_GET['id']);
    $_SESSION['registro_id'] = $registro_id;
} elseif (isset($_POST['registro_id']) && !empty($_POST['registro_id']) && is_numeric($_POST['registro_id'])) {
    $registro_id = intval($_POST['registro_id']);
    $_SESSION['registro_id'] = $registro_id;
} elseif (isset($_SESSION['registro_id']) && !empty($_SESSION['registro_id'])) {
    $registro_id = intval($_SESSION['registro_id']);
}

// Cargar datos del registro SOLO para llenar campos del formulario (NO observaciones)
if ($registro_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM f011 WHERE id = ?");
        $stmt->bind_param("i", $registro_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $datos_registro = $row;
        }
    } catch(Exception $e) {
        $error = "Error al cargar datos: " . $e->getMessage();
    }
}

// SIEMPRE obtener el template más reciente para las observaciones
$observaciones_template = '';
$version_actual = '';
$vigencia_actual = '';
$nombre_autoriza_reciente = '';
$cargo_autoriza_reciente = '';

try {
    // Obtener template de observaciones más reciente
    $stmt = $conn->prepare("SELECT observaciones_template FROM f011 WHERE observaciones_template IS NOT NULL AND observaciones_template != '' ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $observaciones_template = $row['observaciones_template'];
    }
    
    // Obtener datos de autorización más recientes (incluyendo versión y vigencia)
    $stmt = $conn->prepare("SELECT version, vigencia, nombre_autoriza, cargo_autoriza FROM f011 WHERE (version IS NOT NULL AND version != '') OR (vigencia IS NOT NULL) OR (nombre_autoriza IS NOT NULL AND nombre_autoriza != '') OR (cargo_autoriza IS NOT NULL AND cargo_autoriza != '') ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $version_actual = $row['version'] ?? '';
        $vigencia_actual = $row['vigencia'] ?? '';
        $nombre_autoriza_reciente = $row['nombre_autoriza'] ?? '';
        $cargo_autoriza_reciente = $row['cargo_autoriza'] ?? '';
    }
    
} catch(Exception $e) {
    error_log("Error al cargar template y datos: " . $e->getMessage());
}

// Si no hay template, usar observaciones por defecto
if (empty($observaciones_template)) {
    $observaciones_template = "Condiciones Comerciales
      1. Para conocer el alcance de los ensayos acreditados por parte del ONAC, lo invitamos a consultar el siguiente pdf en: https://onac.org.co/certificados/17-LAB-008.pdf
      2. Oferta válida 30 días a partir de la fecha de emisión de la cotización.
      3. Esta cotización incluye solo los ensayos descritos en ella, cualquier ensayo adicional o reproceso tendrá su respectivo costo.
      4. Para ser recepcionados los ítems de ensayo, deben cumplir con lo exigido en la oferta del laboratorio que se encuentra publicado en el blog:http://materialesyensayosena.blogspot.com.co/p/servicios-tecnologicos.html
      5. Los ítems de ensayo deben ser preparados, transportados y suministrados por el cliente.
      6. Si se requiere cortar, empastillar o preparar el ítem de ensayo, por estar fuera de las condiciones especificadas en el blog, el cliente debe asumir el costo adicional por cada una de estas operaciones.
      7. Si en el momento de la inspección del ítem a ensayar se encuentra que este no es apto para el ensayo a ejecutar, se solicitará al cliente reemplazar y/o ajustar el mismo bajo las condiciones requeridas.
      8. Al momento de recibir en el laboratorio el ítem a ser ensayado, se corroborarán sus características para la aplicación del método descrito en la presente cotización. De no ser apto o surgen cambios de la presente cotización, esta se anula y se genera una nueva cotización.
      9. Horario de recepción de ítems para ensayo: Lunes a viernes de 8:00 am a 12:00 pm.
      10. Si esta cotización es aprobada por el cliente, por favor firmar en la parte inferior del campo denominado APROBACIÓN DE LA COTIZACIÓN POR PARTE DEL CLIENTE y devolverla personalmente o por correo electrónico a laboratoriocme@sena.edu.co
      11. La fecha prevista para entrega de informe de resultados es establecida según la capacidad de los laboratorios del Centro. Cuando exista modificación de la fecha acordada inicialmente, se informará de manera anticipada el cambio de fecha requerida para la entrega del mismo.
      12. Una vez se cumpla con las condiciones dimensionales y técnicas del ítem de ensayo y se evidencie el pago del servicio contratado, se procederá a programar según disponibilidad del laboratorio la ejecución del ensayo correspondiente.
      13. Una vez emitido el informe de resultados y recibido digitalmente por el cliente, este cuenta con 12 meses para el retiro físico del mismo.
      14. El Centro de Materiales y Ensayos de la Regional Distrito Capital del SENA no autoriza a sus clientes, bajo ninguna circunstancia, para que hagan uso de su símbolo, ni del símbolo de acreditación de ONAC y/o referencia a la condición de acreditado en sus publicaciones, publicidad, en documentos de tipo comercial o transaccional.
      15. Cualquier PQRS, puede dirigirse al correo electrónico: laboratoriocme@sena.edu.co
      16. Solamente se suministrará información confidencial de un cliente, cuando sea autorizada por las disposiciones contractuales o requerida por la ley, y se notificará al cliente sobre la información entregada, salvo que la autoridad lo prohíba.
      17. La información acerca del cliente, será confidencial entre el cliente y el laboratorio y por ningún motivo esta información será suministrada por el laboratorio a terceros. Cuando la información sea obtenida de fuentes diferentes al cliente, debe ser confidencial entre el cliente y el laboratorio.
      18. El laboratorio no proporciona declaraciones de conformidad con una especificación o norma, ni expresa opiniones e interpretaciones ni  mediante diálogos y/o por escrito, sobre los  resultados emitidos en este informe.
      19. Considerando las disposiciones establecidas por la  Ley 1581 de 2012 sobre el Régimen General de Protección de Datos, el Cliente Titular de esta cotización, autoriza el tratamiento de sus datos personales  con derecho a conocer, actualizar o rectificar sus datos y  el laboratorio puede informarle sobre eventos organizados por esta Entidad, sobre los servicios que prestamos, las publicaciones que elaboramos y para solicitarle que evalúe la calidad de nuestros servicios.				
      20. Concluida la ejecución del ensayo, el cliente tendrá un plazo de 30 días para el retiro de los ítems; después del tiempo mencionado el laboratorio procederá a la disposición de los mismos.
    ";
}

// Procesar formulario de actualización (simplificado)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    
    // Procesar datos del formulario principal
    if ($_POST['accion'] === 'guardar_registro') {
        // Redirigir a datos_guardados.php para procesar
        header("Location: datos_guardados.php");
        exit();
    }
}

// Función para obtener valor del campo (de la BD o POST) - NO para observaciones
function obtenerValor($campo, $datos_registro = [], $default = '') {
    if (isset($_POST[$campo])) {
        return $_POST[$campo];
    }
    return $datos_registro[$campo] ?? $default;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>F-011 Cotización</title>
  <link rel="stylesheet" href="..\View\styles\css\F11_cotizacion_index.css?v=<?= $version ?>">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    function buscarCliente() {
      const cotizacion = $('#no-cotizacion').val();

      $.ajax({
        url: 'buscar_cliente.php',
        type: 'POST',
        data: { cotizacion: cotizacion },
        success: function(response) {
          const data = JSON.parse(response);

          if (data.cliente.error) {
            alert(data.cliente.error);
          } else {
            $('#nombre-empresa').val(data.cliente.nombre_empresa);
            $('#nombre-cliente').val(data.cliente.nombre_cliente);
            $('#direccion').val(data.cliente.direccion);
            $('#telefono').val(data.cliente.telefono);
            $('#nit').val(data.cliente.nit);
            $('#ciudad').val(data.cliente.ciudad);
            $('#email').val(data.cliente.email);
            $('#observaciones-cliente').val(data.cliente.observaciones_cliente);
            $('#observaciones-laboratorio').val(data.cliente.observaciones_laboratorio);
            $('#firma').val(data.cliente.firma);
            $('#nombre_coti').val(data.cliente.nombre_coti);
            $('#cargo_coti').val(data.cliente.cargo_coti);
            $('#fecha_coti').val(data.cliente.fecha_coti);
            $("input[name='respuesta'][value='" + data.cliente.respuesta + "']").prop('checked', true);

            // Limpiar los campos existentes antes de agregar nuevos
            $('#campos-container').empty();

            // Asegúrate de que todos los campos de ítems de ensayo tienen la misma longitud
            if (data.items.length > 0) {
              data.items.forEach(item => {
                const nuevoGrupo = document.createElement('div');
                nuevoGrupo.className = 'test-description';

                const camposHTML = `
                  <div class="test-field">
                    <input type="text" name="id_lab[]" placeholder="ID Lab" value="${item.id_lab}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="id_cliente[]" placeholder="ID Cliente" value="${item.id_cliente}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="descripcion_item_ensayo[]" placeholder="Descripción Ítem de Ensayo" value="${item.descripcion_item_ensayo}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="ensayo_a_realizar[]" placeholder="Ensayo a realizar" value="${item.ensayo_a_realizar}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="acreditado[]" placeholder="Acreditado" value="${item.acreditado}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="metodo_de_ensayo[]" placeholder="Método de ensayo" value="${item.metodo_de_ensayo}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="cantidad_ensayos[]" placeholder="Cantidad Ensayos">
                  </div>
                  <div class="test-field">
                    <input type="text" name="valor_unitario[]" placeholder="Valor Unitario" value="${item.valor_contratado}">
                  </div>
                  <div class="test-field">
                    <input type="text" name="valor_total[]" placeholder="Valor Total" value="${item.valor_contratado}" oninput="actualizarSumaTotal()">
                  </div>
                `;

                nuevoGrupo.innerHTML = camposHTML;
                document.getElementById('campos-container').appendChild(nuevoGrupo);
              });
              // Importante: calcular la suma después de cargar todos los ítems
          setTimeout(actualizarSumaTotal, 100);
        } else {
          alert("No hay ítems de ensayo para esta cotización.");
            }
          }
        }
      });
      $(document).ready(function() {
  // Obtener la fecha actual
  const fechaActual = new Date().toISOString().split('T')[0];

  // Establecer la fecha en el campo de "fecha de cotización"
  $('#fecha-cotizacion').val(fechaActual);

  // También puedes establecer la fecha en el campo de "fecha_coti"
  $('#fecha_coti').val(fechaActual);
});
    }

    function agregarCampos() {
    const container = document.getElementById('campos-container');
    const nuevoGrupo = document.createElement('div');
    nuevoGrupo.className = 'test-description';

    const camposHTML = `
        <div class="test-field">
          <input type="text" name="id_lab[]" placeholder="ID Lab">
        </div>
        <div class="test-field">
          <input type="text" name="id_cliente[]" placeholder="ID Cliente">
        </div>
        <div class="test-field">
          <input type="text" name="descripcion_item_ensayo[]" placeholder="Descripción Ítem de Ensayo">
        </div>
        <div class="test-field">
          <input type="text" name="ensayo_a_realizar[]" placeholder="Ensayo a realizar">
        </div>
        <div class="test-field">
          <input type="text" name="acreditado[]" placeholder="Acreditado">
        </div>
        <div class="test-field">
          <input type="text" name="metodo_de_ensayo[]" placeholder="Método de ensayo">
        </div>
        <div class="test-field">
          <input type="text" name="cantidad_ensayos[]" placeholder="Cantidad Ensayos">
        </div>
        <div class="test-field">
          <input type="text" name="valor_unitario[]" placeholder="Valor Unitario">
        </div>
        <div class="test-field">
          <input type="text" name="valor_total[]" placeholder="Valor Total">
        </div>
    `;

    nuevoGrupo.innerHTML = camposHTML;
    container.appendChild(nuevoGrupo);

    // Ahora sí los nuevos inputs existen y pueden recibir el evento
    nuevoGrupo.querySelectorAll('input[name="valor_total[]"]').forEach(input => {
        input.addEventListener('input', actualizarSumaTotal); 
    });

    actualizarSumaTotal(); // Ejecutar la suma después de agregar celdas
  }

    function eliminarUltimoGrupo() {
      const container = document.getElementById('campos-container');
      const grupos = container.getElementsByClassName('test-description');
      if (grupos.length > 1) {
      container.removeChild(grupos[grupos.length - 1]);
      actualizarSumaTotal(); // Recalcular total después de eliminar
    }
  }

    function sincronizarCotizacion() {
      const valor = document.getElementById('no-cotizacion').value;
      document.getElementById('no-cotizacion-duplicado').value = valor;
    }

    function sincronizarFecha() {
    const valor = document.getElementById('fecha-cotizacion').value;
    document.getElementById('fecha-cotizacion-duplicado').value = valor;
  }

  $(document).ready(function() {
    $('#no-cotizacion').on('input', sincronizarCotizacion);
    $('#fecha-cotizacion').on('input', sincronizarFecha);
  });

  // Para establecer la fecha actual al cargar la página
  document.addEventListener("DOMContentLoaded", function() {
    const hoy = new Date().toISOString().split("T")[0]; // formato "YYYY-MM-DD"
    document.getElementById('fecha-cotizacion').value = hoy;
    document.getElementById('fecha-cotizacion-duplicado').value = hoy;
  });

  // Muestra el inicio de si es acreditado o no acreditado 
  $(document).ready(function() {
    // Mostrar el modal al cargar la página
    $("#modal").show();
  
    // Lógica para las opciones
    $("#btn-acreditado").click(function() {
      $("#onac").show();  // Mostrar imagen ONAC
      $("img[src='../img/sena.png']").hide(); // Ocultar imagen SENA
      $("#modal").hide(); // Ocultar ventana emergente
    });
  
    $("#btn-no-acreditado").click(function() {
      $("#onac").hide();  // Ocultar imagen ONAC
      $("img[src='../img/sena.png']").show(); // Mostrar imagen SENA
      $("#modal").hide(); // Ocultar ventana emergente
    });
  
    $("#btn-volver").click(function() {
      window.location.href = "../admin/index.php";  // Redirigir al inicio
    });
});

  </script>
</head>
<body>
<div id="modal">
    <div id="modal-content">
      <h2>Seleccione una opción</h2>
      <button id="btn-acreditado" class="btn btn-primary">Acreditado</button>
      <button id="btn-no-acreditado" class="btn btn-primary">No acreditado</button>
      <a class='btn-editar' href='../registrosf011/index.php?id=" . $row["id"] . "'>Registros</a>
      <a class="back-btn" href="../admin/index.php">Volver</a>
    </div>
  </div>
  <form method="POST" action="guardar_cotizacion.php">
    <header>
      <div class="left">
        <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
        <h2>REGIONAL DISTRITO CAPITAL</h2>
      </div>
      <div class="center">
        <h1>COTIZACIÓN</h1>
      </div>
      <div class="right">
        <img id="onac" src="../img/onac.png" alt="Imagen 1"> <!-- Imagen ONAC que será controlada -->
        <img src="../img/sena.png" alt="Imagen 2">
      </div>
    </header>
    <script>
$(document).ready(function() {
  $("#modal").show();

  $("#btn-acreditado").click(function() {
    $("#onac").show();
    $("#sena").hide();
    $("#modal").hide();

    // ACTUALIZADO: Usar no_cotizacion
    $("#btn-pdf")
      .attr("href", "../pdf/f011_pdf.php?no_cotizacion=" + $('#no-cotizacion').val())
      .text("Descargar PDF");
  });

  $("#btn-no-acreditado").click(function() {
    $("#onac").hide();
    $("#sena").show();
    $("#modal").hide();

    // ACTUALIZADO: Usar no_cotizacion
    $("#btn-pdf")
      .attr("href", "../pdf/f011_pdf.php?no_cotizacion=" + $('#no-cotizacion').val())
      .text("Descargar PDF");
  });

  // Actualizar enlace cuando cambie el número de cotización
  $('#no-cotizacion').on('input', function() {
    var noCotizacion = $(this).val();
    if (noCotizacion) {
      $("#btn-pdf").attr("href", "../pdf/f011_pdf.php?no_cotizacion=" + noCotizacion);
    }
  });
});
</script>
<div class="info">
      <div class="info-left">
        <label for="no-cotizacion">No. de Cotización: </label>
        <input type="text" id="no-cotizacion" name="no_cotizacion">
        <button type="button" class="btn-search"onclick="buscarCliente()">Buscar</button> 
      </div>
      <div class="info-right">
        <label for="fecha-cotizacion">Fecha de Cotización: </label>
        <input type="date" id="fecha-cotizacion" name="fecha_cotizacion">
      </div>
    </div>
    <div class="customer-data">
      <h2>Datos del Cliente</h2>
      <div class="customer-info">
        <div class="customer-left">
          <label for="nombre-empresa">Nombre de la empresa / cliente:</label>
          <input type="text" id="nombre-empresa" name="nombre_empresa">
          
          <label for="nombre-cliente">Nombre del contacto:</label>
          <input type="text" id="nombre-cliente" name="nombre_cliente">
          
          <label for="direccion">Dirección:</label>
          <input type="text" id="direccion" name="direccion">
          
          <label for="telefono">Teléfono:</label>
          <input type="tel" id="telefono" name="telefono">

        </div>
        <div class="customer-left">
          <label for="nit">NIT:</label>
          <input type="text" id="nit" name="nit">
          
          <label for="ciudad">Ciudad:</label>
          <input type="text" id="ciudad" name="ciudad">
          
          <label for="email">E-mail:</label>
          <input type="email" id="email" name="email">
        </div>
      </div>
    </div>
    <div class="customer-data">
      <h2>DESCRIPCIÓN DE ÍTEM(S) DE ENSAYO</h2>
      <div class="test-description">
        <div class="test-field"><strong>ID Lab</strong></div>
        <div class="test-field"><strong>ID Cliente</strong></div>
        <div class="test-field"><strong>Descripción Ítem de Ensayo</strong></div>
        <div class="test-field"><strong>Ensayo a Realizar</strong></div>
        <div class="test-field"><strong>Acreditado</strong></div>
        <div class="test-field"><strong>Método de Ensayo</strong></div>
        <div class="test-field"><strong>Cantidad Ensayos</strong></div>
        <div class="test-field"><strong>Valor Unitario</strong></div>
        <div class="test-field"><strong>Valor Total</strong></div>
      </div>
      <div id="campos-container">
        <div class="test-description">
          <div class="test-field">
            <input type="text" id="id_lab" name="id_lab[]" placeholder="ID Lab">
          </div>
          <div class="test-field">
            <input type="text" id="id_cliente" name="id_cliente[]" placeholder="ID Cliente">
          </div>
          <div class="test-field">
            <input type="text" id="descripcion_item_ensayo" name="descripcion_item_ensayo[]" placeholder="Descripción Ítem de Ensayo">
          </div>
          <div class="test-field">
            <input type="text" id="ensayo_a_realizar" name="ensayo_a_realizar[]" placeholder="Ensayo a realizar">
          </div>
          <div class="test-field">
            <input type="text" id="acreditado" name="acreditado[]" placeholder="Acreditado">
          </div>
          <div class="test-field">
            <input type="text" id="metodo_de_ensayo" name="metodo_de_ensayo[]" placeholder="Método de ensayo">
          </div>
          <div class="test-field">
            <input type="text" id="cantidad_ensayos" name="cantidad_ensayos[]" placeholder="Cantidad Ensayos">
          </div>
          <div class="test-field">
            <input type="text" id="valor_unitario" name="valor_unitario[]" placeholder="Valor Unitario">
          </div>
          <div class="test-field">
            <input type="text" name="valor_total[]" placeholder="Valor Total" oninput="actualizarSumaTotal()">
          </div>
        </div>
      </div>
      <div class="total-container">
        <label for="suma_total">Suma Total:</label>
        <input type="text" name="suma_total" id="suma_total" readonly placeholder="Suma Total">
      </div>
      <div class="button-container">
        <button type="button" class="btn-buttonAg"onclick="agregarCampos()">Agregar Celdas</button>
        <button type="button" class="btn-buttonDelete"onclick="eliminarUltimoGrupo()">Eliminar Celdas</button>
      </div>
    </div>
    <div class="info">
      <div class="info-left">
        <label for="no-cotizacion-duplicado">No. de Cotización: </label>
        <input type="text" id="no-cotizacion-duplicado" name="no_cotizacion_duplicado" readonly>
      </div>
      <div class="info-right">
        <label for="fecha-cotizacion-duplicado">Fecha de Cotización: </label>
        <input type="date" id="fecha-cotizacion-duplicado" name="fecha_cotizacion_duplicado" readonly>
      </div>
    </div>
      <!-- OBSERVACIONES GENERALES - SIEMPRE TEMPLATE ACTUAL -->
<div class="observaciones-section" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
    <div class="condiciones-comerciales customer-data" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>condiciones comerciales</h2>
        <div>
            <a href="editar_condiciones.php" 
               class="btn-edit-template" 
               style="background: #28a745; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">
                Editar Template Global
            </a>
        </div>
    </div>
    
    <!-- Un solo textarea editable que SIEMPRE inicia con el template actual -->
    <div class="observaciones-editor-section">
        <textarea 
            name="condiciones_comerciales" 
            id="observaciones_editor"
            style="width: 100%; min-height: 250px; padding: 15px; border: 2px solid #ced4da; border-radius: 5px; font-family: inherit; font-size: 14px; line-height: 1.5; resize: vertical; box-sizing: border-box;"
            placeholder="Observaciones basadas en el template global. Puede editarlas para esta cotización específica..."
        ><?php 
        // SIEMPRE mostrar el template actual (nunca observaciones_generales guardadas)
        echo htmlspecialchars($observaciones_template);
        ?></textarea>
        
        <div style="margin-top: 10px; font-size: 12px; color: #666;">
            <strong>Nota:</strong> Estas observaciones se basan en el template global actual. Las modificaciones que haga se guardarán específicamente para esta cotización.
        </div>
    </div>
</div>

    <div class="observaciones observaciones-cliente">
      <h2>Observaciones del cliente</h2>
      <div>
        <label for="observaciones-cliente">Observaciones:</label>
        <input type="text" id="observaciones-cliente" name="observaciones_cliente">
      </div>
    </div>
    <div class="observaciones observaciones-laboratorio">
      <h2>Observaciones del Laboratorio</h2>
      <div>
        <label for="observaciones-laboratorio">Observaciones:</label>
        <input type="text" id="observaciones-laboratorio" name="observaciones_laboratorio">
      </div>
    </div>
    <!-- AUTORIZACIÓN EDITABLE -->
<div class="autorizacion-section" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
    <div class="autorizacion-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Autorización del Informe</h2>
        <div>
            <a href="editar_autorizacion.php" 
               class="btn-edit-auth" 
               style="background: #28a745; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">
                Editar
            </a>
        </div>
    </div>
    <?php
    $nombre_mostrar = obtenerValor('nombre_autoriza', $datos_registro, '') ?: $nombre_autoriza_reciente ?: 'Adirana Herrera';
    $cargo_mostrar = obtenerValor('cargo_autoriza', $datos_registro, '') ?: $cargo_autoriza_reciente ?: 'Asistente Laboratorio';
    ?>
    <p>Cordialmente</p>
      <h3><?php echo htmlspecialchars($nombre_mostrar); ?></h3>
      <p><?php echo htmlspecialchars($cargo_mostrar); ?></p>
      <p>Avenida 30 No. 17B-25 Sur Bogota D.C</p>
      <h3>correo:laboratoriocme@sena.edu.co</h3>
    <hr>
    <input type="hidden" name="nombre_autoriza" value="<?php echo htmlspecialchars($nombre_mostrar); ?>">
    <input type="hidden" name="cargo_autoriza" value="<?php echo htmlspecialchars($cargo_mostrar); ?>">
    <div class="autorizacion-disposicion">
    <h2>Autorización de Disposición de ÍTEMS</h2>
    <p>
        ¿Autoriza la eliminación de ítem(s) ensayado(s), antes de los 30 días descritos en la condición 20?
        <span class="radio-options">
            <label for="si">Sí</label>
            <input type="radio" id="si" name="respuesta" value="si" required>
            <label for="no">No</label>
            <input type="radio" id="no" name="respuesta" value="no" required>
        </span>
    </p>
    </div>
    <div class="aprobacion-cotizacion">
      <h2>Aprobación de la Cotización por Parte del Cliente</h2>
      <p>Si usted está de acuerdo con la presente cotización, por favor deje constancia de su aprobación diligenciando los datos y firma de quien la aprueba, generando con esto el contrato entre las partes. Posteriormente envíela al correo laboratoriocme@sena.edu.co o entréguela personalmente a la asistente de los laboratorios del CENTRO DE MATERIALES Y ENSAYOS:</p>
      <br><br>
      <div class="formulario-cotizacion">
    <div>
        <label for="firma">FIRMA:</label>
        <br><br>
    </div>
    <div>
        <label for="nombre_coti">NOMBRE:</label>
        <br><br>
    </div>
    <div>
        <label for="cargo_coti">CARGO:</label>
        <br><br>
    </div>
    <div>
        <label for="fecha_coti">FECHA:</label>
        <br><br>
    </div>
</div>
    <div class="button-finish">
    <button type="submit" class="btn-finish">Registrar</button> 
    <a class="finish-btn" href="../admin/index.php">Volver</a>
      </div>
    <script>
// VARIABLES GLOBALES PARA TEMPLATE
const templateObservaciones = <?php echo json_encode($observaciones_template ?? ''); ?>;

function autoResize() {
    const textarea = document.getElementById('observaciones_editor');
    if (textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = Math.max(250, textarea.scrollHeight) + 'px';
    }
}

// Auto-resize al escribir
document.getElementById('observaciones_editor').addEventListener('input', autoResize);

// Auto-resize al cargar
window.addEventListener('load', autoResize);

// Actualizar automáticamente cuando se vuelve del editor de template
window.addEventListener('focus', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('updated_template') === '1') {
        // Si se actualizó el template global, recargar para mostrar el nuevo template
        location.reload();
    }
});

// Confirmar antes de salir si hay cambios sin guardar
let formChanged = false;
let originalObservaciones = document.getElementById('observaciones_editor').value;

document.getElementById('form').addEventListener('change', function(e) {
    formChanged = true;
});

document.getElementById('observaciones_editor').addEventListener('input', function() {
    formChanged = this.value !== originalObservaciones;
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '¿Estás seguro de que quieres salir? Los cambios no guardados se perderán.';
    }
});

// Resetear flag al enviar formulario
document.getElementById('form').addEventListener('submit', function() {
    formChanged = false;
    originalObservaciones = document.getElementById('observaciones_editor').value;
    
});
  $(document).ready(function () {
    // Interceptar el envío del formulario
    $('form').on('submit', function (e) {
      e.preventDefault();  // Prevenir la redirección
      var formData = $(this).serialize();  // Serializar los datos del formulario

      $.ajax({
        url: 'guardar_cotizacion.php',
        type: 'POST',
        data: formData,
        success: function (response) {
          // Mostrar ventana emergente de confirmación
          alert('Cotización guardada con éxito.');

          // Recargar la página después de la confirmación
          location.reload();
        },
        error: function () {
          alert('Hubo un error al guardar la cotización. Inténtalo nuevamente.');
        }
      });
    });
  });
</script>
<script>
function actualizarSumaTotal() {
    let total = 0;
    const valores = document.querySelectorAll('input[name="valor_total[]"]');

    valores.forEach(input => {
        if (!input || input.value.trim() === "") {
            return;
        }
        
        const rawValue = input.value.trim().replace(/,/g, '');
        const valor = parseFloat(rawValue);
        if (!isNaN(valor)) {
            total += valor;
        }
    });
    
    // Mostrar la suma total
    document.getElementById('suma_total').value = total.toFixed(0);
}
</script>
  </form>  
</body>
</html>
