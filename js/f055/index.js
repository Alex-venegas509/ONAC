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

// Rellena los campos de DATOS DEL CLIENTE cuando se coloca el id de cotizacion
$(document).ready(function() {
    $('#cotizacion').on('input', function() {
        var noCotizacion = $(this).val();
        
        if (noCotizacion !== "") {
            console.log("Buscando datos para No. Cotización: " + noCotizacion);
            $.ajax({
                url: 'buscar_informe.php',
                type: 'POST',
                data: { cotizacion: noCotizacion },
                success: function(data) {
                    try {
                        console.log("Datos antes de parsear:", data); // Muestra los datos exactos
                        var datos = JSON.parse(data);
                    if (datos && Object.keys(datos).length > 0) {
                        $('#id_lab').val(datos['cotizacion']);
                        $('#nombre_empresa').val(datos['nombre_empresa']);
                        $('#nit').val(datos['nit']);
                        $('#nombre_cliente').val(datos['nombre_cliente']);
                        $('#direccion').val(datos['direccion']);
                        $('#ciudad').val(datos['ciudad']);
                        $('#telefono').val(datos['telefono']);
                        $('#email').val(datos['email']);
                        $('#observaciones_cliente').val(datos['observaciones_cliente']);
                        $('#fecha_ejecucion_ensayo').val(datos['fecha_ejecucion_ensayo']);  // Esta línea llena el campo de la fecha de ejecución del ensayo
                        $('.fecha_recepcion_item').val(datos['fecha_recepcion_item']);

                    } else {
                        console.log("No se encontraron datos para el No. de Cotización proporcionado.");
                        // Limpiar los campos si no se encontraron datos
                        $('#id_lab').val('');
                        $('#nombre_empresa').val('');
                        $('#nit').val('');
                        $('#nombre_cliente').val('');
                        $('#direccion').val('');
                        $('#ciudad').val('');
                        $('#telefono').val('');
                        $('#email').val('');
                        $('#observaciones_cliente').val('');
                        $('#fecha_ejecucion_ensayo').val('');  // Limpiar el campo de la fecha de ejecución
                    }} catch (e) {
                        console.error("Error al parsear JSON:", e);
                        console.log("Datos problemáticos:", data); // Ver los datos que causaron el error
                    }
                },
                
                error: function() {
                    console.log("Error en la búsqueda de datos.");
                    alert("Error en la búsqueda de datos.");
                }
            });
        } else {
            console.log("Campo No. Cotización está vacío.");
            // Limpiar los campos si no se ingresa nada en No. Cotización
            $('#id_lab').val('');
            $('#nombre_empresa').val('');
            $('#nit').val('');
            $('#nombre_cliente').val('');
            $('#direccion').val('');
            $('#ciudad').val('');
            $('#telefono').val('');
            $('#email').val('');
            $('#observaciones_cliente').val('');
            $('#fecha_ejecucion_ensayo').val('');  // Limpiar el campo de la fecha de ejecución
        }
    });
});


// Esta es la parte de ENSAYO : TRACCIÓN / TENSIÓN
function actualizarCampos() {
    // Utilizamos getElementById para capturar los elementos por id
    var select = document.getElementById("ensayo_titulo");
    var equipoUtilizado = document.getElementById("equipo_utilizado");
    var metodoPreparacion = document.getElementById("metodo_preparacion");
    var lugarEjecucion = document.getElementById("lugar_ejecucion");

    if (select.value === "TRACCION" || select.value === "ENSAYO DE COMPRESIÓN" ||
        select.value === "ENSAYO DE DOBLEZ" || select.value === "ENSAYO DE SANIDAD" ||
        select.value === "ENSAYO DE FLEXIÓN" || select.value === "ENSAYO : TRACCIÓN / TENSIÓN") {
        equipoUtilizado.value = "Máquina Universal SHIMADZU UH-50A - Certificado de Calibración No.:CFA-23-21641-S";
        metodoPreparacion.value = "Ítem suministrado y preparado por el cliente";
        lugarEjecucion.value = "Centro de Materiales y Ensayos - Laboratorio de Ensayos Mecánicos";
    } else if (select.value === "TRACCIÓN / TENSIÓN EN POLÍMEROS" || select.value === "FLEXIÓN EN POLÍMEROS") {
        equipoUtilizado.value = "Máquina Universal Besmak BMT-E Series";
        metodoPreparacion.value = "Ítem suministrado y preparado por el cliente";
        lugarEjecucion.value = "Centro de Materiales y Ensayos - Laboratorio de polímeros";
    } else {
        equipoUtilizado.value = "";
        metodoPreparacion.value = "";
        lugarEjecucion.value = "";
    }
}


//Busca los datos en numero de cotizacion es como igual al que esta en la parte de arriba
$(document).ready(function() {
    $('#cotizacion').on('input', function() {
        var noCotizacion = $(this).val();
        
        if (noCotizacion !== "") {
            console.log("Buscando datos para No. Cotización: " + noCotizacion);
            $.ajax({
                url: 'buscar_informe.php',
                type: 'POST',
                data: { cotizacion: noCotizacion },
                success: function(data) {
                    console.log("Datos recibidos: " + data);
                    var datos = JSON.parse(data);
                    if (datos && Object.keys(datos).length > 0) {
                        $('#fecha_ejecucion_ensayo').val(datos['fecha_cotizacion']);  // Esta línea llena el campo de la fecha de ejecución del ensayo
                    } else {
                        console.log("No se encontraron datos para el No. de Cotización proporcionado.");
                        $('#fecha_cotizacion').val('');  // Limpiar el campo de la fecha de ejecución
                    }
                },
                error: function() {
                    console.log("Error en la búsqueda de datos.");
                    alert("Error en la búsqueda de datos.");
                }
            });
        } else {
            console.log("Campo No. Cotización está vacío.");

            $('#fecha_ejecucion_ensayo').val('');  // Limpiar el campo de la fecha de ejecución
        }
    });
});

// Definir los ensayos y sus parámetros
const ensayos = {
    "Determinación de Tracción / Tensión": {
        "Esfuerzo de fluencia": {min: 300, max: 1000, unidad: "MPa"},
        "Esfuerzo máximo": {min: 300, max: 1250, unidad: "MPa"},
        "Elongación": {min: 8, max: 45, unidad: "%"},
        "Reducción de área": {min: 10, max: 70, unidad: "%"},
        "Carga de Fluencia": {min: 36816, max: 122719, unidad: "N"},
        "Carga Máxima": {min: 36816, max: 153398, unidad: "N"},
        "acreditacion": "Acreditado"
    },
    "Determinación de dureza Rockwell": {
        "Escalas B": {min: 25, max: 97, unidad: "HRB"},
        "Escalas C": {min: 15, max: 70, unidad: "HRC"},
        "acreditacion": "Acreditado"
    },
    "Evaluación de microestructura": {
        "Tipo de grafito": {min: 1, max: 7, unidad: ""},
        "Distribución de grafito": {min: 1, max: 8, unidad: ""},
        "Nodularidad": {min: 0, max: 100, unidad: "%"},
        "Conteo de nódulos de grafito": {min: 25, max: 600, unidad: "nódulos/mm2"},
        "acreditacion": "Acreditado"
    }
};



// Ejecutar código cuando el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    const selectEnsayo = document.getElementById('ensayo-a-realizar');

    // Añadir ensayos y parámetros al menú desplegable
    Object.keys(ensayos).forEach(ensayo => {
        const optionGroup = document.createElement('option');
        optionGroup.textContent = `-- ${ensayo} --`;
        optionGroup.disabled = true;
        selectEnsayo.appendChild(optionGroup);

        Object.keys(ensayos[ensayo]).forEach(parametro => {
            if (parametro !== "acreditacion") {
                const option = document.createElement('option');
                option.value = `${ensayo}-${parametro}`;
                option.textContent = `   ${parametro}`;
                selectEnsayo.appendChild(option);
            }
        });
    });
});



// Función que actualiza los parámetros al seleccionar un ensayo o parámetro de medida
function actualizarParametros(selectElement) {
    const selectedValue = selectElement.value;
    const row = selectElement.closest('tr');
    const unidadField = row.querySelector('input[name="DIEunidades[]"]');

    const [ensayoSeleccionado, parametroMedida] = selectedValue.split('-');
    
    if (ensayoSeleccionado && parametroMedida) {
        const datosParametro = ensayos[ensayoSeleccionado][parametroMedida];

        if (datosParametro) {
            unidadField.value = datosParametro.unidad;
        }
    } else {
        unidadField.value = '';
    }
}


function validarAcreditacion(inputElement) {
    const row = inputElement.closest('tr');
    const resultadoObtenido = parseFloat(row.querySelector('.resultados-obtenidos').value);
    const incertidumbre = parseFloat(inputElement.value);
    const acreditadoField = row.querySelector('.acreditado');
    const ensayo = row.querySelector('#ensayo-a-realizar').value.split('-');

    // Verifica si el ensayo y el parámetro están seleccionados y los valores son válidos
    if (ensayo.length === 2 && !isNaN(resultadoObtenido) && !isNaN(incertidumbre)) {
        const [ensayoSeleccionado, parametroMedida] = ensayo;
        const datosParametro = ensayos[ensayoSeleccionado][parametroMedida];

        if (datosParametro) {
            const min = datosParametro.min;
            const max = datosParametro.max;

            // Calcular los límites con la incertidumbre (considerando positiva o negativa)
            const limiteInferior = resultadoObtenido - Math.abs(incertidumbre);
            const limiteSuperior = resultadoObtenido + Math.abs(incertidumbre);

            // Mostrar los datos en la consola para depurar
            console.log(`Validando: ${parametroMedida}`);
            console.log(`Resultado Obtenido: ${resultadoObtenido}`);
            console.log(`Incertidumbre: ${incertidumbre}`);
            console.log(`Límite Inferior: ${limiteInferior}`);
            console.log(`Límite Superior: ${limiteSuperior}`);
            console.log(`Rango permitido: ${min} - ${max}`);

            // Validar si ambos límites están dentro del rango definido
            if (limiteInferior >= min && limiteSuperior <= max) {
                acreditadoField.value = ensayos[ensayoSeleccionado].acreditacion;
                acreditadoField.style.backgroundColor = "lightgreen";
            } else {
                acreditadoField.value = "No Acreditado";
                acreditadoField.style.backgroundColor = "lightcoral";
            }
        } else {
            console.error(`No se encontraron datos para el parámetro: ${parametroMedida}`);
            acreditadoField.value = "No Acreditado";
            acreditadoField.style.backgroundColor = "lightcoral";
        }
    } else {
        console.error('Datos de entrada no válidos o ensayo no seleccionado correctamente.');
        acreditadoField.value = "No Acreditado";
        acreditadoField.style.backgroundColor = "lightcoral";
    }
}


function buscarResultados(input) {
    console.log(input.value);
    const idLab = input.value;

    if (idLab === '') {
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'buscar_resultados_item(s).php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (this.status === 200) {
            const data = JSON.parse(this.responseText);
            llenarDatosTabla(data, input);
        }
    };
    xhr.send('id_lab=' + idLab);
}



function llenarDatosTabla(data, input) {
    if (!input) {
        console.error("Error: El campo de entrada es indefinido o no válido.");
        return;
    }

    const row = input.closest('tr');
    if (!row) {
        console.error("Error: No se pudo encontrar la fila correspondiente al input.");
        return;
    }

    const cells = row.querySelectorAll('input');
    if (cells.length < 6 ) {
        console.error("Error: No se encontraron suficientes celdas de entrada en la fila.");
        return;
    }


    if (data.length >= 0) {
        cells[0].value = data[0].id_lab || cells[0].value;  // Mantiene el valor manual si data[0].id_lab es undefined
        cells[1].value = data[0].id_cliente || '';
        cells[2].value = data[0].descripcion_item_ensayo || '';
        cells[3].value = data[0].parametro_medido || '';
        cells[4].value = data[0].unidades || '';
        cells[5].value = data[0].resultados_obtenidos || '';
    } else {
        cells.forEach((cell, index) => {
            if (index > 0) cell.value = '';
        });
    }
}
   function obtenerOpcionesParametros() {
  // Por ejemplo, si 'ensayos' es un objeto global que ya tenés cargado:
  let html = `<option value="">Seleccione un ensayo o parámetro de medida</option>`;
  // Iteramos sobre el objeto para crear las opciones dinámicamente
  for (const ensayo in ensayos) {
    for (const parametro in ensayos[ensayo]) {
      html += `<option value="${ensayo}-${parametro}">${ensayo} - ${parametro}</option>`;
    }
  }
  return html;
}
// ============================================================================
// CLASE GENÉRICA PARA MANEJO DE IMÁGENES POR ENSAYO
// ============================================================================
// ============================================================================
// CORRECCIONES PARA EVITAR RECARGA DE PÁGINA
// ============================================================================

// ============================================================================
// CLASE ENSAYOIMAGEMANAGER CORREGIDA - SIN RECARGA
// ============================================================================
class EnsayoImageManager {
    constructor(tipoEnsayo, configuracion = {}) {
        this.tipoEnsayo = tipoEnsayo;
        this.contadorFilas = 0;
        this.configuracion = {
            maxFileSize: 5 * 1024 * 1024,
            allowedTypes: ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'],
            ...configuracion
        };
        
        console.log(`🔧 EnsayoImageManager inicializado para ${this.tipoEnsayo}`);
    }
    
