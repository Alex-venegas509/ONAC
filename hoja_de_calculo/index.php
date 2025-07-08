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

function obtenerDatosEncabezado($conn) {
    $sql = "SELECT version, vigencia FROM hoja_de_ruta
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

    return [
        'codigo' => 'F-065',
        'version' => '',
        'pagina' => '1 de 1',
        'vigencia' => '0000-00-00'
    ];
}

$datosEncabezado = obtenerDatosEncabezado($conn);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">  
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="..\View\styles\css\hoja_de_calculo_index.css?v=<?= $version ?>">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<script>
function buscarCliente() {
    var idLabInput = document.getElementById('id_lab');
    
    if (!idLabInput) {
        console.error("No se encontró el elemento con ID 'id_lab'");
        alert("Error: Campo ID LAB no encontrado");
        return;
    }
    
    var idLab = idLabInput.value.trim();
    
    if (!idLab) {
        alert("Por favor ingrese un ID LAB para buscar");
        return;
    }
    
    console.log("ID LAB capturado:", idLab);
    
    $.ajax({
        url: 'buscar_datos_lab.php',
        type: 'POST',
        data: { id_lab: idLab },
        dataType: 'json',
        beforeSend: function() {
            // Opcional: mostrar indicador de carga
            console.log("Buscando datos...");
        },
        success: function(data) {
            console.log("Datos recibidos:", data);
            
            if (data.error) {
                alert("Error: " + data.error);
            } else if (data.message) {
                alert(data.message);
            } else if (data && Object.keys(data).length > 0) {
                // Llenar los campos con los datos recibidos
                $('#cotizacion').val(data.cotizacion || '');
                $('#id_cliente').val(data.id_cliente || '');
                $('#descripcion_item_ensayo').val(data.descripcion_item_ensayo || '');
                $('#ensayo_a_realizar').val(data.ensayo_a_realizar || '');
                $('#metodo_de_ensayo').val(data.metodo_de_ensayo || '');
                $('#fecha_recepcion_item').val(data.fecha_recepcion_item || '');
                $('#fecha_entrega_resultados').val(data.fecha_entrega_resultados || '');
                $('#observaciones_laboratorio').val(data.observaciones_laboratorio || '');
                $('#observaciones_cliente').val(data.observaciones_cliente || '');
                
                console.log("Campos llenados exitosamente");
            } else {
                console.log("No se encontraron datos");
                alert("No se encontraron datos para el ID LAB: " + idLab);
            }
        },
        error: function(xhr, status, error) {
            console.error("Error en AJAX:", status, error);
            console.log("Respuesta completa:", xhr.responseText);
            alert("Error en la búsqueda de datos. Por favor intente nuevamente.");
        }
    });
}

