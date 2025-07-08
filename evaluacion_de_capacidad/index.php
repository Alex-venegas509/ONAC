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
    $sql = "SELECT version, vigencia FROM evaluacion_capacidad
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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rows = [];
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'cell-') === 0) {
            
            $parts = explode('-', $key);
            $rowIndex = $parts[1];
            $columnIndex = $parts[2];

          
            if (!isset($rows[$rowIndex])) {
                $rows[$rowIndex] = [];
            }

            $rows[$rowIndex][$columnIndex] = $conn->real_escape_string($value);
        }
    }

    $success = true; // Flag para verificar si todo se guardó correctamente

    foreach ($rows as $row) {
        $fechaIngreso = $row[0] ?? '';
        $equipos = $row[1] ?? '';
        $metodoEnsayo = $row[2] ?? '';
        $personal = $row[3] ?? '';
        $condicionesAmbientales = $row[4] ?? '';
        $materialesRequeridos = $row[5] ?? '';
        $idLab = $row[6] ?? '';
        $ensayo = $row[7] ?? '';
        $numero_ensayos = $row[8] ?? '';
        $tiempo_ejecucion = $row[9] ?? '';
        $ensayos_pendientes = $row[10] ?? '';
        $fecha_entrega_analista = $row[11] ?? '';
        $fecha_entrega_cliente = $row[12] ?? '';
        $estado = $row[13] ?? '';

       
        if (!$ensayo && $idLab) {
            $sqlEnsayo = "SELECT ensayo_a_realizar FROM ensayo_cotizacion WHERE id_lab = ?";
            $stmt = $conn->prepare($sqlEnsayo);
            $stmt->bind_param('s', $idLab);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            $ensayo = $data['ensayo_a_realizar'] ?? '';
            $stmt->close();
        }

       
        if (!$tiempo_ejecucion && $idLab) {
            $sqlTiempo = "SELECT tiempo_requerido_horas FROM tipo_ensayos WHERE id_lab = ?";
            $stmt = $conn->prepare($sqlTiempo);
            $stmt->bind_param('s', $idLab);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                $tiempo_ejecucion = $data['tiempo_requerido_horas'] ?? '';
            } else {
                echo "Error en la consulta de tiempo requerido: " . $conn->error;
            }
            $stmt->close();
        }

      
        $sql = "INSERT INTO evaluacion_capacidad (
                    fecha_ingreso, equipos, metodo_ensayo, personal, condiciones_ambientales,
                    materiales_requeridos, id_lab, ensayo, numero_ensayos, tiempo_ejecucion,
                    ensayos_pendientes, fecha_entrega_analista, fecha_entrega_cliente, estado
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssssssisssss', $fechaIngreso, $equipos, $metodoEnsayo, $personal, $condicionesAmbientales, $materialesRequeridos, $idLab, $ensayo, $numero_ensayos, $tiempo_ejecucion, $ensayos_pendientes, $fecha_entrega_analista, $fecha_entrega_cliente, $estado);

        if (!$stmt->execute()) {
            echo "Error al insertar datos: " . $stmt->error;
        }
        $stmt->close();
    }

    $conn->close();

    // REDIRECCIÓN DESPUÉS DE GUARDAR EXITOSAMENTE
    if ($success) {
        // Redirigir a la misma página con un parámetro GET
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    }
}

// MOSTRAR MENSAJE DE ÉXITO SI VIENE DE REDIRECCIÓN
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $mensaje_exito = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<title>Evaluacion de capacidad</title>
<link rel="stylesheet" href="..\View\styles\css\evaluacion_capacidad_index.css?v=<?= $version ?>">
<script>