    // ============================================================================
    // CREAR INPUT FILE - CORREGIDO PARA EVITAR RECARGA
    // ============================================================================
    crearInputFile(filaIndex) {
        const inputId = `${this.tipoEnsayo}_imagen_${filaIndex}`;
        
        if (document.getElementById(inputId)) {
            console.log(`⚠️ Input ya existe: ${inputId}`);
            return inputId;
        }
        
        const input = document.createElement('input');
        input.type = 'file';
        input.name = inputId;
        input.id = inputId;
        input.style.display = 'none';
        input.accept = 'image/*';
        
        // ✅ CORRECCIÓN PRINCIPAL: Prevenir envío del formulario
        input.onchange = (e) => {
            e.preventDefault(); // ⬅️ IMPORTANTE: Prevenir comportamiento por defecto
            e.stopPropagation(); // ⬅️ IMPORTANTE: Detener propagación
            
            console.log('🔧 Archivo seleccionado en input:', inputId);
            this.mostrarPreview(e, filaIndex);
            
            // ✅ PREVENIR que el input cause envío del formulario
            return false;
        };
        
        // ✅ AGREGAR eventos adicionales para prevenir problemas
        input.onclick = (e) => {
            e.stopPropagation(); // Evitar que el click se propague
        };
        
        const form = document.getElementById('form') || document.querySelector('form');
        if (form) {
            form.appendChild(input);
            console.log(`✅ Input creado: ${inputId}`);
        } else {
            console.error('❌ No se encontró formulario');
        }
        
        return inputId;
    }
    
    // ============================================================================
    // ABRIR SELECTOR DE ARCHIVOS - CORREGIDO
    // ============================================================================
    abrirSelectorArchivos(filaIndex) {
        const inputId = `${this.tipoEnsayo}_imagen_${filaIndex}`;
        const input = document.getElementById(inputId);
        
        if (input) {
            // ✅ AGREGAR preventDefault para evitar problemas
            try {
                input.click();
                console.log(`✅ Selector abierto: ${inputId}`);
            } catch (error) {
                console.error(`❌ Error abriendo selector: ${error.message}`);
            }
        } else {
            console.error(`❌ No se encontró input: ${inputId}`);
            this.crearInputFile(filaIndex);
            setTimeout(() => {
                const newInput = document.getElementById(inputId);
                if (newInput) {
                    try {
                        newInput.click();
                    } catch (error) {
                        console.error(`❌ Error abriendo nuevo input: ${error.message}`);
                    }
                }
            }, 100);
        }
    }
    
    // ============================================================================
    // CONFIGURAR FUNCIONALIDAD DEL SLOT - CORREGIDO
    // ============================================================================
    configurarSlot(filaIndex) {
        const slot = document.querySelector(`[data-ensayo="${this.tipoEnsayo}"][data-fila="${filaIndex}"]`);
        if (!slot) {
            console.error(`❌ No se encontró slot para ${this.tipoEnsayo} fila ${filaIndex}`);
            return;
        }
        
        // ✅ Click con preventDefault
        slot.onclick = (e) => {
            e.preventDefault(); // ⬅️ IMPORTANTE
            e.stopPropagation(); // ⬅️ IMPORTANTE
            
            console.log('🔧 Click en slot fila:', filaIndex);
            this.abrirSelectorArchivos(filaIndex);
            
            return false; // ⬅️ IMPORTANTE: Evitar comportamiento por defecto
        };
        
        // Drag & Drop con preventDefault
        slot.ondrop = (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('🔧 Drop en slot fila:', filaIndex);
            
            slot.style.borderColor = '';
            slot.style.backgroundColor = '';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (this.validarArchivo(file)) {
                    this.asignarArchivoAInput(file, filaIndex);
                }
            }
            
            return false;
        };
        
        slot.ondragover = (e) => {
            e.preventDefault();
            e.stopPropagation();
            slot.style.borderColor = '#007bff';
            slot.style.backgroundColor = '#f0f8ff';
            return false;
        };
        
        slot.ondragleave = (e) => {
            e.preventDefault();
            e.stopPropagation();
            slot.style.borderColor = '';
            slot.style.backgroundColor = '';
            return false;
        };
        
        console.log(`✅ Slot configurado: ${this.tipoEnsayo} fila ${filaIndex}`);
    }
    
    // ============================================================================
    // CREAR SLOT DE IMAGEN - CORREGIDO
    // ============================================================================
    crearSlotImagen(filaIndex, contenedor = null) {
        const slotId = `slot-${this.tipoEnsayo}-${filaIndex}`;
        
        const slotHTML = `
            <div class="image-slot" 
                 id="${slotId}"
                 data-ensayo="${this.tipoEnsayo}" 
                 data-fila="${filaIndex}"
                 style="border: 2px dashed #ddd; 
                        border-radius: 8px; 
                        padding: 10px; 
                        text-align: center; 
                        cursor: pointer; 
                        min-height: 80px; 
                        margin-lef: 50px;
                        display: flex; 
                        flex-direction: column; 
                        justify-content: center; 
                        align-items: center;
                        background: #f9f9f9;">
                <div class="upload-icon" style="font-size: 24px; margin-bottom: 5px;">📁</div>
                <div class="upload-text" style="font-size: 12px; color: #666;">
                    Arrastrar imagen aquí<br>o hacer clic para seleccionar
                </div>
            </div>
        `;
        
        this.crearInputFile(filaIndex);
        
        if (contenedor) {
            contenedor.innerHTML = slotHTML;
            setTimeout(() => this.configurarSlot(filaIndex), 100);
        }
        
        return slotHTML;
    }
    
    // ============================================================================
    // RESTO DE MÉTODOS (sin cambios importantes, pero agregando preventDefault)
    // ============================================================================
    mostrarPreview(event, filaIndex) {
        const file = event.target.files[0];
        if (!file) return;
        
        console.log(`🔧 Mostrando preview ${this.tipoEnsayo} fila ${filaIndex}: ${file.name}`);
        
        if (!this.validarArchivo(file)) {
            event.target.value = '';
            return;
        }
        
        const slot = document.querySelector(`[data-ensayo="${this.tipoEnsayo}"][data-fila="${filaIndex}"]`);
        if (!slot) {
            console.error(`❌ No se encontró slot para preview: ${this.tipoEnsayo} fila ${filaIndex}`);
            return;
        }
        
        const reader = new FileReader();
        reader.onload = (e) => {
            slot.innerHTML = `
                <div style="position: relative; width: 100%; height: 100%; min-height: 80px;">
                    <img src="${e.target.result}" 
                         style="width: 100%; height: 100%; min-height: 80px; object-fit: cover; border-radius: 4px;">
                    <button type="button" onclick="event.preventDefault(); event.stopPropagation(); ensayoManagers['${this.tipoEnsayo}'].quitarImagen(${filaIndex}); return false;" 
                            style="position: absolute; 
                                   top: -4px; 
                                   right: -4px; 
                                   width: 20px; 
                                   height: 20px; 
                                   padding: 0; 
                                   background: #dc3545; 
                                   color: #fff; 
                                   border: none; 
                                   border-radius: 50%; 
                                   cursor: pointer; 
                                   font-size: 12px; 
                                   line-height: 20px; 
                                   text-align: center; 
                                   z-index: 10;">×</button>
                    <div style="font-size: 10px; 
                               margin-top: 2px; 
                               overflow: hidden; 
                               text-overflow: ellipsis; 
                               white-space: nowrap; 
                               background: rgba(255,255,255,0.8); 
                               padding: 1px 3px; 
                               position: absolute; 
                               bottom: 0; 
                               left: 0; 
                               right: 0;">${file.name}</div>
                </div>
            `;
            
            this.configurarSlot(filaIndex);
            console.log(`✅ Preview mostrado: ${this.tipoEnsayo} fila ${filaIndex}`);
        };
        
        reader.onerror = () => {
            console.error('❌ Error leyendo archivo');
            alert('Error al leer el archivo');
        };
        
        reader.readAsDataURL(file);
    }
    
    quitarImagen(filaIndex) {
        console.log(`🔧 Quitando imagen ${this.tipoEnsayo} fila ${filaIndex}`);
        
        const inputId = `${this.tipoEnsayo}_imagen_${filaIndex}`;
        const input = document.getElementById(inputId);
        const slot = document.querySelector(`[data-ensayo="${this.tipoEnsayo}"][data-fila="${filaIndex}"]`);
        
        if (input) {
            input.value = '';
            console.log(`✅ Input limpiado: ${inputId}`);
        }
        
        if (slot) {
            slot.innerHTML = `
                <div class="upload-icon" style="font-size: 24px; margin-bottom: 5px;">📁</div>
                <div class="upload-text" style="font-size: 12px; color: #666;">
                    Arrastrar imagen aquí<br>o hacer clic para seleccionar
                </div>
            `;
            
            this.configurarSlot(filaIndex);
            console.log(`✅ Slot restaurado: ${this.tipoEnsayo} fila ${filaIndex}`);
        }
    }
    
    // ============================================================================
    // MÉTODOS SIN CAMBIOS
    // ============================================================================
    validarArchivo(file) {
        if (!this.configuracion.allowedTypes.includes(file.type)) {
            alert('Tipo de archivo no permitido. Solo JPG, PNG y GIF.');
            return false;
        }
        
        if (file.size > this.configuracion.maxFileSize) {
            alert('Archivo muy grande. Máximo 5MB.');
            return false;
        }
        
        return true;
    }
    
    asignarArchivoAInput(file, filaIndex) {
        const inputId = `${this.tipoEnsayo}_imagen_${filaIndex}`;
        const input = document.getElementById(inputId);
        
        if (!input) {
            console.error(`❌ No se encontró input para asignar archivo: ${inputId}`);
            return;
        }
        
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;
        
        const changeEvent = new Event('change', { bubbles: true });
        input.dispatchEvent(changeEvent);
        
        console.log(`✅ Archivo asignado via drag & drop: ${inputId}`);
    }
    
    eliminarInputFila(filaIndex) {
        const inputId = `${this.tipoEnsayo}_imagen_${filaIndex}`;
        const input = document.getElementById(inputId);
        
        if (input) {
            input.remove();
            console.log(`🗑️ Input eliminado: ${inputId}`);
        }
    }
    
    debugear() {
        console.log(`=== DEBUG ${this.tipoEnsayo} ===`);
        const slots = document.querySelectorAll(`[data-ensayo="${this.tipoEnsayo}"]`);
        const inputs = document.querySelectorAll(`input[name^="${this.tipoEnsayo}_imagen_"]`);
        
        console.log(`Slots encontrados: ${slots.length}`);
        slots.forEach((slot, i) => {
            const fila = slot.getAttribute('data-fila');
            console.log(`  Slot ${i}: fila=${fila}`);
        });
        
        console.log(`Inputs encontrados: ${inputs.length}`);
        inputs.forEach((input, i) => {
            const hasFile = input.files && input.files.length > 0;
            console.log(`  Input ${i}: ${input.name}, hasFile=${hasFile}`);
        });
    }
}

// ============================================================================
// PREVENIR ENVÍO ACCIDENTAL DEL FORMULARIO
// ============================================================================
$(document).ready(function() {
    console.log('🔧 Aplicando correcciones anti-recarga...');
    
    // ✅ PREVENIR que inputs file causen envío del formulario
    $(document).on('change', 'input[type="file"]', function(e) {
        e.stopPropagation();
        console.log('📁 Archivo seleccionado, previniendo envío accidental');
    });
    
    // ✅ PREVENIR envío del formulario con Enter en inputs
    $(document).on('keypress', 'input', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            console.log('⌨️ Enter presionado, previniendo envío accidental');
            return false;
        }
    });
    
    // ✅ ASEGURAR que botones sin type="button" no envíen el formulario
    $(document).on('click', 'button:not([type])', function(e) {
        e.preventDefault();
        console.log('🔘 Click en botón sin type, previniendo envío');
        return false;
    });
    
    console.log('✅ Correcciones anti-recarga aplicadas');
});

console.log('✅ EnsayoImageManager corregido - sin recarga de página');

// ============================================================================
// OBJETO GLOBAL PARA MANEJAR TODOS LOS ENSAYOS
// ============================================================================
const ensayoManagers = {
    ETT: new EnsayoImageManager('ETT'),
    BLOQ: new EnsayoImageManager('BLOQ'),
    EDD: new EnsayoImageManager('EDD'),
    EAQ: new EnsayoImageManager('EAQ'),
    STEM: new EnsayoImageManager('STEM'),
    STED: new EnsayoImageManager('STED')
};

// ============================================================================
// FUNCIONES DE INTEGRACIÓN CON CÓDIGO EXISTENTE
// ============================================================================

// Para RDE (ETT) - agregar al final de agregarFila cuando isResultado = true
function agregarImagenSlotRDE(filaIndex) {
    const slot = document.querySelector(`[data-slot="1"]:last-of-type`);
    if (slot) {
        slot.outerHTML = ensayoManagers.ETT.crearSlotImagen(filaIndex);
        ensayoManagers.ETT.configurarSlot(filaIndex);
    }
}
function agregarImagenSlotBLOQ(filaIndex) {
    const slot = document.querySelector(`[data-slot="1"]:last-of-type`);
    if (slot) {
        slot.outerHTML = ensayoManagers.BLOQ.crearSlotImagen(filaIndex);
        ensayoManagers.BLOQ.configurarSlot(filaIndex);
    }
}

// Para REDE (EDD) - agregar al final del click de $('#addRow')
function agregarImagenSlotREDE(filaIndex) {
    const newRow = $("#result-body tr:last");
    const imageCell = newRow.find("td").eq(9); // Columna de anexos
    if (imageCell.length > 0) {
        imageCell.html(ensayoManagers.EDD.crearSlotImagen(filaIndex));
        ensayoManagers.EDD.configurarSlot(filaIndex);
    }
}

// Para EAQ - agregar al final de agregarTabla
function agregarImagenSlotEAQ(filaIndex) {
    // La estructura de EAQ es diferente, necesitarás adaptar según tu HTML
    console.log('Agregando slot EAQ para fila:', filaIndex);
    // Implementar según la estructura específica de EAQ
}

// Para REEM (STEM) - agregar al final de agregarFilaMicroestructural
function agregarImagenSlotREEM(filaIndex) {
    const table = document.getElementById('tabla-resultado-microestructural');
    const lastRow = table.querySelector('tbody tr:last-child');
    const imageCell = lastRow.cells[9]; // Asumiendo que la columna de imagen es la 10
    if (imageCell) {
        imageCell.innerHTML = ensayoManagers.STEM.crearSlotImagen(filaIndex);
        ensayoManagers.STEM.configurarSlot(filaIndex);
    }
}

