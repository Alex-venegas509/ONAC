<?php
session_start();
?>
<?php
require_once("../encabezado/encabezado.php");

// Recuperacion del valor del campo 'nombre'
$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nueva Actividad</title>
    <style>
        
.if-parrafosix h3 {
    display: flex;
    width: 100%;
    background-color: rgb(4, 216, 4);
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

.mi-boton1 {
    background-color: rgb(4, 149, 20); 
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

.mi-boton1:hover {
    background-color: rgb(1, 52, 0); 
}

.mi-boton1:active {
    background-color: #3e8e41; 
}

.mi-boton2 {
    background-color: rgb(229, 47, 38); 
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

.mi-boton2:hover {
    background-color: rgb(113, 6, 1); 
}

.mi-boton2:active {
    background-color: rgb(232, 103, 97); 
}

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

.if-parrafo h3 {
    display: flex;
    width: 100%;
    background-color: rgb(4, 216, 4);
    color: rgb(15, 2, 2); 
    padding: 10px; 
}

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


    </style>
</head>
<body>

<div class="if-parrafosix">
    <h3>6. ACTIVIDADES</h3>
</div>

<form action="guardar_Actn_c.php" method="POST" enctype="multipart/form-data">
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
                <td><input type="text" name="nombre[]" value="<?php echo htmlspecialchars($nombre); ?>" placeholder="Nombre del equipo ya registrado" required readonly></td>
                <td><input type="text" name="actividad[]" placeholder="actividad"></td>
                <td><input type="date" name="fecha[]" placeholder="fecha"></td>
                <td><input type="text" name="realizada_por[]" placeholder="por quien fue realizada"></td>
                <td><input type="text" name="informe[]" placeholder="informe/certificado"></td>
                <td><input type="text" name="punto_cal[]" placeholder="punto de calibracion"></td>
                <td><input type="text" name="error_o[]" placeholder="error obtenido"></td>
                <td><input type="text" name="incertidumbre[]" placeholder="incertidumbre"></td>
                <td><input type="text" name="evaluacion[]" placeholder="evaluación"></td>
                <td><input type="text" name="observacion[]" placeholder="observaciónes"></td>
                <td><input type="text" name="autorizacion[]" placeholder="nombre y fecha de quien autoriza"></td>
            </tr>
        </tbody>
    </table>
    <button class="mi-boton" type="submit">Guardar</button>
</form>

<button class="mi-boton1" type="button" onclick="añadirFila()">Añadir Fila</button>
<button class="mi-boton2" type="button" onclick="eliminarFila()">Eliminar Fila</button>
<a href="./patrones_registrados.php">
        <button class="floating-buttons">Regresar</button>
</a>





<script>
document.addEventListener('DOMContentLoaded', function() {
    function añadirFila() {
        var tableBody = document.querySelector('#tablaB tbody');
        var row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" name="nombre[]" value="<?php echo htmlspecialchars($nombre); ?>" placeholder="Nombre del equipo ya registrado" required readonly></td>    
            <td><input type="text" name="actividad[]" placeholder="actividad"></td>
            <td><input type="date" name="fecha[]" placeholder="fecha"></td>
            <td><input type="text" name="realizada_por[]" placeholder="por quien fue realizada"></td>
            <td><input type="text" name="informe[]" placeholder="informe/certificado"></td>
            <td><input type="text" name="punto_cal[]" placeholder="punto de calibracion"></td>
            <td><input type="text" name="error_o[]" placeholder="error obtenido"></td>
            <td><input type="text" name="incertidumbre[]" placeholder="incertidumbre"></td>
            <td><input type="text" name="evaluacion[]" placeholder="evaluación"></td>
            <td><input type="text" name="observacion[]" placeholder="observaciónes"></td>
            <td><input type="text" name="autorizacion[]" placeholder="nombre y fecha de quien autoriza"></td>
        `;
        tableBody.appendChild(row);
    }

    function eliminarFila() {
        var tableBody = document.querySelector('#tablaB tbody');
        if (tableBody.rows.length > 0) {
            tableBody.deleteRow(tableBody.rows.length - 1);
        }
    }

    // Assign functions to buttons
    document.querySelector('.mi-boton1').addEventListener('click', añadirFila);
    document.querySelector('.mi-boton2').addEventListener('click', eliminarFila);
});
</script>

</body>
</html>