document.addEventListener('DOMContentLoaded', function() {
  const modalHtml = `
    <div id="modal" class="modal-overlay">
      <div class="modal-container">
        <div class="modal-header">
          <h2><strong>Seleccione el laboratorio</strong></h2>
        </div>
        <div class="modal-body">
          <form id="modalForm">
            <div class="radio-group">
              <label class="radio-item">
                <input type="radio" name="lab" value="Laboratorio Espectrometría">
                <span class="radio-text">Laboratorio Espectrometría</span>
              </label>
              <label class="radio-item">
                <input type="radio" name="lab" value="Ensayos Mecánicos">
                <span class="radio-text">Ensayos Mecánicos</span>
              </label>
              <label class="radio-item">
                <input type="radio" name="lab" value="Laboratorio Metalografía">
                <span class="radio-text">Laboratorio Metalografía</span>
              </label>
              <label class="radio-item">
                <input type="radio" name="lab" value="Laboratorio Polímeros">
                <span class="radio-text">Laboratorio Polímeros</span>
              </label>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-modal btn-primary" onclick="confirmSelection()">
            Confirmar selección
          </button>
          <a href="../admin/index.php" class="btn-modal btn-secondary">
            Volver
          </a>
        </div>
      </div>
    </div>
  `;
  document.body.insertAdjacentHTML('beforeend', modalHtml);
});

function confirmSelection() {
  const selectedLab = document.querySelector('input[name="lab"]:checked');
  if (selectedLab) {
    const labNumber = selectedLab.value.split(' ')[1];  
    document.getElementById('selectedLab').innerText = `Estás en el laboratorio ${labNumber}`;
    document.getElementById('selectedLab').style.color = 'black';  
    document.getElementById('modal').remove();
  } else {
    alert('Por favor seleccione un laboratorio.');
  }
}

function goBack() {
  window.location.href = 'http://localhost/ONAC/ONAC/admin/index.php'; 
}


async function buscarEnsayo(inputElement) {
  const idLab = inputElement.value;
  
  try {
    const response = await fetch('buscar_ensayo.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({ id_lab: idLab })
    });
    
    if (!response.ok) throw new Error('Network response was not ok');
    const data = await response.json();
    
    // Usar selectores directos con nombres específicos
    const ensayoInput = document.querySelector('input[name="cell-1-7"]'); // Ajusta el nombre
    if (ensayoInput) {
      ensayoInput.value = data.ensayo_a_realizar || 'No encontrado';
      await buscarTiempoRequerido();
    }
    
  } catch (error) {
    console.error('Error fetching ensayo:', error);
    const ensayoInput = document.querySelector('input[name="cell-1-7"]');
    if (ensayoInput) {
      ensayoInput.value = 'Error al buscar';
    }
  }
}

async function buscarTiempoRequerido() {
  const ensayoInput = document.querySelector('input[name="cell-1-7"]'); // Ajusta el nombre
  const tiempoInput = document.querySelector('input[name="cell-1-9"]'); // Ajusta el nombre
  
  if (!ensayoInput || !tiempoInput) {
    console.error('No se encontraron los inputs necesarios');
    return;
  }
  
  const ensayo = ensayoInput.value;
  
  try {
    const response = await fetch('tiempo_requerido.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({ ensayo: ensayo })
    });
    
    if (!response.ok) throw new Error('Network response was not ok');
    const data = await response.json();
    
    tiempoInput.value = data.tiempo_requerido_horas || 'No encontrado';
    
  } catch (error) {
    console.error('Error fetching tiempo requerido:', error);
    tiempoInput.value = 'Error al buscar';
  }
}

async function buscarEnsayo2(inputElement) {  
  const row = inputElement.closest('.fila-ensayo');  
  const idLab = inputElement.value.trim();
  
  if (!idLab) {
    return;
  }

  try {
    const response = await fetch('buscar_ensayo.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({ id_lab: idLab })
    });

    if (!response.ok) throw new Error('Network response was not ok');

    const data = await response.json();
    
    // IMPORTANTE: Solo buscar en la fila actual, no en toda la página
    const ensayoInput = row?.querySelector('input[name$="-7"]');

    if (ensayoInput) {
      ensayoInput.value = data.ensayo_a_realizar || 'No encontrado';

      // Llama la función para buscar tiempo desde la misma fila
      await buscarTiempoRequeridoDesdeFila(row);
    }

  } catch (error) {
    const ensayoInput = row?.querySelector('input[name$="-7"]');
    if (ensayoInput) ensayoInput.value = 'Error al buscar';
  }
}