// Para RED (STED) - agregar al final de agregarFilaDensidad
function agregarImagenSlotRED(filaIndex) {
    const table = document.getElementById('tabla-resultado-densidad');
    const lastRow = table.querySelector('tbody tr:last-child');
    const imageCell = lastRow.cells[9]; // Asumiendo que la columna de imagen es la 10
    if (imageCell) {
        imageCell.innerHTML = ensayoManagers.STED.crearSlotImagen(filaIndex);
        ensayoManagers.STED.configurarSlot(filaIndex);
    }
}
function agregarImagenSlotEAQ(filaIndex) {
    console.log('🔧 Agregando slot EAQ para fila:', filaIndex);
    
    // Buscar el último contenedor de imagen creado (siempre usa id="eaq-image-container-0")
    const allContainers = document.querySelectorAll('[id="eaq-image-container-0"]');
    const imageContainer = allContainers[allContainers.length - 1]; // Último contenedor agregado
    
    if (imageContainer && typeof ensayoManagers !== 'undefined' && ensayoManagers.EAQ) {
        // Crear el slot usando el sistema de imágenes existente
        imageContainer.innerHTML = ensayoManagers.EAQ.crearSlotImagen(filaIndex);
        
        // Configurar el slot
        setTimeout(() => {
            ensayoManagers.EAQ.configurarSlot(filaIndex);
        }, 100);
        
        console.log('✅ Slot EAQ configurado para fila:', filaIndex);
    } else {
        console.error('❌ No se pudo configurar slot EAQ:', {
            imageContainer: !!imageContainer,
            ensayoManagers: typeof ensayoManagers !== 'undefined',
            EAQ: ensayoManagers?.EAQ
        });
    }
}
    
// ============================================================================
// JAVASCRIPT SIMPLIFICADO Y CON DEBUGGING
// ============================================================================

console.log('🔧 Cargando JavaScript corregido...');

// ============================================================================
// VARIABLES GLOBALES
// ============================================================================
let contadorFilas = 1;      // Para ETT/RDE
let contadorFilasREDE = 1;  // Para EDD/REDE  
let contadorFilasEAQ = 1;   // Para EAQ
let contadorFilasSTEM = 1;  // Para STEM/REEM
let contadorFilasSTED = 1;  // Para STED/RED

// ============================================================================
// FUNCIÓN AGREGAR FILA - VERSIÓN FINAL
// ============================================================================
function agregarFila(tableId, isResultado = false) {
    console.log('🔧 agregarFila:', tableId, isResultado);
    
    const tableBody = document.getElementById(tableId).querySelector("tbody");
    if (!tableBody) {
        console.error('❌ No se encontró tbody para:', tableId);
        return;
    }
    
    const newRow = tableBody.insertRow();
    
    if (!isResultado) {
        // Ítems de ensayo - sin cambios
        const nombresCampos = ["DIEidlab[]", "DIEidclient[]", "DIEdesitensayo[]", "DIEpramtromdio[]", "DIEunidades[]", "DIErotnidos[]"];
        for (let i = 0; i < 6; i++) {
            const newCell = newRow.insertCell(i);
            newCell.innerHTML = i === 0 ? 
                `<input type="text" name="${nombresCampos[i]}" oninput="buscarResultados(this)">` :
                `<input type="text" name="${nombresCampos[i]}">`;
        }
    } else {
        // Resultados de ensayo
        const filaActual = contadorFilas;
        contadorFilas++; // Incrementar DESPUÉS de asignar
        
        console.log('🔧 Creando fila resultado:', filaActual);
        
        for (let i = 0; i < 11; i++) {
            const newCell = newRow.insertCell(i);
            
            if (i === 0) {
                newCell.innerHTML = '<input type="text" name="RDEidlab[]" oninput="llamarDatosResultadoDensidad(this)">';
            } else if (i === 1) {
                newCell.innerHTML = '<input type="text" name="RDEidclient[]">';
            } else if (i === 2) {
                newCell.innerHTML = '<input type="text" name="RDEdscrpitmensyo[]">';
            } else if (i === 3) {
                // Select con opciones copiadas del original
                const selectOriginal = document.querySelector('select[name="RDEprmtromdido[]"]');
                let opciones = '';
                
                if (selectOriginal) {
                    opciones = selectOriginal.innerHTML;
                    console.log('✅ Opciones copiadas del select original');
                } else {
                    opciones = '<option value="">Seleccione un ensayo o parámetro de medida</option>';
                    console.log('⚠️ No se encontró select original, usando fallback');
                }
                
                newCell.innerHTML = `<select name="RDEprmtromdido[]" style="width:450px;" onchange="actualizarParametros(this)">
                                        ${opciones}
                                     </select>`;
            } else if (i === 4) {
                newCell.innerHTML = '<input type="text" name="RDEunidades[]">';
            } else if (i === 5) {
                newCell.innerHTML = '<input type="text" name="RDErsultdsobtnds[]">';
            } else if (i === 6) {
                newCell.innerHTML = '<input type="text" name="RDEincrtdmbrexpnddauexp[]">';
            } else if (i === 7) {
                newCell.innerHTML = '<input type="text" name="RDEmtdoensyo[]">';
            } else if (i === 8) {
                newCell.innerHTML = '<input type="text" name="RDEacredit[]">';
            } else if (i === 9) {
                // COLUMNA DE IMAGEN - USAR LA NUEVA CLASE
                newCell.innerHTML = ensayoManagers.ETT.crearSlotImagen(filaActual);
                setTimeout(() => ensayoManagers.ETT.configurarSlot(filaActual), 100);
                console.log('✅ Slot de imagen creado para fila:', filaActual);
            } else if (i === 10) {
                // OBSERVACIONES
                newCell.innerHTML = `<textarea name="RDEobservacionesimg[]" rows="4" style="width: 100%;" placeholder="Observaciones..."></textarea>`;
            }
        }
        console.log('✅ Fila de resultados creada completamente');
    }
}

  

function eliminarFila(tableId) {
    const table = document.getElementById(tableId).getElementsByTagName('tbody')[0];
    if (table.rows.length > 1) {
        table.deleteRow(-1);
    }
}


function agregarBotonEliminarBloque(tableBody, numeroBloque) {
    const buttonRow = tableBody.insertRow();
    buttonRow.classList.add(`bloque-${numeroBloque}`);
    buttonRow.classList.add('fila-botones');
    
    // Hacer la fila invisible pero mantener el contenido
    buttonRow.style.cssText = `
        background: transparent !important;
        border: none !important;
        height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
    `;
    
    const buttonCell = buttonRow.insertCell(0);
    buttonCell.colSpan = 11;
    buttonCell.style.cssText = `
        background: transparent !important;
        border: none !important;
        padding: 10px 0 !important;
        text-align: center !important;
        position: relative !important;
    `;
    
    buttonCell.innerHTML = `
        <button type="button" class="btn-eliminar-bloque" onclick="eliminarBloque(${numeroBloque})" 
                style="background: #dc3545; color: white; margin-right: 86%; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
            🗑️ Eliminar Bloque ${numeroBloque}
        </button>
    `;
    
    buttonCell.classList.add('celda-botones');
}


// Contador global para los bloques completos
let contadorBloquesCompletos = 0;

function agregaritems() {
    console.log('🔧 agregaritems iniciado');
    
    // Incrementar contador de bloques
    contadorBloquesCompletos++;
    
    // Buscar la tabla de resultados
    const tableBody = document.querySelector('#resultado-ensayo tbody');
    if (!tableBody) {
        console.error('❌ No se encontró tbody para la tabla resultado-ensayo');
        return;
    }
    
    // Agregar espaciador superior (solo para el primer bloque)
    if (contadorBloquesCompletos === 1) {
        agregarEspaciadorSuperior(tableBody);
    }
    
    // Agregar fila de encabezado para el ítem
    agregarEncabezadoItem(tableBody, contadorBloquesCompletos);
    
    // Agregar fila de ítem de ensayo
    agregarFilaItem(tableBody, contadorBloquesCompletos);
    
    // Agregar fila de encabezado para el resultado
    agregarEncabezadoResultado(tableBody, contadorBloquesCompletos);
    
    // Agregar fila de resultado de ensayo
    agregarFilaResultado(tableBody, contadorBloquesCompletos);
    
    // Agregar botón eliminar específico para este bloque
    agregarBotonEliminarBloque(tableBody, contadorBloquesCompletos);
    
    // Agregar espaciador inferior entre bloques
    agregarEspaciadorInferior(tableBody, contadorBloquesCompletos);
    
    console.log('✅ Bloque completo agregado:', contadorBloquesCompletos);
}

function agregarEspaciadorSuperior(tableBody) {
    const spacerRow = tableBody.insertRow();
    spacerRow.classList.add('espaciador-superior');
    spacerRow.style.height = '20px';
    spacerRow.style.backgroundColor = 'transparent';
    spacerRow.style.visibility = 'hidden'; // Invisible pero ocupa espacio
    
    const spacerCell = spacerRow.insertCell(0);
    spacerCell.colSpan = 11;
    spacerCell.innerHTML = '&nbsp;';
}

function agregarEspaciadorInferior(tableBody, numeroBloque) {
    const spacerRow = tableBody.insertRow();
    spacerRow.classList.add(`bloque-${numeroBloque}`);
    spacerRow.classList.add('espaciador-inferior');
    spacerRow.style.height = '15px';
    spacerRow.style.backgroundColor = 'transparent';
    spacerRow.style.visibility = 'hidden'; // Invisible pero ocupa espacio
    
    const spacerCell = spacerRow.insertCell(0);
    spacerCell.colSpan = 11;
    spacerCell.innerHTML = '&nbsp;';
}

function agregarEncabezadoItem(tableBody, numeroBloque) {
    const headerRow = tableBody.insertRow();
    headerRow.classList.add(`bloque-${numeroBloque}`);
    headerRow.classList.add('encabezado-item');
    
    const headerCell = headerRow.insertCell(0);
    headerCell.colSpan = 11;
    headerCell.innerHTML = `ÍTEM DE ENSAYO ${numeroBloque}`;
    headerCell.classList.add('header-item-cell');
}

function agregarEncabezadoResultado(tableBody, numeroBloque) {
    const headerRow = tableBody.insertRow();
    headerRow.classList.add(`bloque-${numeroBloque}`);
    headerRow.classList.add('encabezado-resultado');
    
    const headerCell = headerRow.insertCell(0);
    headerCell.colSpan = 11;
    headerCell.innerHTML = `RESULTADO DE ENSAYO ${numeroBloque}`;
    headerCell.classList.add('header-resultado-cell');
}

function agregarFilaItem(tableBody, numeroBloque) {
    console.log('🔧 Agregando fila de ítem para bloque:', numeroBloque);
    
    const newRow = tableBody.insertRow();
    
    // Agregar clases para identificar el bloque y tipo
    newRow.classList.add(`bloque-${numeroBloque}`);
    newRow.classList.add('fila-item');
    
    // Crear celdas para la fila de ítem (11 columnas para mantener estructura)
    for (let i = 0; i < 11; i++) {
        const newCell = newRow.insertCell(i);
        newCell.classList.add('celda-item');
        
        if (i === 0) {
            // ID Lab
            newCell.innerHTML = `<input type="text" name="bloque_DIEidlab[]" class="bloque-${numeroBloque} item-idlab input-item" oninput="buscarResultados(this); sincronizarIdLab(this, ${numeroBloque})" placeholder="ID Lab">`;
        } else if (i === 1) {
            // ID Cliente
            newCell.innerHTML = `<input type="text" name="bloque_DIEidclient[]" class="bloque-${numeroBloque} item-idclient input-item" oninput="sincronizarIdClient(this, ${numeroBloque})" placeholder="ID Cliente">`;
        } else if (i === 2) {
            // Descripción del ítem de ensayo
            newCell.innerHTML = `<input type="text" name="bloque_DIEdesitensayo[]" class="bloque-${numeroBloque} item-descripcion input-item" oninput="sincronizarDescripcion(this, ${numeroBloque})" placeholder="Descripción">`;
        } else if (i === 3) {
            // Parámetro medido
            newCell.innerHTML = `<input type="text" name="bloque_DIEpramtromdio[]" class="bloque-${numeroBloque} input-item" placeholder="Parámetro medido">`;
        } else if (i === 4) {
            // Unidades
            newCell.innerHTML = `<input type="text" name="bloque_DIEunidades[]" class="bloque-${numeroBloque} item-unidades input-item" oninput="sincronizarUnidades(this, ${numeroBloque})" placeholder="Unidades">`;
        } else if (i === 5) {
            // Resultados obtenidos
            newCell.innerHTML = `<input type="text" name="bloque_DIErotnidos[]" class="bloque-${numeroBloque} input-item" placeholder="Resultados obtenidos">`;
        } else {
            // Celdas vacías para mantener la estructura
            newCell.innerHTML = '<span class="celda-vacia">-</span>';
            newCell.classList.add('celda-vacia-item');
        }
    }
    
    console.log('✅ Fila de ítem creada para bloque:', numeroBloque);
}

