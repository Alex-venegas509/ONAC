<?php
session_start();
?>
<?php
include_once("../encabezado/encabezado.php");

$host = 'localhost';
$usuario = 'root';  
$password = '';     
$database = 'sena'; 

$conn = new mysqli($host, $usuario, $password, $database);

$sql_select = "SELECT campo, etiqueta FROM etiquetas_campo_c";
$result = $conn->query($sql_select);
$etiquetas = [];
while ($row = $result->fetch_assoc()) {
    $etiquetas[$row['campo']] = $row['etiqueta'];
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Equipo</title>
    <link rel="stylesheet" href="css/nuevoComputo.css">
</head>
<body>


<style>
    .form-group {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}
.form-group p {
    margin: 0;
    margin-right: 10px;
    width: 150px; 
}
.form-group input {
    flex: 1;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #dddddd;
}

.if-parrafo  h3 {
    display: flex;
    width: 100%;
    background-color: rgb(4, 216, 4);
    color: rgb(15, 2, 2); 
    padding: 10px; 
    
}


.if-parrafosix  h3 {
    display: flex;
    width: 100%;
    background-color: rgba(108, 255, 108, 0.61);
    color: rgb(15, 2, 2); 
    padding: 10px; 
    
}
   
   

.mi-boton {
    background-color: rgb(4, 216, 4); 
    border: none; 
    color: white; 
    padding: 15px 32px; 
    text-align: center; 
    text-decoration: none; 
    display: inline-block; 
    font-size: 16px; 
    margin: 4px 2px; 
    cursor: pointer; 
    border-radius: 4px; 
    transition: background-color 0.3s; 
}

.mi-boton:hover {
    background-color: #45a049; 
}

.mi-boton:active {
    background-color: #3e8e41; 
}

.mi-six {
    background-color: rgba(108, 255, 108, 0.61); 
    border: none; 
    color: black; 
    padding: 15px 32px; 
    text-align: center; 
    text-decoration: none; 
    display: inline-block; 
    font-size: 16px; 
    margin: 4px 2px; 
    cursor: pointer; 
    border-radius: 4px; 
    transition: background-color 0.3s; 
}

.mi-six:hover {
    background-color: #31ee3b; 
}

.mi-six:active {
    background-color: rgba(108, 255, 108, 0.61); 
}

a.regresar-boton2 {
    display: inline-block;
    padding: 9px 30px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
    text-decoration: none; /* Elimina el subrayado del enlace */
    color: black;
    background-color: rgb(4, 216, 4);
    border-radius: 5px;
    border: 0px solid #007bff;
    transition: background-color 0.3s, border-color 0.3s, color 0.3s;
    cursor: pointer;
    margin-top: 0px;
}
/* Boton de navegacion para regresar al panel de administrador */

.floating-buttons {
            position: fixed; /* Fija el botón en la pantalla */
            bottom: 20px; /* Ajusta la distancia desde la parte inferior */
            right: 20px; /* Ajusta la distancia desde la parte derecha */
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 9px; /* Esquinas redondeadas */
            background-color: #39A900; 
            color: black;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.6); /* Sombra para darle un efecto flotante */
            transition: background-color 0.3s; /* Transición suave para el color de fondo */
        }

        .floating-buttons:hover {
            background-color: #007832; /* Color de fondo en hover */
        }

        .floating-buttons:focus {
            outline: none; /* Eliminar el borde por defecto en el foco */
        }
        .form-group select {
    flex: 1;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #dddddd;
    background-color: #ffffff;
    font-size: 16px; /* Ajusta el tamaño de la fuente si es necesario */
    appearance: none; /* Elimina el estilo predeterminado del navegador */
    -webkit-appearance: none; /* Elimina el estilo predeterminado en Safari */
    -moz-appearance: none; /* Elimina el estilo predeterminado en Firefox */
    cursor: pointer; /* Cambia el cursor a una mano cuando se pasa por encima */
    position: relative; /* Para posicionar la flecha personalizada */
}

.form-group select::-ms-expand {
    display: none; /* Oculta la flecha predeterminada en IE */
}

.form-group select::after {
    content: '▼'; /* Carácter de flecha hacia abajo */
    position: absolute;
    right: 10px; /* Ajusta según el espaciado del campo */
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none; /* Hace que la flecha no interfiera con el clic */
    color: #999999; /* Color de la flecha */
    font-size: 16px; /* Ajusta el tamaño de la flecha si es necesario */
}

/* Boton de navegacion para regresar al panel de administrador */
</style>
<br><br>
       
        <a href="editar_etiqueta_c.php" class="mi-boton">Modificar Campos del Formulario</a>