function buscarCliente2(buttonElement) {
    var row = buttonElement.closest('.fila-ensayo'); // ¡CORREGIDO AQUÍ!

    if (!row) {
        console.error("Error: No se pudo encontrar la fila correspondiente.");
        alert("Hubo un problema con la estructura del formulario.");
        return;
    }

    var idLabInput = row.querySelector('.id_lab'); // Busca dentro de esa fila
    if (!idLabInput) {
        console.error("No se encontró el campo ID LAB en la misma fila.");
        alert("Error: Campo ID LAB no encontrado.");
        return;
    }

    var idLab = idLabInput.value.trim();
    if (!idLab) {
        alert("Por favor ingrese un ID LAB para buscar.");
        return;
    }

    console.log("ID LAB capturado:", idLab);

    $.ajax({
        url: 'buscar_datos_lab.php',
        type: 'POST',
        data: { id_lab: idLab },
        dataType: 'json',
        success: function(data) {
            if (data && Object.keys(data).length > 0) {
                // Llenar los campos encontrados en esta fila
                row.querySelector('[name="id_cliente[]"]').value = data.id_cliente || '';
                row.querySelector('[name="descripcion_item_ensayo[]"]').value = data.descripcion_item_ensayo || '';
                row.querySelector('[name="ensayo_a_realizar[]"]').value = data.ensayo_a_realizar || '';
                row.querySelector('[name="metodo_de_ensayo[]"]').value = data.metodo_de_ensayo || '';
                row.querySelector('[name="fecha_recepcion_item[]"]').value = data.fecha_recepcion_item || '';
                row.querySelector('[name="fecha_entrega_resultados[]"]').value = data.fecha_entrega_resultados || '';
                console.log("Campos llenados correctamente.");
            } else {
                alert("No se encontraron datos para el ID LAB: " + idLab);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("Error al buscar datos del laboratorio.");
        }
    });
}

function agregarCampos() {
  const contenedor = document.getElementById('campos-body');
  const nuevaFila = document.createElement('div');
  nuevaFila.classList.add('fila-ensayo');

  nuevaFila.innerHTML = `
    <div class="contenedor-ensayos">
    <div class="fila-ensayo">
        <div class="campo-ensayo">
            <div class="titulo-campo">No. de ítem</div>
            <input type="text" name="no_item[]" required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">ID Cliente</div>
            <input type="text" id="id_cliente" name="id_cliente[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Verificación F-011</div>
            <input type="text" name="verificacion_f011_cotizacion[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de verificación</div>
            <input type="date" name="fecha_verificacion[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Descripción del ítem</div>
            <input type="text" id="descripcion_item_ensayo" name="descripcion_item_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Ensayo a realizar</div>
            <input type="text" id="ensayo_a_realizar" name="ensayo_a_realizar[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Método de ensayo</div>
            <input type="text" id="metodo_de_ensayo" name="metodo_de_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Cant. de ensayos</div>
            <input type="text" name="cantidad_ensayos[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">ID Lab</div>
            <div class="search-container">
                <input type="text" class="search-input id_lab" id="id_lab" name="id_lab[]">
                <button type="button" class="Search" onclick="buscarCliente2(this)">Buscar</button> 
            </div>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha recepción ítem</div>
            <input type="date" id="fecha_recepcion_item" name="fecha_recepcion_item[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha entrega resultados</div>
            <input type="date" id="fecha_entrega_resultados" name="fecha_entrega_resultados[]"required>
        </div>
    </div>
</div>
  `;

  contenedor.appendChild(nuevaFila);
}

function eliminarUltimoGrupo() {
  const contenedor = document.getElementById('campos-body');
  
  // Verificar que el contenedor existe
  if (!contenedor) {
    console.error("No se encontró el elemento con ID 'campos-body'");
    return;
  }
  
  // Buscar todos los divs que tienen la clase 'fila-ensayo' como hijos directos
  const filasDirectas = [];
  for (let i = 0; i < contenedor.children.length; i++) {
    const hijo = contenedor.children[i];
    if (hijo.classList && hijo.classList.contains('fila-ensayo')) {
      filasDirectas.push(hijo);
    }
  }
  
  // Si hay filas directas agregadas (además del contenedor original), eliminar la última
  if (filasDirectas.length > 0) {
    const ultimaFilaDirecta = filasDirectas[filasDirectas.length - 1];
    ultimaFilaDirecta.remove();
  } else {
    alert("No se puede eliminar la última fila.");
  }
}

function agregar() {
    const tableBody = document.getElementById('campos-body2');
    const nuevaFila = document.createElement('div');
    nuevaFila.classList.add('fila-ensayo');

    nuevaFila.innerHTML = `
        <div class="contenedor-ensayos2">
            <div class="fila-ensayo">
                <div class="campo-ensayo">
                    <div class="titulo-campo">No. ítem</div>
                    <input type="text" name="no_item_2[]" required>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Laboratorio al que ingresa ítems</div>
                    <input type="text" name="laboratorio_ingresa_items[]" required>
                </div>        
                <div class="campo-ensayo">
                    <div class="titulo-campo">Fecha entrega Ítems al analista</div>
                    <input type="date" name="fecha_entrega_items_analista[]" required>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Hora entrega Ítem(s)</div>
                    <input type="time" name="hora_entrega_items[]" required>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Nombre del analista quien recibe ítem(s) para ensayo</div>
                    <select id="nombre_analista_recibe_items" name="nombre_analista_recibe_items[]" required>
                        <option value="">Seleccione un analista</option>
                        <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                        <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                        <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                        <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                        <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
                    </select>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Firma del analista quien recibe Ítems</div>
                    <input>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Fecha de ejecución del ensayo</div>
                    <input type="date" name="fecha_ejecucion_ensayo[]" required>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Fecha de entrega ítem(s)</div>
                    <input type="date" name="fecha_entrega_items_ensayo[]" required>
                </div>
                <div class="campo-ensayo">
                    <div class="titulo-campo">Firma quien recibe Ítem(s) ensayados</div>
                    <input>
                </div> 
            </div>
        </div>
    `;

    tableBody.appendChild(nuevaFila);
}

function eliminarUltimoGrupo2() {
  const contenedor = document.getElementById('campos-body2');
  
  // Verificar que el contenedor existe
  if (!contenedor) {
    console.error("No se encontró el elemento con ID 'campos-body'");
    return;
  }
  
  // Buscar todos los divs que tienen la clase 'fila-ensayo' como hijos directos
  const filasDirectas = [];
  for (let i = 0; i < contenedor.children.length; i++) {
    const hijo = contenedor.children[i];
    if (hijo.classList && hijo.classList.contains('fila-ensayo')) {
      filasDirectas.push(hijo);
    }
  }
  
  // Si hay filas directas agregadas (además del contenedor original), eliminar la última
  if (filasDirectas.length > 0) {
    const ultimaFilaDirecta = filasDirectas[filasDirectas.length - 1];
    ultimaFilaDirecta.remove();
  } else {
    alert("No se puede eliminar la última fila.");
  }
}

function mostrarDatosFormulario() {
    const form = document.getElementById('tu-formulario-id'); // Cambia por el ID real de tu formulario
    const formData = new FormData(form);
    
    console.log('=== DATOS DEL FORMULARIO ===');
    for (let [key, value] of formData.entries()) {
        console.log(key + ': ' + value);
    }
    
    // Mostrar arrays específicamente
    const arrays = [' cotizacion, no_item, no_item_2, id_cliente, verificacion_f011_cotizacion, fecha_verificacion, descripcion_item_ensayo, ensayo_a_realizar, Metodo_de_ensayo, cantidad_ensayos, id_lab, fecha_recepcion_item, laboratorio_ingresa_items, entrega_de_resultados, fecha_entrega_items_analista, hora_entrega_items, nombre_analista_recibe_items, fecha_ejecucion_ensayo, fecha_entrega_items_ensayo, observaciones_laboratorio, observaciones_cliente'];
    
    arrays.forEach(arrayName => {
        const values = formData.getAll(arrayName + '[]');
        if (values.length > 0) {
            console.log(`${arrayName}[]: `, values);
        }
    });
}

$(document).ready(function() {
    $('#formulario').on('submit', function(e) {
        e.preventDefault(); // Evita recarga

        $.ajax({
            type: 'POST',
            url: 'guardar.php',
            data: $(this).serialize(),
            beforeSend: function() {
                mostrarToast('Guardando...', 'warning');
            },
            success: function(response) {
                console.log("Respuesta del servidor:", response);

                if (response.trim() === 'success') {
                    mostrarToast('¡Registro exitoso!', 'success');

                    setTimeout(function() {
                        $('#formulario')[0].reset();
                    }, 500); // Pequeña pausa antes de limpiar
                } else {
                    mostrarToast('Error: ' + response, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX:", status, error);
                mostrarToast('Ocurrió un error al registrar. Intenta nuevamente.', 'error');
            }
        });
    });
});

function mostrarToast(mensaje, tipo = 'success') {
    const toast = document.getElementById('toast');
    toast.className = `show ${tipo}`;
    toast.innerText = mensaje;

    setTimeout(() => {
        toast.className = toast.className.replace(`show ${tipo}`, '');
    }, 4000);
}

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

</head>
<body>
<header>
    <div class="left">
       <img src="../img/sena.png" alt="Imagen 2">
    </div>
    <div class="center2">
    <h2>CENTRO DE MATERIALES Y ENSAYOS</h2>
        <h2>REGIONAL DISTRITO CAPITAL</h2>
    <div class="center">
        <h1><strong>HOJA DE RUTA</strong></h1>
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
<div id="toast"></div>
<form id="formulario" method="POST">
    <div class="table-container"> 
        <table> 
            <thead> 
                <div class="campo-cotizacion">
                    <label for="cotizacion" class="etiqueta-cotizacion">No. Cotización:</label>
                    <input type="text" name="cotizacion" id="cotizacion" required class="input-cotizacion">
                </div>
                <tbody id="campos-body">
                <div class="contenedor-ensayos">
    <h3 class="titulo-seccion">INFORMACIÓN ÍTEM DE ENSAYO</h3>
    <div class="fila-ensayo">
        <div class="campo-ensayo">
            <div class="titulo-campo">No. ítem</div>
            <input type="text" name="no_item[]" required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">ID Cliente</div>
            <input type="text" id="id_cliente" name="id_cliente[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Verificación F-011</div>
            <input type="text" name="verificacion_f011_cotizacion[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de verificación</div>
            <input type="date" name="fecha_verificacion[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Descripción del ítem</div>
            <input type="text" id="descripcion_item_ensayo" name="descripcion_item_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Ensayo a realizar</div>
            <input type="text" id="ensayo_a_realizar" name="ensayo_a_realizar[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Método de ensayo</div>
            <input type="text" id="metodo_de_ensayo" name="metodo_de_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Cant. de ensayos</div>
            <input type="text" name="cantidad_ensayos[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">ID Lab</div>
            <div class="search-container">
                <input type="text" class="search-input id_lab" id="id_lab" name="id_lab[]">
                <button type="button" class="Search" onclick="buscarCliente()">Buscar</button> 
            </div>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha recepción ítem</div>
            <input type="date" id="fecha_recepcion_item" name="fecha_recepcion_item[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha entrega resultados</div>
            <input type="date" id="fecha_entrega_resultados" name="fecha_entrega_resultados[]"required>
        </div>
    </div>
</div>
            </tbody> 
        </table> 
        <div class="button-container"> 
            <button class="buttonDelete"type="button" onclick="agregarCampos()">Agregar Celdas</button> 
            <button class="buttonAg"type="button" onclick="eliminarUltimoGrupo()">Eliminar Celdas</button> 
        </div>
        <table>
            <thead>
                <tbody id="campos-body2">
                    <div class="contenedor-ensayos2">
                <div class="fila-ensayo">
        <div class="campo-ensayo">
            <div class="titulo-campo">No. ítem</div>
            <input type="text" name="no_item_2[]" required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Laboratorio al que ingresa ítems</div>
            <input type="text" name="laboratorio_ingresa_items[]"required>
        </div>        
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha entrega Ítems al analista</div>
            <input type="date" name="fecha_entrega_items_analista[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Hora entrega Ítem(s)</div>
            <input type="time" name="hora_entrega_items[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Nombre del analista quien recibe ítem(s) para ensayo</div>
            <select id="nombre_analista_recibe_items" name="nombre_analista_recibe_items[]" required>
                <option value="">Seleccione un analista</option>
                <option value="Carlos Hernando Montañez Beltrán">Carlos Hernando Montañez Beltrán</option>
                <option value="Jhon Mauricio Cuellar Cardenas">Jhon Mauricio Cuellar Cardenas</option>
                <option value="Cristian Raul Peña Velandia">Cristian Raul Peña Velandia</option>
                <option value="Maria Isabel Arévalo Ramírez">Maria Isabel Arévalo Ramírez</option>
                <option value="Oscar Fabian Mayorga Rodríguez">Oscar Fabian Mayorga Rodríguez</option>
        </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Firma del analista quien recibe Ítems</div>
            <input>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de ejecución del ensayo</div>
            <input type="date" name="fecha_ejecucion_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de entrega ítem(s)</div>
            <input type="date" name="fecha_entrega_items_ensayo[]"required>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Firma quien recibe Ítem(s) ensayados</div>
            <input>
        </div> 
            </thead>  
            </tbody> 
        </table> 
        <div class="button-container"> 
            <button class="buttonDelete"type="button" onclick="agregar()">Agregar Celdas</button> 
            <button class="buttonAg"type="button" onclick="eliminarUltimoGrupo2()">Eliminar Celdas</button> 
        </div>
    </div>
    <div class="contenedor-ensayos3">
    <div class="observaciones observaciones-cliente">
      <h2><strong>Observaciones del cliente</strong></h2>
      <div>
        <label for="observaciones-cliente"></label>
        <input type="text" id="observaciones_cliente" name="observaciones_cliente">
      </div>
    </div>
    </div>
    <div class="contenedor-ensayos4">
    <div class="observaciones observaciones-laboratorio">
      <h2><strong>Observaciones del Laboratorio</strong></h2>
      <div>
        <label for="observaciones-laboratorio"></label>
        <input type="text" id="observaciones_laboratorio" name="observaciones_laboratorio">
      </div>
      </div>
      </div> 
    <div class="button-container2"> 
        <button  type="submit" class="btn-register">Registrar</button>
        <a class='btn-registros' href='../resultados_hoja_ruta/index.php?id=" . $row["id"] . "'>Registros</a>
        <a class="back-btn" href="../admin/index.php">Volver</a> 
    </div> 
</form>

<?php
if (!empty($error)) {
    echo "<div class='notification error'>$error</div>";
}
if (!empty($success)) {
    echo "<div class='notification success'>$success</div>";
}
?>
</body>
</html>