function agregarFilaResultado(tableBody, numeroBloque) {
    console.log('🔧 Agregando fila de resultado para bloque:', numeroBloque);
    
    const newRow = tableBody.insertRow();
    
    // Agregar clases para identificar el bloque y tipo
    newRow.classList.add(`bloque-${numeroBloque}`);
    newRow.classList.add('fila-resultado');
    
    const filaActual = contadorBloquesCompletos || numeroBloque;
    
    for (let i = 0; i < 11; i++) {
        const newCell = newRow.insertCell(i);
        newCell.classList.add('celda-resultado');
        
        if (i === 0) {
            // ID Lab - se sincroniza automáticamente
            newCell.innerHTML = `<input type="text" name="bloque_RDEidlab[]" class="bloque-${numeroBloque} resultado-idlab input-resultado" oninput="llamarDatosResultadoDensidad(this)" placeholder="ID Lab">`;
        } else if (i === 1) {
            // ID Cliente - se sincroniza automáticamente
            newCell.innerHTML = `<input type="text" name="bloque_RDEidclient[]" class="bloque-${numeroBloque} resultado-idclient input-resultado" placeholder="ID Cliente">`;
        } else if (i === 2) {
            // Descripción - se sincroniza automáticamente
            newCell.innerHTML = `<input type="text" name="bloque_RDEdscrpitmensyo[]" class="bloque-${numeroBloque} resultado-descripcion input-resultado" placeholder="Descripción del ítem de ensayo">`;
        } else if (i === 3) {
            // Select con opciones
            const selectOriginal = document.querySelector('select[name="bloque_RDEprmtromdido[]"]');
            let opciones = '';
            
            if (selectOriginal) {
                opciones = selectOriginal.innerHTML;
                console.log('✅ Opciones copiadas del select original');
            } else {
                opciones = '<option value="">Seleccione un ensayo o parámetro de medida</option>';
                console.log('⚠️ No se encontró select original, usando fallback');
            }
            
            newCell.innerHTML = `<select name="bloque_RDEprmtromdido[]" class="bloque-${numeroBloque} select-resultado" onchange="actualizarParametros(this)">
                                    ${opciones}
                                 </select>`;
        } else if (i === 4) {
            // Unidades - se sincroniza automáticamente
            newCell.innerHTML = `<input type="text" name="bloque_RDEunidades[]" class="bloque-${numeroBloque} resultado-unidades input-resultado" placeholder="Unidades">`;
        } else if (i === 5) {
            newCell.innerHTML = `<input type="text" name="bloque_RDErsultdsobtnds[]" class="bloque-${numeroBloque} input-resultado" placeholder="Resultados obtenidos">`;
        } else if (i === 6) {
            newCell.innerHTML = `<input type="text" name="bloque_RDEincrtdmbrexpnddauexp[]" class="bloque-${numeroBloque} input-resultado" placeholder="Incertidumbre expandida">`;
        } else if (i === 7) {
            newCell.innerHTML = `<input type="text" name="bloque_RDEmtdoensyo[]" class="bloque-${numeroBloque} input-resultado" placeholder="Método de ensayo">`;
        } else if (i === 8) {
            newCell.innerHTML = `<input type="text" name="bloque_RDEacredit[]" class="bloque-${numeroBloque} input-resultado" placeholder="Acreditado">`;
        } else if (i === 9) {
            // COLUMNA DE IMAGEN - mantener funcionalidad drag and drop
            if (typeof ensayoManagers !== 'undefined' && ensayoManagers.BLOQ) {
                newCell.innerHTML = ensayoManagers.BLOQ.crearSlotImagen(filaActual);
                setTimeout(() => ensayoManagers.BLOQ.configurarSlot(filaActual), 100);
                console.log('✅ Slot de imagen creado para fila:', filaActual);
            } else {
                newCell.innerHTML = `<div class="imagen-slot bloque-${numeroBloque} drag-drop-area" 
                    ondrop="dropHandler(event, ${numeroBloque})" 
                    ondragover="dragOverHandler(event)" 
                    ondragleave="dragLeaveHandler(event)">
                    <div class="drag-drop-content">
                        <div class="drag-drop-icon">📁</div>
                        <div class="drag-drop-text">Arrastrar imagen aquí<br>o hacer clic para seleccionar</div>
                        <button type="button" class="btn-seleccionar-imagen" onclick="seleccionarImagen(${numeroBloque})">
                            📷 Seleccionar
                        </button>
                    </div>
                </div>`;
            }
            newCell.classList.add('celda-imagen');
        } else if (i === 10) {
            // OBSERVACIONES
            newCell.innerHTML = `<textarea name="bloque_RDEobservacionesimg[]" class="bloque-${numeroBloque} textarea-observaciones" rows="3" placeholder="Escribe aquí tus observaciones..."></textarea>`;
            newCell.classList.add('celda-observaciones');
        }
    }
    
    console.log('✅ Fila de resultado creada para bloque:', numeroBloque);
}

// Funciones de sincronización automática (sin cambios)
function sincronizarIdLab(input, numeroBloque) {
    const resultadoInput = document.querySelector(`.bloque-${numeroBloque}.resultado-idlab`);
    if (resultadoInput) {
        resultadoInput.value = input.value;
    }
}

function sincronizarIdClient(input, numeroBloque) {
    const resultadoInput = document.querySelector(`.bloque-${numeroBloque}.resultado-idclient`);
    if (resultadoInput) {
        resultadoInput.value = input.value;
    }
}

function sincronizarDescripcion(input, numeroBloque) {
    const resultadoInput = document.querySelector(`.bloque-${numeroBloque}.resultado-descripcion`);
    if (resultadoInput) {
        resultadoInput.value = input.value;
    }
}

function sincronizarUnidades(input, numeroBloque) {
    const resultadoInput = document.querySelector(`.bloque-${numeroBloque}.resultado-unidades`);
    if (resultadoInput) {
        resultadoInput.value = input.value;
    }
}

// Funciones para drag and drop de imágenes
function dragOverHandler(event) {
    event.preventDefault();
    event.currentTarget.classList.add('drag-over');
}

function dragLeaveHandler(event) {
    event.currentTarget.classList.remove('drag-over');
}

function dropHandler(event, numeroBloque) {
    event.preventDefault();
    event.currentTarget.classList.remove('drag-over');
    
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
            procesarImagen(file, numeroBloque);
        } else {
            alert('Por favor, selecciona solo archivos de imagen.');
        }
    }
}

function seleccionarImagen(numeroBloque) {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = function(event) {
        const file = event.target.files[0];
        if (file) {
            procesarImagen(file, numeroBloque);
        }
    };
    input.click();
}

function procesarImagen(file, numeroBloque) {
    const reader = new FileReader();
    reader.onload = function(e) {
        const imagenSlot = document.querySelector(`.bloque-${numeroBloque} .imagen-slot`);
        if (imagenSlot) {
            imagenSlot.innerHTML = `
                <div class="imagen-preview">
                    <img src="${e.target.result}" alt="Imagen seleccionada" class="imagen-thumbnail">
                    <div class="imagen-actions">
                        <button type="button" class="btn-cambiar-imagen" onclick="seleccionarImagen(${numeroBloque})">
                            🔄 Cambiar
                        </button>
                        <button type="button" class="btn-eliminar-imagen" onclick="eliminarImagen(${numeroBloque})">
                            🗑️ Eliminar
                        </button>
                    </div>
                </div>
            `;
        }
    };
    reader.readAsDataURL(file);
}

function eliminarImagen(numeroBloque) {
    const imagenSlot = document.querySelector(`.bloque-${numeroBloque} .imagen-slot`);
    if (imagenSlot) {
        imagenSlot.innerHTML = `
            <div class="drag-drop-content">
                <div class="drag-drop-icon">📁</div>
                <div class="drag-drop-text">Arrastrar imagen aquí<br>o hacer clic para seleccionar</div>
                <button type="button" class="btn-seleccionar-imagen" onclick="seleccionarImagen(${numeroBloque})">
                    📷 Seleccionar
                </button>
            </div>
        `;
    }
}

// Función para eliminar un bloque completo
function eliminarBloque(numeroBloque) {
    const filasBloque = document.querySelectorAll(`.bloque-${numeroBloque}`);
    filasBloque.forEach(fila => {
        fila.remove();
    });
    console.log('🗑️ Bloque eliminado:', numeroBloque);
}

// Mantener la función original para compatibilidad (sin cambios)
function agregarFila(tableId, isResultado = false) {     
    console.log('🔧 agregarFila:', tableId, isResultado);          
    const tableBody = document.getElementById(tableId).querySelector("tbody");     
    if (!tableBody) {         
        console.error('❌ No se encontró tbody para:', tableId);         
        return;     
    }          
    const newRow = tableBody.insertRow();          
    if (!isResultado) {         
        // Ítems de ensayo - sin cambios         
        const nombresCampos = ["DIEidlab[]", "DIEidclient[]", "DIEdesitensayo[]", "DIEpramtromdio[]", "DIEunidades[]", "DIErotnidos[]"];         
        for (let i = 0; i < 6; i++) {             
            const newCell = newRow.insertCell(i);             
            newCell.innerHTML = i === 0 ?                  
                `<input type="text" name="${nombresCampos[i]}" oninput="buscarResultados(this)">` :                 
                `<input type="text" name="${nombresCampos[i]}">`;         
        }     
    } else {         
        // Resultados de ensayo         
        const filaActual = contadorFilas;         
        contadorFilas++; // Incrementar DESPUÉS de asignar                  
        console.log('🔧 Creando fila resultado:', filaActual);                  
        for (let i = 0; i < 11; i++) {             
            const newCell = newRow.insertCell(i);                          
            if (i === 0) {                 
                newCell.innerHTML = '<input type="text" name="RDEidlab[]" oninput="llamarDatosResultadoDensidad(this)">';             
            } else if (i === 1) {                 
                newCell.innerHTML = '<input type="text" name="RDEidclient[]">';             
            } else if (i === 2) {                 
                newCell.innerHTML = '<input type="text" name="RDEdscrpitmensyo[]">';             
            } else if (i === 3) {                 
                // Select con opciones copiadas del original                 
                const selectOriginal = document.querySelector('select[name="RDEprmtromdido[]"]');                 
                let opciones = '';                                  
                if (selectOriginal) {                     
                    opciones = selectOriginal.innerHTML;                     
                    console.log('✅ Opciones copiadas del select original');                 
                } else {                     
                    opciones = '<option value="">Seleccione un ensayo o parámetro de medida</option>';                     
                    console.log('⚠️ No se encontró select original, usando fallback');                 
                }                                  
                newCell.innerHTML = `<select name="RDEprmtromdido[]" style="width:450px;" onchange="actualizarParametros(this)">                                         ${opciones}                                      </select>`;             
            } else if (i === 4) {                 
                newCell.innerHTML = '<input type="text" name="RDEunidades[]">';             
            } else if (i === 5) {                 
                newCell.innerHTML = '<input type="text" name="RDErsultdsobtnds[]">';             
            } else if (i === 6) {                 
                newCell.innerHTML = '<input type="text" name="RDEincrtdmbrexpnddauexp[]">';             
            } else if (i === 7) {                 
                newCell.innerHTML = '<input type="text" name="RDEmtdoensyo[]">';             
            } else if (i === 8) {                 
                newCell.innerHTML = '<input type="text" name="RDEacredit[]">';             
            } else if (i === 9) {                 
                // COLUMNA DE IMAGEN - USAR LA NUEVA CLASE                 
                newCell.innerHTML = ensayoManagers.ETT.crearSlotImagen(filaActual);                 
                setTimeout(() => ensayoManagers.ETT.configurarSlot(filaActual), 100);                 
                console.log('✅ Slot de imagen creado para fila:', filaActual);             
            } else if (i === 10) {                 
                // OBSERVACIONES                 
                newCell.innerHTML = `<textarea name="RDEobservacionesimg[]" rows="4" style="width: 100%;" placeholder="Observaciones..."></textarea>`;             
            }         
        }         
        console.log('✅ Fila de resultados creada completamente');     
    } 
}

function removeTable() {
    const container = document.getElementById('tables-container');
    if (container.lastChild) {
        container.removeChild(container.lastChild);
    }
}

//Esta es la parte de ENSAYO DE DUREZA HRC / HRB
document.getElementById('tipo_ensayo').addEventListener('change', function() {
    var equipoUtilizado = document.getElementById('EDDequipo_utilizado');
    var metodoPreparacion = document.getElementById('EDDmetodo_preparacion');
    var lugarEjecucion = document.getElementById('EDDlugar_ejecucion');

    switch (this.value) {
        case 'ENSAYO DE DUREZA HRC / HRB':
            equipoUtilizado.value = 'Durómetro GNEHM 160 RODI';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografía';
            break;
        case 'ENSAYO DE DUREZA HRBW':
            equipoUtilizado.value = 'Durómetro GNEHM 160 RODI';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografía';
            break;
        case 'ENSAYO DE DUREZA HRC':
            equipoUtilizado.value = 'Durómetro GNEHM 160 RODI';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografía';
            break;
        case 'ENSAYO DE DUREZA VICKERS':
            equipoUtilizado.value = 'Durómetro GNEHM 160 RODI - Microdurómetro TUKON C32 ( XXHV) gramos.';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO DE DUREZA SHORE DE POLÍMEROS':
            equipoUtilizado.value = 'Durómetro';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        default:
            equipoUtilizado.value = '';
            metodoPreparacion.value = '';
            lugarEjecucion.value = '';
            break;
    }
    
});