<br><br>
<form action="guardar_datos_c.php" method="POST" enctype="multipart/form-data">
    <div class="if-parrafo">
        <h3>1. Información General</h3><br>
    </div>

    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['nombre']); ?></p>
        <input type="text" id="nombre" name="nombre" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['codigo']); ?></p>
        <input type="text" id="codigo" name="codigo" required><br>
    </div>
<div class="form-group">
    <p><?php echo htmlspecialchars($etiquetas['ubicacion']); ?></p>
    <select id="ubicacion" name="ubicacion" required >
        <option value="" disabled selected>Selecciona una opción</option>
        <option value="Laboratorio de Ensayos Mecanicos">Laboratorio de Ensayos Mecanicos</option>
        <option value="Laboratorio de Espectrometría">Laboratorio de Espectrometría</option>
        <option value="Laboratorio de Polimeros">Laboratorio de Polimeros</option>
        <option value="Laboratorio de Materiales Compuestos">Laboratorio de Materiales Compuestos</option>
        <option value="Laboratorio de Metalografia">Laboratorio de Metalografia</option>
    </select>
</div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['fabricante']); ?></p> 
        <input type="text" id="fabricante" name="fabricante" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['web_fabricante']); ?></p>
        <input type="text" id="web_fabricante" name="web_fabricante" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['proveedor']); ?></p>
        <input type="text" id="proveedor" name="proveedor" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['tel_proveedor']); ?></p>
        <input type="text" id="tel_proveedor" name="tel_proveedor" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['email_proveedor']); ?></p>
        <input type="text" id="email_proveedor" name="email_proveedor" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['software']); ?></p>
        <input type="text" id="software" name="software" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['version_software']); ?></p>
        <input type="text" id="version" name="version" required><br>
    </div>
    <div class="form-group">
        <?php echo htmlspecialchars($etiquetas['version_manual']); ?>
        <input type="text" id="version_manual" name="version_manual" required><br>
    </div>
    <div class="form-group">
        <?php echo htmlspecialchars($etiquetas['version_firmware']); ?>
        <input type="text" id="version_firmware" name="version_firmware" required><br>
    </div>

    <div class="if-parrafo">
        <h3>2. Características</h3><br>
    </div>
    
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['capacidad']); ?></p>
        <input type="text" id="capacidad" name="capacidad" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['modelo']); ?></p>
        <input type="text" id="modelo" name="modelo" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['serie']); ?></p>
        <input type="text" id="serie" name="serie" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['unidad']); ?></p>
        <input type="text" id="reporte" name="reporte" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['rango']); ?></p>
        <input type="text" id="rango" name="rango" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['precision']); ?></p>
        <input type="text" id="presicion" name="presicion" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['resolucion']); ?></p>
        <input type="text" id="resolucion" name="resolucion" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['patrones']); ?></p>
        <input type="text" id="patrones" name="patrones" required><br>
    </div>
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['materiales']); ?></p>
        <input type="text" id="materiales" name="materiales" required><br>
    </div>

    <div class="if-parrafo">
        <h3>3. Puntos de Calibración</h3>
    </div>
    
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['punto_calibre']); ?></p>
        <input type="text" id="punto_calibre" name="punto_calibre" placeholder="A continuación se relacionan los puntos de calibración, los cuales deben incluir los puntos de uso del equipo" required><br>
    </div>

    <div class="if-parrafo">
        <h3>4. Criterios de Aceptación de los Certificados de Calibración</h3>
    </div>
    
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['cer_calibracion']); ?></p>
        <input type="text" id="cer_calibracion" name="cer_calibracion" placeholder="A continuación se relacionan los criterios de aceptación de las características metrológicas del equipo con las unidades correspondientes" required><br>
    </div>

    <div class="if-parrafo">
        <h3>5. Criterios de Aceptación de las Comprobaciones Intermedias</h3>
    </div>
    
    <div class="form-group">
        <p><?php echo htmlspecialchars($etiquetas['com_intermedias']); ?></p>
        <input type="text" id="com_intermedias" name="com_intermedias" placeholder="A continuación se relacionan los criterios de aceptación de las características metrológicas del equipo con las unidades correspondientes, bajo las cuales se evaluarán los resultados de las verificaciones del equipo o sus comprobaciones intermedias" required><br>
    </div>

    <div class="if-parrafo">
        <h3>Seleccionar Imagen del Equipo</h3>
    </div>
    <div class="form-group">
    <input type="file" id="imagen" name="imagen" accept="image/*" onchange="validarImagen()"><br>