async function buscarTiempoRequeridoDesdeFila(row) {
  const ensayoInput = row?.querySelector('input[name$="-7"]');
  const tiempoInput = row?.querySelector('input[name$="-9"]');

  if (!ensayoInput || !tiempoInput) {
    console.error('No se encontraron los inputs necesarios para tiempo');
    return;
  }

  const ensayo = ensayoInput.value;

  try {
    const response = await fetch('tiempo_requerido.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({ ensayo: ensayo })
    });

    if (!response.ok) throw new Error('Network response was not ok');

    const data = await response.json();
    tiempoInput.value = data.tiempo_requerido_horas || 'No encontrado';

  } catch (error) {
    console.error('Error fetching tiempo requerido:', error);
    tiempoInput.value = 'Error al buscar';
  }
}

function agregar() {
    const tableBody = document.getElementById('campos-body');
    const rowCount = tableBody.querySelectorAll('.fila-ensayo').length + 1;
    const nuevaFila = document.createElement('div');

    nuevaFila.innerHTML = `
    <div class="contenedor-ensayos">
      <div class="fila-ensayo">
         <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de ingreso</div>
            <input type="date" name="cell-${rowCount}-0">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Equipos</div>
            <select name="cell-${rowCount}-1">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Método de ensayo</div>
            <select name="cell-${rowCount}-2">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Personal</div>
           <select name="cell-${rowCount}-3">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Condiciones ambientales</div>
            <select name="cell-${rowCount}-4">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Materiales requeridos</div>
            <select name="cell-${rowCount}-5">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
  <div class="titulo-campo">ID Lab</div>
  <div class="search-container">
    <input type="text" name="cell-${rowCount}-6" id="id-lab-input" onchange="buscarEnsayo2(this)">
    <button type="button" class="Search" onclick="buscarEnsayo2(document.getElementById('id-lab-input'))">Buscar</button>
  </div>
</div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Ensayo</div>
            <input type="text" name="cell-${rowCount}-7">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Número de ensayos</div>
            <input type="text" name="cell-${rowCount}-8">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Tiempo requerido para la ejecución del ítem (horas)</div>
            <input type="text" name="cell-${rowCount}-9">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">No. de ensayos previos pendientes por ejecución</div>
            <input type="text" name="cell-${rowCount}-10">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha pactada de entrega de resultados - analista</div>
            <input type="date" name="cell-${rowCount}-11">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha pactada entrega de resultados - cliente</div>
            <input type="date" name="cell-${rowCount}-12">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Estado</div>
            <select name="cell-${rowCount}-13" class="estado" onchange="updateSelectColor(this)">
                <option value="entregado_analista">Entregado analista</option>
                <option value="ensayo_ejecutado">Ensayo ejecutado</option>
                <option value="informe_emitido">Informe emitido</option>
                <option value="informe_entregado">Informe entregado</option>
              </select>
        </div>
</div>
  `;

    tableBody.appendChild(nuevaFila);

    const nuevosSelects = nuevaFila.querySelectorAll('.estado');
    nuevosSelects.forEach(select => updateSelectColor(select));
}

function eliminarUltimoGrupo() {
  const contenedor = document.getElementById('campos-body');

  if (!contenedor) {
    console.error("No se encontró el elemento con ID 'campos-body'");
    return;
  }

  // Buscar todos los contenedores de ensayos
  const contenedoresEnsayos = contenedor.querySelectorAll('.contenedor-ensayos');

  if (contenedoresEnsayos.length === 0) return;

  // Tomamos el último contenedor
  const ultimoContenedor = contenedoresEnsayos[contenedoresEnsayos.length - 1];

  // Dentro de ese contenedor buscamos filas
  const filas = ultimoContenedor.querySelectorAll('.fila-ensayo');

  if (filas.length > 1) {
    // Eliminar solo la última fila
    filas[filas.length - 1].remove();
  } else if (filas.length === 1) {
    // Si solo queda una fila, eliminamos el contenedor completo
    ultimoContenedor.remove();
  } else {
    alert("No se puede eliminar la última fila.");
  }
}