$(document).ready(function() {
    $(document).on('input', 'input[id^="idLab"]', function() {
        var inputElement = $(this);
        var idlab = inputElement.val();
        if (idlab !== "") {
            console.log("Buscando datos para ID Lab: " + idlab);
            $.ajax({
                url: 'buscar_ensayo_hrc.php',
                type: 'GET',
                data: { id_lab: idlab },
                success: function(data) {
                    console.log("Datos recibidos: " + data);
                    try {
                        var datos = JSON.parse(data);
                        if (datos) {
                            var row = inputElement.closest('tr');
                            row.find('input[id^="idCliente"]').val(datos.id_cliente || '');
                            row.find('input[id^="descripcionItem"]').val(datos.descripcion_item_ensayo || '');
                            row.find('input[id^="metodoEnsayo"]').val(datos.metodo_de_ensayo || '');
                            row.find('input[id^="acreditado"]').val(datos.acreditado || '');
                            // Asignar las observaciones al textarea correspondiente
                           document.getElementById("EDDobservaciones_laboratorio").value = datos.observaciones_laboratorio || "";
                        } else {
                            console.log("No se encontraron datos para el ID Lab proporcionado");
                        }
                    } catch (e) {
                        console.error("Error al analizar JSON:", e);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error en la solicitud AJAX:", error);
                }
            });
        }
    });

    // ============================================================================
// FUNCIONALIDAD COMPLETA PARA REDE (DUREZA) - AGREGAR A TU CÓDIGO JS
// ============================================================================

// Variable global para contador de filas REDE
let contadorFilasREDE = 1;

// ============================================================================
// MODIFICAR TU CÓDIGO JQUERY EXISTENTE
// ============================================================================
$('#addRow').click(function() {
    const tableBody = $("#result-body");
    const rowCount = tableBody.find("tr").length; // Contar filas existentes
    const filaActual = contadorFilasREDE;
    contadorFilasREDE++;
    
    console.log('🔧 Creando fila EDD/REDE:', filaActual, 'rowCount:', rowCount);
    
    const newRow = tableBody[0].insertRow();
    
    // Crear las 11 celdas CON IDs ÚNICOS
    for (let i = 0; i < 11; i++) {
        const newCell = newRow.insertCell(i);
        
        if (i === 0) {
            // ✅ MANTENER ID ÚNICO para funcionalidad de datos
            newCell.innerHTML = `<input type="text" name="REDEidlab[]" id="idLab${rowCount}">`;
        } else if (i === 1) {
            newCell.innerHTML = `<input type="text" name="REDEidclient[]" id="idCliente${rowCount}">`;
        } else if (i === 2) {
            newCell.innerHTML = `<input type="text" name="REDEdscrpitmensyo[]" id="descripcionItem${rowCount}">`;
        } else if (i === 3) {
            newCell.innerHTML = `<input type="text" name="REDEprmtromdido[]" id="parametroMedido${rowCount}">`;
        } else if (i === 4) {
            newCell.innerHTML = `<input type="text" name="REDEunidad[]" id="unidades${rowCount}">`;
        } else if (i === 5) {
            newCell.innerHTML = `<input type="text" name="REDErsultdsobtnds[]" id="resultados${rowCount}">`;
        } else if (i === 6) {
            newCell.innerHTML = `<input type="text" name="REDEinctdmbrexpnddauexp[]" id="incertidumbre${rowCount}">`;
        } else if (i === 7) {
            newCell.innerHTML = `<input type="text" name="REDEmtdoesyo[]" id="metodoEnsayo${rowCount}">`;
        } else if (i === 8) {
            newCell.innerHTML = `<input type="text" name="REDEacredit[]" id="acreditado${rowCount}">`;
        } else if (i === 9) {
            // COLUMNA DE IMAGEN - USAR LA NUEVA CLASE
            newCell.innerHTML = ensayoManagers.EDD.crearSlotImagen(filaActual);
            setTimeout(() => ensayoManagers.EDD.configurarSlot(filaActual), 100);
        } else if (i === 10) {
            // OBSERVACIONES
            newCell.innerHTML = '<textarea name="REDEobservacionesimg[]" rows="6" class="obs-textarea" placeholder="Escribe aquí tus observaciones..."></textarea>';
        }
    }
    
    console.log('✅ Fila EDD/REDE creada completamente con IDs únicos');
});

$('#deleteRow').click(function() {
    const tableBody = $("#result-body");
    if (tableBody.find("tr").length > 1) {
        // Obtener la fila que se va a eliminar
        const lastRow = tableBody.find("tr:last");
        const slot = lastRow.find('[data-fila-rede]');
        
        if (slot.length > 0) {
            const filaIndex = slot.attr('data-fila-rede');
            const inputNumber = slot.attr('data-input-number');
            
            // Eliminar input file asociado
            if (inputNumber) {
                const inputName = `EDD_imagen_${inputNumber}`;
                const input = document.getElementById(inputName);
                if (input) {
                    input.remove();
                    console.log('🗑️ Input removido:', inputName);
                }
            }
        }
        
        lastRow.remove();
        console.log('🗑️ Fila REDE eliminada');
    }
});
// esta repetida la funcion toca mirar aver por que si se borra ocurre un erro
$('#deleteRow').click(function() {
        const tableBody = $("#result-body");
        if (tableBody.find("tr").length > 1) {
            tableBody.find("tr:last").remove();
        }
    });
});

$(document).ready(function() {
    var debounceTimeout;

    $(document).on('input', 'input[name^="data["][name$="[0]"]', function() {
        clearTimeout(debounceTimeout);
        var inputElement = $(this);

        debounceTimeout = setTimeout(function() {
            var idlab = inputElement.val();

            if (idlab !== "") {
                console.log("Buscando datos para ID lab: " + idlab);
                $.ajax({
                    url: 'buscar_resultados_vickers.php',
                    type: 'POST',
                    data: { id_lab: idlab },
                    success: function(data) {
                        console.log("Datos recibidos: " + data);
                        try {
                            var datos = JSON.parse(data);
                            if (datos) {
                                var row = inputElement.closest('tr');
                                row.find('input[name$="[1]"]').val(datos.id_cliente || '');
                                row.find('input[name$="[2]"]').val(datos.descripcion_item_ensayo || '');
                                row.find('input[name$="[7]"]').val(datos.metodo_de_ensayo || '');
                                row.find('input[name$="[8]"]').val(datos.acreditado || '');

                                // Asegurarse de que se coloque la observación en el textarea correcto
                                $('#observaciones_cliente').val(datos.observaciones_cliente || '');
                            } else {
                                console.log("No se encontraron datos para el ID lab proporcionado");
                                // Alerta eliminada para evitar molestias al usuario
                            }
                        } catch (e) {
                            console.error("Error parsing JSON:", e);
                            // Alerta eliminada para evitar molestias al usuario
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error en la solicitud AJAX:", error);
                        // Alerta eliminada para evitar molestias al usuario
                    }
                });
            }
        }, 500); // Ajuste el retardo de 500 ms según sea necesario
    });

    function addRowToResultTableFixed() {
        var table = $("#resultTable tbody");
        var rowCount = table.find("tr").length;
        var newRow = '<tr>';
        for (var i = 0; i < 9; i++) {
            if (i === 0) {
                newRow += '<td><input type="text" name="data[' + rowCount + '][' + i + ']" oninput="buscarResultados(this)"></td>';
            } else {
                newRow += '<td><input type="text" name="data[' + rowCount + '][' + i + ']"></td>';
            }
        }
        newRow += '</tr>';
        table.append(newRow);
    }

    function deleteLastRowFixed() {
        var table = $("#resultTable tbody");
        if (table.find("tr").length > 1) {
            table.find("tr:last").remove();
        }
    }

    ensureOneRowFixed();

    function ensureOneRowFixed() {
        var table = $("#resultTable tbody");
        if (table.find("tr").length === 0) {
            addRowToResultTableFixed();
        }
    }

    $('#addRow').click(addRowToResultTableFixed);
    $('#deleteRow').click(deleteLastRowFixed);
});

// Función para controlar la visibilidad de filas según el tipo de análisis
function controlarVisibilidadFilas(tipoAnalisis) {
    console.log('🔧 Controlando visibilidad para:', tipoAnalisis);
    
    // Obtener todas las tablas en el contenedor
    var tablas = document.querySelectorAll('#tablas-container table');
    var extrasContainers = document.querySelectorAll('#tablas-container .ftir-extras');
    
    console.log('📊 Debug inicial:', {
        tablasEncontradas: tablas.length,
        extrasExistentes: extrasContainers.length
    });
    
    tablas.forEach(function(tabla, index) {
        var filas = tabla.querySelectorAll('tr');
        
        if (tipoAnalisis === 'ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS') {
            // Para FTIR: ocultar filas específicas
            ocultarFilasParaFTIR(filas);
            
            // Verificar si esta tabla ya tiene elementos extras, si no, agregarlos
            var tablaContainer = tabla.closest('.dynamic-table') || tabla.closest('#tablas-container') || tabla.parentElement;
            console.log(`🔍 Tabla ${index}:`, {
                tieneContainer: !!tablaContainer,
                tieneExtras: !!tablaContainer?.querySelector('.ftir-extras'),
                containerClass: tablaContainer?.className,
                containerTagName: tablaContainer?.tagName
            });
            
            if (tablaContainer && !tablaContainer.querySelector('.ftir-extras')) {
                console.log(`➕ Agregando elementos extras a tabla ${index}`);
                
                // Agregar elementos extras si no existen
                var elementosExtras = document.createElement('div');
                // La tabla inicial siempre usa índice 0
                elementosExtras.innerHTML = crearElementosExtrasFTIR(0);
                
                // Si la tabla está directamente en #tablas-container, crear un wrapper
                if (tablaContainer.id === 'tablas-container') {
                    var wrapper = document.createElement('div');
                    wrapper.classList.add('dynamic-table');
                    
                    // Envolver la tabla
                    tabla.parentNode.insertBefore(wrapper, tabla);
                    wrapper.appendChild(tabla);
                    wrapper.appendChild(elementosExtras.firstElementChild);
                } else {
                    tablaContainer.appendChild(elementosExtras.firstElementChild);
                }
                
                // Configurar el slot después de un delay (tabla inicial siempre usa índice 0)
                setTimeout(() => {
                    agregarImagenSlotEAQ(0);
                }, 150);
            }
        } else {
            // Para cualquier otro análisis: mostrar todas las filas
            mostrarTodasLasFilas(filas);
        }
    });
    
    // Actualizar extrasContainers después de posibles adiciones
    extrasContainers = document.querySelectorAll('#tablas-container .ftir-extras');
    console.log('📊 Extras después de procesamiento:', extrasContainers.length);
    
    // Controlar visibilidad de elementos extras (drag & drop + textarea)
    extrasContainers.forEach(function(container, index) {
        if (tipoAnalisis === 'ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS') {
            container.style.display = 'block';
            console.log(`👁️ Mostrando extras ${index}`);
        } else {
            container.style.display = 'none';
            console.log(`🙈 Ocultando extras ${index}`);
        }
    });
}

function ocultarFilasParaFTIR(filas) {
    // Definir las filas que se deben ocultar para FTIR
    var filasAOcultar = [
        'Resultados Obtenidos',
        'Unidades', 
        'Incertidumbre expandida Uexp (k=2)',
        'Método de ensayo',
        'Acreditado'
    ];
    
    filas.forEach(function(fila) {
        var primeraCelda = fila.querySelector('td');
        
        if (primeraCelda && filasAOcultar.includes(primeraCelda.textContent.trim())) {
            fila.style.display = 'none';
            
            // MEJORADO: Limpiar Y deshabilitar los inputs de las filas ocultas
            limpiarInputsDeFila(fila);
            
            // OPCIONAL: También deshabilitar para mayor seguridad
            var inputs = fila.querySelectorAll('input, textarea, select');
            inputs.forEach(function(input) {
                input.disabled = true;
            });
        }
        
        // MODIFICAR la fila de "Parámetro medido" para FTIR
        if (primeraCelda && primeraCelda.textContent.trim() === 'Parámetro medido') {
            // Guardar el valor actual del primer input antes de modificar
            var inputs = fila.querySelectorAll('input');
            var valorActual = inputs[0] ? inputs[0].value : '';
            
            // Crear nuevo HTML para la fila con 1 input extendido
            var nuevoHTML = `
                <td>Parámetro medido</td>
                <td colspan="8"><input type="text" name="EAQpramtro_mddo[]" style="width: 100%;" value="${valorActual}"></td>
            `;
            fila.innerHTML = nuevoHTML;
            
            // Marcar que esta fila fue modificada para FTIR
            fila.setAttribute('data-ftir-modified', 'true');
        }
    });
}

function mostrarTodasLasFilas(filas) {
    filas.forEach(function(fila) {
        fila.style.display = '';
        
        var primeraCelda = fila.querySelector('td');
        
        // RESTAURAR la fila de "Parámetro medido" si fue modificada para FTIR
        if (primeraCelda && primeraCelda.textContent.trim() === 'Parámetro medido' && fila.getAttribute('data-ftir-modified') === 'true') {
            // Guardar el valor actual antes de restaurar
            var inputActual = fila.querySelector('input');
            var valorActual = inputActual ? inputActual.value : '';
            
            // Restaurar HTML original con 9 inputs
            var htmlOriginal = `
                <td>Parámetro medido</td>
                <td><input type="text" name="EAQpramtro_mddo[]" value="${valorActual}"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
                <td><input type="text" name="EAQpramtro_mddo[]"></td>
            `;
            fila.innerHTML = htmlOriginal;
            
            // Quitar la marca de modificación
            fila.removeAttribute('data-ftir-modified');
        }
    });
}

function limpiarInputsDeFila(fila) {
    var inputs = fila.querySelectorAll('input, textarea, select');
    inputs.forEach(function(input) {
        if (input.value) {
            console.log('🧹 Limpiando:', input.name, '=', input.value);
        }
        input.value = '';
        
        // También limpiar el atributo name para evitar que se envíe
        // input.removeAttribute('name'); // ← OPCIONAL: más agresivo
    });
}

// ============================================================================
// FUNCIÓN PARA CREAR ELEMENTOS EXTRAS DE FTIR (DRAG & DROP + TEXTAREA)
// ============================================================================
function crearElementosExtrasFTIR(filaIndex) {
    return `
        <div class="ftir-extras" style="display: none;">
            <div style="display: flex; gap: 20px; margin-left: 30%; margin-top: 15px;">
                <!-- Drag and Drop a la izquierda usando tus clases CSS -->
                <div style="flex: 1;">
                    <div class="image-slots">
                        <div class="image-slot" id="eaq-image-container-${filaIndex}">
                            <div class="upload-icon">📁</div>
                            <div class="upload-text">
                                Arrastrar imagen aquí<br>o hacer clic para seleccionar
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Textarea a la derecha usando tu clase CSS -->
                <div style="flex: 1; margin-right: 30%;">
                    <div class="observaciones-area">
                        <textarea name="EAQobservacionesimg[]" rows="6" placeholder="Escribe aquí tus observaciones..."></textarea>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// ============================================================================
// FUNCIÓN ACTUALIZADA agregarTabla() CON INTEGRACIÓN COMPLETA
// ============================================================================
function agregarTabla() {
    var container = document.getElementById("tablas-container");

    // IMPORTANTE: Guardar el valor actual del contador ANTES de usarlo
    const filaActual = contadorFilasEAQ;

    var nuevaTabla = document.createElement('div');
    nuevaTabla.classList.add('dynamic-table');
    nuevaTabla.innerHTML = `
        <table>
            <tr>
                <th>ID Lab</th>
                <td colspan='2'><input type='text' name='EAQidlab[]' oninput='buscarDatos(this)'></td>
                <th>ID Cliente</th>
                <td colspan='2'><input type='text' name='EAQidclient[]'></td>
                <th>Descripción del ítem de ensayo</th>
                <td colspan='2'><input type='text' name='EAQdscrpconidensyo[]'></td>
            </tr>
            <tr class='parameter'>
                <td>Parámetro medido</td>
                <td colspan="8"><input type="text" name="EAQpramtro_mddo[]" style="width: 100%;"></td>
            </tr>
            <tr>
                <td>Resultados Obtenidos</td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
                <td><input type="text" name="EAQrsltds_obtnds[]"></td>
            </tr>
            <tr>
                <td>Unidades</td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
                <td><input type="text" name="EAQunidades[]"></td>
            </tr>
            <tr>
                <td>Incertidumbre expandida Uexp (k=2)</td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
                <td><input type="text" name="EAQincrtdmbrexpnauexspdd[]"></td>
            </tr>
            <tr>
                <td>Método de ensayo</td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
                <td><input type="text" name="EAQmtdo_ensyo[]"></td>
            </tr>
            <tr>
                <td>Acreditado</td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
                <td><input type="text" name="EAQacrdtdo[]"></td>
            </tr>
        </table>
        ${crearElementosExtrasFTIR(filaActual)}
        <button class="delete-button" type="button" onclick="eliminarTabla(this)">Eliminar</button>
    `;

    container.appendChild(nuevaTabla);
    
    // Incrementar contador INMEDIATAMENTE después de usar el valor
    contadorFilasEAQ++;
    
    // Aplicar control de visibilidad a la nueva tabla
    aplicarControlANuevaTabla();
    
    // IMPORTANTE: Usar el mismo índice (filaActual) que se usó para crear el HTML
    setTimeout(() => {
        console.log('🔧 Configurando tabla con índice:', filaActual);
        agregarImagenSlotEAQ(filaActual);
    }, 100);
}

// ============================================================================
// IMPLEMENTACIÓN DE agregarImagenSlotEAQ - MEJORADA CON DEBUGGING PROFUNDO
// ============================================================================
function agregarImagenSlotEAQ(filaIndex) {
    console.log('🔧 Agregando slot EAQ para fila:', filaIndex);
    
    // Buscar el contenedor específico para esta fila
    const imageContainer = document.getElementById(`eaq-image-container-${filaIndex}`);
    
    console.log('🔍 Buscando contenedor:', {
        targetId: `eaq-image-container-${filaIndex}`,
        containerFound: !!imageContainer,
        filaIndex: filaIndex
    });
    
    console.log('🎯 Verificación del sistema:', {
        imageContainer: !!imageContainer,
        ensayoManagers: typeof ensayoManagers !== 'undefined',
        EAQ: ensayoManagers?.EAQ,
        contenidoActual: imageContainer?.innerHTML.length || 0
    });
    
    if (imageContainer && typeof ensayoManagers !== 'undefined' && ensayoManagers.EAQ) {
        console.log('🧹 Limpiando contenedor y creando slot...');
        
        try {
            // IMPORTANTE: Usar crearSlotImagen que incluye los datos data-ensayo y data-fila
            const slotHTML = ensayoManagers.EAQ.crearSlotImagen(filaIndex, imageContainer);
            console.log('✅ Slot HTML creado para fila:', filaIndex);
            
            // Configurar el slot después de un delay
            setTimeout(() => {
                console.log('⚙️ Configurando slot para fila:', filaIndex);
                ensayoManagers.EAQ.configurarSlot(filaIndex);
                
                // Verificar que se configuró correctamente
                setTimeout(() => {
                    const slotConfigurado = document.querySelector(`[data-ensayo="EAQ"][data-fila="${filaIndex}"]`);
                    console.log('🔍 Verificación final slot fila', filaIndex, ':', {
                        slotEncontrado: !!slotConfigurado,
                        tieneEventos: slotConfigurado?.onclick ? 'SÍ' : 'NO',
                        dataEnsayo: slotConfigurado?.getAttribute('data-ensayo'),
                        dataFila: slotConfigurado?.getAttribute('data-fila')
                    });
                }, 200);
            }, 200);
            
            console.log('✅ Slot EAQ configurado para fila:', filaIndex);
        } catch (error) {
            console.error('❌ Error configurando slot para fila', filaIndex, ':', error);
        }
    } else {
        console.error('❌ No se pudo configurar slot EAQ para fila', filaIndex, ':', {
            imageContainer: !!imageContainer,
            ensayoManagers: typeof ensayoManagers !== 'undefined',
            EAQ: ensayoManagers?.EAQ
        });
    }
}

// ============================================================================
// FUNCIÓN PRINCIPAL ACTUALIZADA
// ============================================================================
document.getElementById('tipo_analisis').addEventListener('change', function() {
    var equipoUtilizado = document.getElementById('equipo_utilizado_quimico');
    var metodoPreparacion = document.getElementById('metodo_preparacion_quimico');
    var lugarEjecucion = document.getElementById('lugar_ejecucion_quimico');
    var analista = document.getElementById('analista_quimico');
    
    switch (this.value) {
        case 'ANÁLISIS QUÍMICO POR ESPECTROMETRIA DE EMISIÓN ÓPTICA':
            equipoUtilizado.value = 'Espectrómetro de chispa Q8 Magellan';
            metodoPreparacion.value = 'Procedimiento interno: P-036 Procedimiento de preparación de ítems para análisis químico';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Espectrometría';
            controlarVisibilidadFilas(this.value);
            break;
            
        case 'ANÁLISIS QUÍMICO POR FLUORESCENCIA DE RAYOS X':
            equipoUtilizado.value = 'OXFORD X-MET 7500 - Fluorescencia de Rayos X';
            metodoPreparacion.value = 'Procedimiento interno: P-036 Procedimiento de preparación de ítems para análisis químico';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Espectrometria';
            controlarVisibilidadFilas(this.value);
            break;
            
        case 'ANÁLISIS QUÍMICO POR ESPECTROFOTOMETRÍA DE INFRARROJO FTIR PARA POLIMÉRICOS Y ORGÁNICOS':
            equipoUtilizado.value = 'SHIMADZU IRTracer-100. Fourier Transform Infrared Spectrophotometer';
            metodoPreparacion.value = 'Procedimiento interno: P-036 Procedimiento de preparación de ítems para análisis químico';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Espectrometria';
            controlarVisibilidadFilas(this.value);
            break;
            
        default:
            equipoUtilizado.value = '';
            metodoPreparacion.value = '';
            lugarEjecucion.value = '';
            analista.value = '';
            controlarVisibilidadFilas('');
            break;
    }
});

// Función que se llama cada vez que se añade una nueva tabla
function aplicarControlANuevaTabla() {
    var tipoAnalisisActual = document.getElementById('tipo_analisis').value;
    controlarVisibilidadFilas(tipoAnalisisActual);
}

function buscarDatos(input) {
    var idLab = input.value;
    var container = input.closest('.dynamic-table');

    if (idLab.length > 0) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "buscar_ensayo.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var datos = JSON.parse(xhr.responseText);
                    if (datos) {
                        container.querySelector('input[name="EAQidclient[]"]').value = datos.id_cliente || '';
                        container.querySelector('input[name="EAQdscrpconidensyo[]"]').value = datos.descripcion_item_ensayo || '';
                        
                        // MODIFICACIÓN: Solo llenar inputs VISIBLES
                        var inputsMetodo = container.querySelectorAll('input[name^="EAQmtdo_ensyo[]"]');
                        inputsMetodo.forEach(function(input) {
                            // Solo llenar si la fila padre está visible
                            var fila = input.closest('tr');
                            if (fila && fila.style.display !== 'none') {
                                input.value = datos.metodo_de_ensayo || '';
                            }
                        });
                        
                        var inputsAcreditado = container.querySelectorAll('input[name^="EAQacrdtdo[]"]');
                        inputsAcreditado.forEach(function(input) {
                            // Solo llenar si la fila padre está visible
                            var fila = input.closest('tr');
                            if (fila && fila.style.display !== 'none') {
                                input.value = datos.acreditado || '';
                            }
                        });
                        
                        // Asignar las observaciones al textarea correspondiente
                        var obsTextarea = document.getElementById("EAQobservaciones_laboratorio");
                        if (obsTextarea) {
                            obsTextarea.value = datos.observaciones_laboratorio || "";
                        }
                    } else {
                        limpiarCampos(container);
                    }
                } catch (e) {
                    console.error("Error parsing response:", e);
                }
            }
        };
        xhr.send("id_lab=" + idLab);
    } else {
        limpiarCampos(container);
    }
}

function limpiarCampos(container) {
    container.querySelector('input[name="id_cliente"]').value = '';
    container.querySelector('input[name="descripcion_item_ensayo"]').value = '';
    container.querySelectorAll('input[name^="metodo_de_ensayo"]').forEach(function(input) {
        input.value = '';
    });
    container.querySelectorAll('input[name^="acreditado"]').forEach(function(input) {
        input.value = '';
    });
}

function eliminarTabla(button) {
    var container = button.parentElement;
    container.remove();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[name="EAQidlab"]').forEach(function(input) {
        input.addEventListener('input', function() {
            buscarDatos(this);
        });
    });
});


function limpiarCampos(fila) {
    fila.cells[1].children[0].value = "";
    fila.cells[2].children[0].value = "";
    fila.cells[7].children[0].value = "";
    fila.cells[8].children[0].value = "";
}

function agregarFilaEnsayo() {
    var tabla = document.getElementById("tabla-ensayo");
    var fila = tabla.insertRow(-1);
    
    var celda1 = fila.insertCell(0);
    var celda2 = fila.insertCell(1);
    var celda3 = fila.insertCell(2);
    var celda4 = fila.insertCell(3);
    var celda5 = fila.insertCell(4);
    var celda6 = fila.insertCell(5);
    var celda7 = fila.insertCell(6);
    var celda8 = fila.insertCell(7);
    var celda9 = fila.insertCell(8);
    
    celda1.innerHTML = '<input type="text" name="REAA247idlab" placeholder="ID Lab" oninput="llamarDatos(this)">';
    celda2.innerHTML = '<input type="text" name="REAA247idclint" placeholder="ID Cliente">';
    celda3.innerHTML = '<input type="text" nbame="REAA247dscrpcnensyo" placeholder="Descripción del ítem de ensayo">';
    celda4.innerHTML = '<input type="text" name="REAA247prmtrmddo" placeholder="Parámetro medido">';
    celda5.innerHTML = '<input type="text" name="REAA247unidads" placeholder="Unidades">';
    celda6.innerHTML = '<input type="text" name="REAA247rsltdsotnds" placeholder="Resultados obtenidos">';
    celda7.innerHTML = '<input type="text" name="REAA247incrtdmbre" placeholder="Incertidumbre expandida Uexp (k=2)">';
    celda8.innerHTML = '<input type="text" name="REAA247mtdensyo" placeholder="Método de ensayo">';
    celda9.innerHTML = '<input type="text" name="REAA247acrdtado"placeholder="Acreditado">';
}

function eliminarUltimaFila() {
    var tabla = document.getElementById("tabla-ensayo");
    var rowCount = tabla.rows.length;
    if (rowCount > 3) { // Mantener la fila de encabezado y al menos una fila de datos
        tabla.deleteRow(rowCount - 1);
    }
}

function llamarDatosResultadoDensidad(input) {
    console.log(input.value);
    var id_lab = input.value.trim();
    var fila = input.closest('tr');  // Obtener la fila actual
    
    if (id_lab !== "") {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "buscar_resultados_densidad.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var datos = JSON.parse(xhr.responseText);
                
                if (Object.keys(datos).length > 0) {
                    fila.cells[1].children[0].value = datos.id_cliente || "";
                    fila.cells[2].children[0].value = datos.descripcion_item_ensayo || "";
                    fila.cells[7].children[0].value = datos.metodo_de_ensayo || "";
                    fila.cells[8].children[0].value = datos.acreditado || "";
                    // Asignar las observaciones al textarea correspondiente
                    document.getElementById("observacionesLaboratorio").value = datos.observaciones_laboratorio || "";
                } else {
                    limpiarCampos(fila);
                }
            }
        };
        xhr.send("id_lab=" + encodeURIComponent(id_lab));
    } else {
        limpiarCampos(fila);
    }
    console.log(input.value);
}



function llamarDatosResultadoMicroestructural(input) {
    var id_lab = input.value.trim();
    var fila = input.closest('tr');  // Obtener la fila actual
    
    if (id_lab !== "") {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "buscar_microestructural_1.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var datos = JSON.parse(xhr.responseText);
                
                if (Object.keys(datos).length > 0) {
                    fila.cells[1].children[0].value = datos.id_cliente || "";
                    fila.cells[2].children[0].value = datos.descripcion_item_ensayo || "";
                    fila.cells[7].children[0].value = datos.metodo_de_ensayo || "";
                    fila.cells[8].children[0].value = datos.acreditado || "";
                    // Asignar las observaciones al textarea correspondiente
                    document.getElementById("REMEMFobservaciones_laboratorio").value = datos.observaciones_laboratorio || "";
                } else {
                    limpiarCampos(fila);
                }
            }
        };
        xhr.send("id_lab=" + encodeURIComponent(id_lab));
    } else {
        limpiarCampos(fila);
    }
}


function previewImages(event) {
    const previewContainer = document.getElementById('preview-container');
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgContainer = document.createElement('div');
            imgContainer.classList.add('img-container');

            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'Preview Image';
            img.style.maxWidth = '500px'; 
            img.style.margin = '5px';

            const removeButton = document.createElement('button');
            removeButton.classList.add('remove-button');
            removeButton.innerText = 'X';
            removeButton.onclick = function() {
                imgContainer.remove();
            };

            imgContainer.appendChild(img);
            imgContainer.appendChild(removeButton);
            previewContainer.appendChild(imgContainer);
        };
        reader.readAsDataURL(file);
    }
}


// Función para llenar campos del formulario de Ensayo Metalográfico
document.getElementById('tipo_ensayo_metalografico').addEventListener('change', function() {
    var equipoUtilizado = document.getElementById('equipo_utilizado_metalografico');
    var metodoPreparacion = document.getElementById('metodo_preparacion_metalografico');
    var lugarEjecucion = document.getElementById('lugar_ejecucion_metalografico');
    var analista = document.getElementById('analista_metalografico');

    switch (this.value) {
        case 'ENSAYO METALOGRÁFICO - EVALUACIÓN MICROESTRUCTURAL':
            equipoUtilizado.value = 'Microscopio Metalográfico AXIO Observer Z1.m';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO METALOGRÁFICO - EVALUACIÓN DE MICROESTRUCTURA DE GRAFITO':
            equipoUtilizado.value = 'Microscopio Metalográfico AXIO Observer Z1.m';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO METALOGRÁFICO - TAMAÑO DE GRANO':
            equipoUtilizado.value = 'Microscopio Metalográfico AXIO Observer Z1.m';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO METALOGRÁFICO - IDENTIFICACIÓN DE FASES Y MICROCONSTITUYENTES':
            equipoUtilizado.value = 'Microscopio Metalográfico AXIO Observer Z1.m';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO METALOGRÁFICO - ESPESOR DE CAPA DECARBURADA':
            equipoUtilizado.value = 'Microscopio Metalográfico AXIO Observer Z1.m';
            metodoPreparacion.value = 'Procedimiento interno: P-031 Procedimiento del manejo de la desbastadora y pulidora metalográfica y preparación de ítems de ensayo';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        case 'ENSAYO MACROATAQUE':
            equipoUtilizado.value = 'Lijadoras';
            metodoPreparacion.value = 'Preparación corte, desbaste y pulido';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Ensayos Metalografia';
            break;
        default:
            equipoUtilizado.value = '';
            metodoPreparacion.value = '';
            lugarEjecucion.value = '';
            analista.value = '';
            break;
    }
});




function agregarFilaMicroestructural() {
    const table = document.getElementById('tabla-resultado-microestructural').getElementsByTagName('tbody')[0];
    const newRow = table.insertRow();
    const filaActual = contadorFilasSTEM;
    contadorFilasSTEM++;
    
    console.log('🔧 Creando fila STEM/REEM:', filaActual);
    
    // Crear las 11 celdas
    for (let i = 0; i < 11; i++) {
        const newCell = newRow.insertCell(i);
        
        if (i === 0) {
            newCell.innerHTML = '<input type="text" name="REEMidlab[]" style="width: 100%;" oninput="llamarDatosResultadoMicroestructural(this)">';
        } else if (i === 1) {
            newCell.innerHTML = '<input type="text" name="REEMidclient[]" style="width: 100%;">';
        } else if (i === 2) {
            newCell.innerHTML = '<input type="text" name="REEMdscrpcinensyo[]" style="width: 100%;">';
        } else if (i === 3) {
            newCell.innerHTML = '<input type="text" name="REEMprmtromdido[]" style="width: 100%;">';
        } else if (i === 4) {
            newCell.innerHTML = '<input type="text" name="REEMunidadades[]" style="width: 100%;">';
        } else if (i === 5) {
            newCell.innerHTML = '<input type="text" name="REEMrsultdsobtnds[]" style="width: 100%;">';
        } else if (i === 6) {
            newCell.innerHTML = '<input type="text" name="REEMincrtdmbrexpnauexspdd[]" style="width: 100%;">';
        } else if (i === 7) {
            newCell.innerHTML = '<input type="text" name="REEMmtdoensyo[]" style="width: 100%;">';
        } else if (i === 8) {
            newCell.innerHTML = '<input type="text" name="REEMacredi[]" style="width: 100%;">';
        } else if (i === 9) {
            // COLUMNA DE IMAGEN - USAR LA NUEVA CLASE
            newCell.innerHTML = ensayoManagers.STEM.crearSlotImagen(filaActual);
            setTimeout(() => ensayoManagers.STEM.configurarSlot(filaActual), 100);
        } else if (i === 10) {
            // OBSERVACIONES
            newCell.innerHTML = '<textarea name="REEMobservacionesimg[]" rows="6" class="obs-textarea" placeholder="Escribe aquí tus observaciones..."></textarea>';
        }
    }
    
    console.log('✅ Fila STEM/REEM creada completamente');
}

function eliminarFilaMicroestructural() {
    const table = document.getElementById('tabla-resultado-microestructural').getElementsByTagName('tbody')[0];
    if (table.rows.length > 1) {
        table.deleteRow(-1);
    } else {
        alert('No se puede eliminar la última fila.');
    }
}

// Función para llenar campos del formulario de Ensayo de Densidad
document.getElementById('tipo_ensayo_densidad').addEventListener('change', function() {
    var equipoUtilizado = document.getElementById('equipo_utilizado_densidad');
    var metodoPreparacion = document.getElementById('metodo_preparacion_densidad');
    var lugarEjecucion = document.getElementById('lugar_ejecucion_densidad');
    var analista = document.getElementById('analista_densidad');

    switch (this.value) {
        case 'METODO1':
            equipoUtilizado.value = 'Balanza Santorius Quintix - Certificado de calibración 23342 LM';
            metodoPreparacion.value = 'Ítem suministrado y preparado por el cliente';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Polimeros';
            break;
            case 'Indice De Fluidez':
            equipoUtilizado.value = 'Balanza Santorius Quintix - Certificado de calibración 23342 LM';
            metodoPreparacion.value = 'Ítem suministrado y preparado por el cliente';
            lugarEjecucion.value = 'Centro de Materiales y Ensayos - Laboratorio de Polimeros';
            break;
        default:
            equipoUtilizado.value = '';
            metodoPreparacion.value = '';
            lugarEjecucion.value = '';
            analista.value = '';
            break;
    }
});

function llamarDatosBuscarEnsayoDensidad(input) {
    var id_lab = input.value.trim();
    var fila = input.closest('tr');  // Obtener la fila actual
    
    if (id_lab !== "") {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "buscar_ensayo_densidad.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var datos = JSON.parse(xhr.responseText);
                
                if (Object.keys(datos).length > 0) {
                    fila.cells[1].children[0].value = datos.id_cliente || "";
                    fila.cells[2].children[0].value = datos.descripcion_item_ensayo || "";
                    fila.cells[7].children[0].value = datos.metodo_de_ensayo || "";
                    fila.cells[8].children[0].value = datos.acreditado || "";
                    // Asignar las observaciones al textarea correspondiente
                    document.getElementById("STEDobservaciones_laboratorio").value = datos.observaciones_laboratorio || "";
                } else {
                    limpiarCampos(fila);
                }
            }
        };
        xhr.send("id_lab=" + encodeURIComponent(id_lab));
    } else {
        limpiarCampos(fila);
    }
}

function agregarFilaDensidad() {
    const table = document.getElementById('tabla-resultado-densidad').getElementsByTagName('tbody')[0];
    const newRow = table.insertRow();
    const filaActual = contadorFilasSTED;
    contadorFilasSTED++;
    
    console.log('🔧 Creando fila STED/RED:', filaActual);
    
    // Crear las 11 celdas
    for (let i = 0; i < 11; i++) {
        const newCell = newRow.insertCell(i);
        
        if (i === 0) {
            newCell.innerHTML = '<input type="text" name="REDidlab[]" style="width: 100%;" oninput="llamarDatosBuscarEnsayoDensidad(this)">';
        } else if (i === 1) {
            newCell.innerHTML = '<input type="text" name="REDidclient[]" style="width: 100%;">';
        } else if (i === 2) {
            newCell.innerHTML = '<input type="text" name="REDdescrip[]" style="width: 100%;">';
        } else if (i === 3) {
            newCell.innerHTML = '<input type="text" name="REDpramtromddo[]" style="width: 100%;">';
        } else if (i === 4) {
            newCell.innerHTML = '<input type="text" name="REDunidades[]" style="width: 100%;">';
        } else if (i === 5) {
            newCell.innerHTML = '<input type="text" name="REDrsltdsobtndos[]" style="width: 100%;">';
        } else if (i === 6) {
            newCell.innerHTML = '<input type="text" name="REDincertid[]" style="width: 100%;">';
        } else if (i === 7) {
            newCell.innerHTML = '<input type="text" name="REDmtdoensyo[]" style="width: 100%;">';
        } else if (i === 8) {
            newCell.innerHTML = '<input type="text" name="REDacredit[]" style="width: 100%;">';
        } else if (i === 9) {
            // COLUMNA DE IMAGEN - USAR LA NUEVA CLASE
            newCell.innerHTML = ensayoManagers.STED.crearSlotImagen(filaActual);
            setTimeout(() => ensayoManagers.STED.configurarSlot(filaActual), 100);
        } else if (i === 10) {
            // OBSERVACIONES - NOTA: Usas RDEobservacionesimg[] en el HTML original
            newCell.innerHTML = '<textarea name="RDEobservacionesimg[]" rows="6" class="obs-textarea" placeholder="Escribe aquí tus observaciones..."></textarea>';
        }
    }
    
    console.log('✅ Fila STED/RED creada completamente');
}

function fetchDataguardardatos (input){
    
}


function eliminarFilaDensidad() {
    const table = document.getElementById('tabla-resultado-densidad').getElementsByTagName('tbody')[0];
    if (table.rows.length > 1) {
        table.deleteRow(-1);
    } else {
        alert('No se puede eliminar la última fila.');
    }
}

function configurarSlotsIniciales() {
    console.log('🔧 Configurando slots iniciales...');
    
    // ETT/RDE - tabla #resultado-ensayo
    const slotETT = document.querySelector('#resultado-ensayo .image-slot[data-slot="1"]');
    if (slotETT) {
        slotETT.setAttribute('data-ensayo', 'ETT');
        slotETT.setAttribute('data-fila', '0');
        ensayoManagers.ETT.configurarSlot(0);
        ensayoManagers.ETT.crearInputFile(0);
        console.log('✅ Slot inicial ETT configurado');
    }
    
    // EDD/REDE - tabla con tbody #result-body
    const slotEDD = document.querySelector('#result-body .image-slot[data-slot="1"]');
    if (slotEDD) {
        slotEDD.setAttribute('data-ensayo', 'EDD');
        slotEDD.setAttribute('data-fila', '0');
        ensayoManagers.EDD.configurarSlot(0);
        ensayoManagers.EDD.crearInputFile(0);
        console.log('✅ Slot inicial EDD configurado');
    }
    
    // STEM/REEM - tabla #tabla-resultado-microestructural
    const slotSTEM = document.querySelector('#tabla-resultado-microestructural .image-slot[data-slot="1"]');
    if (slotSTEM) {
        slotSTEM.setAttribute('data-ensayo', 'STEM');
        slotSTEM.setAttribute('data-fila', '0');
        ensayoManagers.STEM.configurarSlot(0);
        ensayoManagers.STEM.crearInputFile(0);
        console.log('✅ Slot inicial STEM configurado');
    }
    
    // STED/RED - tabla #tabla-resultado-densidad
    const slotSTED = document.querySelector('#tabla-resultado-densidad .image-slot[data-slot="1"]');
    if (slotSTED) {
        slotSTED.setAttribute('data-ensayo', 'STED');
        slotSTED.setAttribute('data-fila', '0');
        ensayoManagers.STED.configurarSlot(0);
        ensayoManagers.STED.crearInputFile(0);
        console.log('✅ Slot inicial STED configurado');
    }
    // aca deberia ir el EAQ por el momento no l ohago por el ftr
}
// ============================================================================
// INICIALIZACIÓN
// ============================================================================
$(document).ready(function() {
    console.log('🔧 Inicializando sistema de imágenes para ensayos...');
    
    // Configurar slots iniciales después de un pequeño delay
    setTimeout(() => {
        configurarSlotsIniciales();
    }, 500);
    
    // Debug después de 3 segundos
    setTimeout(() => {
        console.log('🔍 Debug del sistema:');
        Object.values(ensayoManagers).forEach(manager => manager.debugear());
    }, 3000);
    
    console.log('✅ Sistema de imágenes inicializado');
});

console.log('✅ JavaScript completo cargado');

function cargarObservaciones() {
    const observacionesDiv = document.getElementById('observaciones');
    const observacionesGuardadas = localStorage.getItem('observaciones');
    if (observacionesGuardadas) {
        observacionesDiv.innerHTML = observacionesGuardadas;
        const parrafos = observacionesDiv.querySelectorAll('p');
        parrafos.forEach(p => p.contentEditable = true);
    }
}


// Función para agregar una nueva observación
        function agregarObservacion() {
            const observacionesDiv = document.getElementById('observaciones');
            const parrafos = observacionesDiv.querySelectorAll('p');
            const ultimoNumero = parrafos.length > 0 ? parseInt(parrafos[parrafos.length - 1].innerText.split('.')[0]) : 0;
            
            const nuevoParrafo = document.createElement('p');
            nuevoParrafo.textContent = (ultimoNumero + 1) + '. ';
            observacionesDiv.appendChild(nuevoParrafo);
            
            // Posicionar el cursor en el nuevo párrafo
            const selection = window.getSelection();
            const range = document.createRange();
            range.setStart(nuevoParrafo, 1);
            range.collapse(true);
            selection.removeAllRanges();
            selection.addRange(range);
        }
        
        // Función para eliminar la última observación
        function eliminarObservacion() {
            const observacionesDiv = document.getElementById('observaciones');
            const parrafos = observacionesDiv.querySelectorAll('p');
            
            if (parrafos.length > 0) {
                observacionesDiv.removeChild(parrafos[parrafos.length - 1]);
            }
        }
        
        // Función para preparar las observaciones antes de enviar el formulario
        function prepararObservaciones() {
            const observacionesDiv = document.getElementById('observaciones');
            const parrafos = observacionesDiv.querySelectorAll('p');
            let textoObservaciones = '';
            
            // Si no hay párrafos, capturar todo el contenido
            if (parrafos.length === 0) {
                textoObservaciones = observacionesDiv.innerText.trim();
            } else {
                parrafos.forEach(p => {
                    textoObservaciones += p.innerText.trim() + "\n";
                });
            }
            
            // Asigna el texto completo al input oculto
            document.getElementById('observaciones_hidden').value = textoObservaciones;
            
            // Para debug: mostrar lo que se está guardando
            console.log("Texto guardado:", textoObservaciones);
            
            return true;
        }

  function descargarExcel() {
    window.location.href = '../excel/excel_descargar_F055.php';
  }
  function subirExcel() {
    document.getElementById('archivoExcel').click();
  }

function enviarArchivo(input) {
  if (input.files.length > 0) {
    const archivo = input.files[0];
    const formData = new FormData();
    formData.append('archivo', archivo);

    fetch('../excel/excel_subir_F055.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.length > 0) {
        llenarTablaConDatos(data);
      } else {
        alert("El archivo está vacío.");
      }
    })
    .catch(error => {
      alert('Hubo un error al subir el archivo.');
    });
  }
}

function llenarTablaConDatos(datos) {
    const maxColumnasPorTabla = 9;
    const container = document.getElementById("tablas-container");
    const tablasExistentes = document.querySelectorAll('.dynamic-table');

    if (tablasExistentes.length === 0) {
        alert('No se encontró ninguna tabla preexistente.');
        return;
    }

    let tablaActual;
    let tablaIndex = 0;

    for (let i = 0; i < datos.length; i += maxColumnasPorTabla) {
        const bloque = datos.slice(i, i + maxColumnasPorTabla);

        // Utilizar la primera tabla ya existente para el primer bloque
        if (tablaIndex === 0) {
            tablaActual = tablasExistentes[0];
        } else {
            // Crear nueva tabla solo para los bloques siguientes
            agregarTabla();
            const nuevasTablas = container.querySelectorAll('.dynamic-table');
            tablaActual = nuevasTablas[nuevasTablas.length - 1];
        }

        const filaParametro = encontrarFilaPorTexto('Parámetro medido', tablaActual);
        const filaResultados = encontrarFilaPorTexto('Resultados Obtenidos', tablaActual);
        const filaUnidades = encontrarFilaPorTexto('Unidades', tablaActual);
        const filaIncertidumbre = encontrarFilaPorTexto('Incertidumbre expandida', tablaActual);

        if (!filaParametro || !filaResultados || !filaUnidades || !filaIncertidumbre) {
            alert('No se encontraron todas las filas necesarias en la tabla.');
            return;
        }

        const inputsParametro = filaParametro.querySelectorAll('input[name="EAQpramtro_mddo[]"]');
        const inputsResultados = filaResultados.querySelectorAll('input[name="EAQrsltds_obtnds[]"]');
        const inputsUnidades = filaUnidades.querySelectorAll('input[name="EAQunidades[]"]');
        const inputsIncertidumbre = filaIncertidumbre.querySelectorAll('input[name="EAQincrtdmbrexpnauexspdd[]"]');

        bloque.forEach((fila, index) => {
            if (inputsParametro[index]) inputsParametro[index].value = fila[0] || '';
            if (inputsResultados[index]) inputsResultados[index].value = fila[1] || '';
            if (inputsUnidades[index]) inputsUnidades[index].value = fila[2] || '';
            if (inputsIncertidumbre[index]) inputsIncertidumbre[index].value = fila[3] || '';
        });

        tablaIndex++;
    }
}

function encontrarFilaPorTexto(texto, tabla) {
    const filas = tabla.querySelectorAll('tr');
    for (let fila of filas) {
        const primeraCelda = fila.querySelector('td');
        if (primeraCelda && primeraCelda.textContent.includes(texto)) {
            return fila;
        }
    }
    return null;
}

class FormImageUploader {
    constructor() {
        this.maxFileSize = 5 * 1024 * 1024; // 5MB
        this.allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        this.isDragging = false; // Flag para controlar drag state
        this.init();
    }

    init() {
        console.log('Inicializando Form Image Uploader...');
        
        const containers = document.querySelectorAll('.image-upload-container');
        console.log('Contenedores encontrados:', containers.length);
        
        containers.forEach(container => {
            this.setupContainer(container);
        });
        
        // NUEVO: Configurar slots individuales que no estén en contenedores
        const individualSlots = document.querySelectorAll('.image-slot:not(.image-upload-container .image-slot)');
        console.log('Slots individuales encontrados:', individualSlots.length);
        
        individualSlots.forEach(slot => {
            this.setupIndividualSlot(slot, 'ETT'); // Por defecto ETT
        });
    }

    setupContainer(container) {
        const ensayo = container.dataset.ensayo;
        const slots = container.querySelectorAll('.image-slot');
        const fileSelector = container.querySelector('input[type="file"]:not([name])'); // El input sin name
        
        console.log(`Configurando ${ensayo} con ${slots.length} slots`);

        if (!fileSelector) {
            console.error('No se encontró file selector en', container);
            return;
        }

        // Configurar cada slot
        slots.forEach((slot) => {
            const slotNumber = parseInt(slot.dataset.slot);
            
            // Click para seleccionar archivo - SOLO si no estamos en drag mode
            slot.addEventListener('click', (e) => {
                console.log('Click en slot', slotNumber, 'isDragging:', this.isDragging);
                
                // Prevenir click si acabamos de hacer drag & drop
                if (this.isDragging) {
                    e.preventDefault();
                    return;
                }
                
                if (!slot.classList.contains('has-image')) {
                    container.activeSlot = slot;
                    container.activeSlotNumber = slotNumber;
                    fileSelector.click();
                }
            });

            // Eventos de drag and drop
            slot.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.stopPropagation();
                slot.classList.add('dragover');
                this.isDragging = true;
            });

            slot.addEventListener('dragleave', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // Solo remover dragover si realmente salimos del elemento
                if (!slot.contains(e.relatedTarget)) {
                    slot.classList.remove('dragover');
                    // Delay para resetear isDragging
                    setTimeout(() => {
                        this.isDragging = false;
                    }, 100);
                }
            });

            slot.addEventListener('drop', (e) => {
                e.preventDefault();
                e.stopPropagation();
                slot.classList.remove('dragover');
                
                console.log('Drop en slot', slotNumber);
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    this.processFile(files[0], slot, ensayo, slotNumber);
                }
                
                // Resetear flag después de un pequeño delay
                setTimeout(() => {
                    this.isDragging = false;
                }, 200);
            });

            // Prevenir comportamiento por defecto en dragenter
            slot.addEventListener('dragenter', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.isDragging = true;
            });
        });

        // Evento del selector de archivos
        fileSelector.addEventListener('change', (e) => {
            console.log('File selector change');
            const files = e.target.files;
            if (files.length > 0 && container.activeSlot) {
                const slot = container.activeSlot;
                const slotNumber = container.activeSlotNumber;
                this.processFile(files[0], slot, ensayo, slotNumber);
            }
            
            // Limpiar
            fileSelector.value = '';
            delete container.activeSlot;
            delete container.activeSlotNumber;
        });
    }

    // NUEVO: Método para configurar slots individuales (para las nuevas filas)
    setupIndividualSlot(slot, ensayo = 'ETT') {
        console.log('Configurando slot individual para', ensayo);
        
        // Click para seleccionar archivo
        slot.addEventListener('click', (e) => {
            if (this.isDragging) {
                e.preventDefault();
                return;
            }
            
            if (!slot.classList.contains('has-image')) {
                // Crear input temporal para este slot
                const tempInput = document.createElement('input');
                tempInput.type = 'file';
                tempInput.accept = 'image/*';
                tempInput.style.display = 'none';
                
                tempInput.addEventListener('change', (e) => {
                    const files = e.target.files;
                    if (files.length > 0) {
                        this.processFileForSlot(files[0], slot, ensayo);
                    }
                    // Remover input temporal
                    tempInput.remove();
                });
                
                document.body.appendChild(tempInput);
                tempInput.click();
            }
        });

        // Eventos de drag and drop
        slot.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            slot.classList.add('dragover');
            this.isDragging = true;
        });

        slot.addEventListener('dragleave', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            if (!slot.contains(e.relatedTarget)) {
                slot.classList.remove('dragover');
                setTimeout(() => {
                    this.isDragging = false;
                }, 100);
            }
        });

        slot.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            slot.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                this.processFileForSlot(files[0], slot, ensayo);
            }
            
            setTimeout(() => {
                this.isDragging = false;
            }, 200);
        });

        slot.addEventListener('dragenter', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.isDragging = true;
        });
    }

    processFile(file, slot, ensayo, slotNumber) {
        console.log(`Procesando: ${file.name} para ${ensayo} slot ${slotNumber}`);
        
        // Validar archivo
        if (!this.validateFile(file, slot)) {
            return;
        }

        // Mostrar vista previa
        this.showPreview(file, slot);
        
        // Asignar archivo al input real del formulario
        this.assignFileToForm(file, ensayo, slotNumber);
        
        // Mostrar mensaje de éxito
        this.showMessage(slot, 'Imagen lista para enviar', 'success');
    }

    // NUEVO: Procesar archivo para slot individual
    processFileForSlot(file, slot, ensayo) {
        console.log(`Procesando archivo para slot individual: ${file.name}`);
        
        // Validar archivo
        if (!this.validateFile(file, slot)) {
            return;
        }

        // Mostrar vista previa
        this.showPreview(file, slot);
        
        // Encontrar el índice de la fila
        const row = slot.closest('tr');
        const table = row.closest('table');
        const rowIndex = Array.from(table.querySelectorAll('tbody tr')).indexOf(row);
        
        // Crear nombre del input según tu patrón: ETT_imagen_[index]
        const inputName = `${ensayo}_imagen_${rowIndex}`;
        
        // Crear o encontrar el input real del formulario
        let targetInput = document.querySelector(`input[name="${inputName}"]`);
        
        if (!targetInput) {
            // Crear el input si no existe
            targetInput = document.createElement('input');
            targetInput.type = 'file';
            targetInput.name = inputName;
            targetInput.style.display = 'none';
            targetInput.accept = 'image/*';
            
            // Agregar al form
            const form = document.getElementById('form') || document.querySelector('form');
            if (form) {
                form.appendChild(targetInput);
            }
        }
        
        // Asignar archivo al input
        const dt = new DataTransfer();
        dt.items.add(file);
        targetInput.files = dt.files;
        
        console.log(`Archivo asignado a ${inputName}`);
        
        // Mostrar mensaje de éxito
        this.showMessage(slot, 'Imagen lista para enviar', 'success');
    }

    validateFile(file, slot) {
        if (!this.allowedTypes.includes(file.type)) {
            this.showMessage(slot, 'Tipo no permitido', 'error');
            return false;
        }

        if (file.size > this.maxFileSize) {
            this.showMessage(slot, 'Muy grande (máx 5MB)', 'error');
            return false;
        }

        return true;
    }

    showPreview(file, slot) {
        const reader = new FileReader();
        reader.onload = (e) => {
            slot.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="remove-image" onclick="formUploader.removeImage(this)">×</button>
                <div class="image-name">${file.name}</div>
            `;
            slot.classList.add('has-image');
            slot.classList.add('image-ready');
        };
        reader.readAsDataURL(file);
    }

    assignFileToForm(file, ensayo, slotNumber) {
        // Buscar el input real del formulario
        const targetInput = document.querySelector(`input[name="${ensayo}_imagen_${slotNumber}"]`);
        
        if (targetInput) {
            // Crear un nuevo FileList con el archivo
            const dt = new DataTransfer();
            dt.items.add(file);
            targetInput.files = dt.files;
            
            console.log(`Archivo asignado a ${ensayo}_imagen_${slotNumber}`);
        } else {
            console.error(`No se encontró input con name="${ensayo}_imagen_${slotNumber}"`);
        }
    }

    removeImage(button) {
        const slot = button.closest('.image-slot');
        const container = slot.closest('.image-upload-container');
        
        if (container) {
            // Lógica para contenedores (tu código original)
            const ensayo = container.dataset.ensayo;
            const slotNumber = parseInt(slot.dataset.slot);
            
            console.log(`Removiendo imagen del slot ${slotNumber}`);
            
            // Limpiar el input del formulario
            const targetInput = document.querySelector(`input[name="${ensayo}_imagen_${slotNumber}"]`);
            if (targetInput) {
                targetInput.value = '';
            }
        } else {
            // NUEVO: Lógica para slots individuales
            const row = slot.closest('tr');
            const table = row.closest('table');
            const rowIndex = Array.from(table.querySelectorAll('tbody tr')).indexOf(row);
            
            console.log(`Removiendo imagen del slot individual fila ${rowIndex}`);
            
            const targetInput = document.querySelector(`input[name="ETT_imagen_${rowIndex}"]`);
            if (targetInput) {
                targetInput.value = '';
                // Remover el input si fue creado dinámicamente
                targetInput.remove();
            }
        }
        
        // Restaurar slot
        this.resetSlot(slot);
    }

    showMessage(slot, message, type) {
        // Remover mensajes anteriores
        const existing = slot.querySelector('.error-message, .success-message');
        if (existing) existing.remove();

        // Nuevo mensaje
        const messageDiv = document.createElement('div');
        messageDiv.className = type === 'error' ? 'error-message' : 'success-message';
        messageDiv.textContent = message;
        slot.appendChild(messageDiv);

        // Remover después de 3 segundos
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.remove();
            }
        }, 3000);
    }

    resetSlot(slot) {
        slot.innerHTML = `
            <div class="upload-icon">📁</div>
            <div class="upload-text">
                Arrastrar imagen aquí<br>o hacer clic para seleccionar
            </div>
        `;
        slot.classList.remove('has-image');
        slot.classList.remove('image-ready');
    }
}

function limpiarInputsOcultosAntesDeEnvio() {
    console.log('🧹 Limpiando inputs ocultos antes del envío...');
    
    // Buscar todas las filas ocultas
    var filasOcultas = document.querySelectorAll('tr[style*="display: none"], tr[style*="display:none"]');
    
    filasOcultas.forEach(function(fila) {
        var inputs = fila.querySelectorAll('input, textarea, select');
        inputs.forEach(function(input) {
            if (input.value) {
                console.log('🗑️ Limpiando input oculto:', input.name, '=', input.value);
                input.value = '';
            }
        });
    });
    
    console.log('✅ Limpieza completada');
}