</div>

    <button class="mi-boton" type="submit">Guardar</button>
</form><br>

<br><br><br>
<!--
<div class="if-parrafosix">
    <h3>6. ACTIVIDADES</h3>
</div>
<p>A continuación se relacionan las actividades de ingreso del equipo, suspensión por fuera de uso, mantenimiento o por calibración, su mantenimiento correctivo o preventivo, su verificación o comprobación intermedia, su calibración y la validación del software conformidad de operación.</p>

<P> *(C: Cumple NC: No Cumple)</P>
<form action="guardar_Act_c.php" method="POST" enctype="multipart/form-data">
    <table id="tablaB">
        <thead>
            <tr>
                <th>Nombre de placa</th>
                <th>Actividad</th>
                <th>Fecha</th>
                <th>Realizada por</th>
                <th>informe/certificado No</th>
                <th>Punto de calibracion</th>
                <th>Error obtenido(en caso de calibracion)</th>
                <th>Incertidumbre(en caso de calibracion)</th>
                <th>Evaluación de criterios de aceptacion</th>
                <th>Observaciónes(cambios, actualizaciones de partes o software)</th>
                <th>Nombre y fecha de quien autoriza</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input type="text" name="nombre[]" placeholder="Nombre del equipo ya registrado" required></td>
                <td><input type="text" name="actividad[]" placeholder="actividad" required></td>
                <td><input type="date" name="fecha[]" placeholder="fecha" required></td>
                <td><input type="text" name="realizada_por[]" placeholder="por quien fue realizada" required></td>
                <td><input type="text" name="informe[]" placeholder="informe/certificado" required></td>
                <td><input type="text" name="punto_cal[]" placeholder="punto de calibracion" required></td>
                <td><input type="text" name="error_o[]" placeholder="error obtenido" required></td>
                <td><input type="text" name="incertidumbre[]" placeholder="incertidumbre" required></td>
                <td><input type="text" name="evaluacion[]" placeholder="evaluación" required></td>
                <td><input type="text" name="observacion[]" placeholder="observaciónes" required></td>
                <td><input type="text" name="autorizacion[]" placeholder="nombre y fecha de quien autoriza" required></td>
            </tr>
        </tbody>
    </table>
    <button class="mi-boton" type="submit">Guardar</button>
</form>


    
<button class="mi-boton" type="button" onclick="añadirFila()">Añadir Fila</button>
<button class="mi-boton" type="button" onclick="eliminarFila()">Eliminar Fila</button>
-->
    <!-- Boton de navegacion para regresar al panel de administrador-->
    <a href="./index.php">
        <button class="floating-buttons">Regresar</button>
</a>
<script>

   
function añadirFila() {
    var tableBody = document.querySelector('#tablaB tbody');
    var row = document.createElement('tr');
    row.innerHTML = `
        <td><input type="text" name="nombre[]" placeholder="Nombre del equipo ya registrado" required></td>
        <td><input type="text" name="actividad[]" placeholder="actividad" required></td>
        <td><input type="date" name="fecha[]" placeholder="fecha" required></td>
        <td><input type="text" name="realizada_por[]" placeholder="por quien fue realizada" required></td>
        <td><input type="text" name="informe[]" placeholder="informe/certificado" required></td>
        <td><input type="text" name="punto_cal[]" placeholder="punto de calibracion" required></td>
        <td><input type="text" name="error_o[]" placeholder="error obtenido" required></td>
        <td><input type="text" name="incertidumbre[]" placeholder="incertidumbre" required></td>
        <td><input type="text" name="evaluacion[]" placeholder="evaluación" required></td>
        <td><input type="text" name="observacion[]" placeholder="observaciónes" required></td>
        <td><input type="text" name="autorizacion[]" placeholder="nombre y fecha de quien autoriza" required></td>
    `;
    tableBody.appendChild(row);
}

function eliminarFila() {
    var tableBody = document.querySelector('#tablaB tbody');
    if (tableBody.rows.length > 0) {
        tableBody.deleteRow(tableBody.rows.length - 1);
    }
}

function validarImagen() {
        const imagenInput = document.getElementById('imagen');
        const archivo = imagenInput.files[0];

        if (archivo) {
            const img = new Image();
            img.onload = function() {
                if (img.height > 336) {
                    alert("La altura de la imagen no debe ser mayor a 336px.");
                    imagenInput.value = ''; // Limpiar el input de imagen
                }
            };
            img.src = URL.createObjectURL(archivo); // Cargar la imagen
        }
    }
</script>

</body>
</html>