function updateSelectColor(selectElement) {
  const colorMap = {
    'entregado_analista': { bg: '#39a900', text: '#ffffff' }, 
    'ensayo_ejecutado': { bg: '#00304D', text: '#ffffff' }, 
    'informe_emitido': { bg: '#F8F8F8', text: '#000000' }, 
    'informe_entregado': { bg: '#FF0000', text: '#ffffff' } 
  };

  const selected = colorMap[selectElement.value];
  if (selected) {
    selectElement.style.backgroundColor = selected.bg;
    selectElement.style.color = selected.text;
  } else {
    selectElement.style.backgroundColor = '#ffffff';
    selectElement.style.color = '#000000';
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const estados = document.querySelectorAll('.estado');
  estados.forEach(select => {
    select.addEventListener('change', () => updateSelectColor(select));
    updateSelectColor(select); 
  });
});

document.addEventListener('DOMContentLoaded', function() {
    const formulario = document.getElementById('formulario');
    
    if (formulario) {
        formulario.addEventListener('submit', function(e) {
            e.preventDefault();
            
            mostrarToast('Guardando...', 'warning');
            
            const formData = new FormData(this);
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.includes('Datos ingresados correctamente')) {
                    mostrarToast('¡Registro exitoso!', 'success');
                    
                    setTimeout(function() {
                        formulario.reset();
                        
                        const estados = document.querySelectorAll('.estado');
                        estados.forEach(select => updateSelectColor(select));
                    }, 1000);
                } else {
                    mostrarToast('Error al procesar los datos', 'error');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                mostrarToast('Ocurrió un error al registrar. Intenta nuevamente.', 'error');
            });
        });
    }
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
            // LÍNEA REMOVIDA: No recargar la página aquí
            // setTimeout(() => location.reload(), 1000);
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
        <h1><strong>EVALUACIÓN CAPACIDAD DE LOS LABORATORIOS</strong></h1>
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
      <h2 class="titulo-seccion">VARIABLES ANALIZADAS</h2>
      <p id="selectedLab" class="lab"></p>

      <div id="campos-body">
    <div class="contenedor-ensayos">
      <div class="fila-ensayo">
         <div class="campo-ensayo">
            <div class="titulo-campo">Fecha de ingreso</div>
            <input type="date" name="cell-1-0">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Equipos</div>
            <select name="cell-1-1">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Método de ensayo</div>
            <select name="cell-1-2">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Personal</div>
            <select name="cell-1-3">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Condiciones ambientales</div>
            <select name="cell-1-4">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Materiales requeridos</div>
            <select name="cell-1-5">
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
        </div>
        <div class="campo-ensayo">
  <div class="titulo-campo">ID Lab</div>
  <div class="search-container">
    <input type="text" name="cell-1-6" id="id-lab-input" onchange="buscarEnsayo(this)">
    <button type="button" class="Search" onclick="buscarEnsayo(document.getElementById('id-lab-input'))">Buscar</button>
  </div>
</div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Ensayo</div>
            <input type="text" name="cell-1-7">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Número de ensayos</div>
            <input type="text" name="cell-1-8">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Tiempo requerido para la ejecución del ítem (horas)</div>
            <input type="text" name="cell-1-9">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">No. de ensayos previos pendientes por ejecución</div>
            <input type="text" name="cell-1-10">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha pactada de entrega de resultados - analista</div>
            <input type="date" name="cell-1-11">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Fecha pactada entrega de resultados - cliente</div>
            <input type="date" name="cell-1-12">
        </div>
        <div class="campo-ensayo">
            <div class="titulo-campo">Estado</div>
            <select name="cell-1-13" class="estado" onchange="updateSelectColor(this)">
                <option value="entregado_analista">Entregado analista</option>
                <option value="ensayo_ejecutado">Ensayo ejecutado</option>
                <option value="informe_emitido">Informe emitido</option>
                <option value="informe_entregado">Informe entregado</option>
              </select>
        </div>
    </div>
</div>
</div>
      <div class="button-container">
        <button type="button" class="buttonAg" onclick="agregar()">Agregar celdas</button>
        <button type="button" class="buttonDelete" onclick="eliminarUltimoGrupo()">Eliminar celdas</button>
      </div>
    </div>
    <div class="center-buttons">
      <button type="submit" class="btn-register">Registrar</button>
      <a class='btn-registros' href='../resultados_evaluacion_capacidad/index.php?id=" . $row["id"] . "'>Registros</a>
      <a class="back-btn" href="../admin/index.php" class="button">Volver</a>
    </div>
  </form>

</body>
</html>

