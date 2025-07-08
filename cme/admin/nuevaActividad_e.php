<?php
session_start();
?>
<?php
require_once("encabezado/encabezado.php");

// Recuperacion del valor del campo 'codigo'
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nueva Actividad</title>
    <style>
        
/* General */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
}

h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 20px;
}

/* Estilo para el título de la sección */
.if-parrafosix {
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Estilo para la tabla */
#tablaB {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

#tablaB th, #tablaB td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

#tablaB th {
    background-color: #f7f7f7;
    color: #555;
}

#tablaB td input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fff;
    box-sizing: border-box;
}

/* Estilo para los botones */
.mi-boton, .mi-boton1, .mi-boton2 {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    margin-top: 20px;
}

.mi-boton:hover, .mi-boton1:hover, .mi-boton2:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

/* Botones de añadir y eliminar fila */
.mi-boton1, .mi-boton2 {
    background-color: #28a745;
    margin-left: 10px;
}

.mi-boton1:hover, .mi-boton2:hover {
    background-color: #218838;
}

/* Estilo para los botones flotantes */
button[type="submit"] {
    background-color: #007bff;
    padding: 12px 30px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    color: #fff;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #0056b3;
}

/* Responsive */
@media (max-width: 768px) {
    #tablaB td, #tablaB th {
        font-size: 14px;
        padding: 8px;
    }

    .mi-boton, .mi-boton1, .mi-boton2 {
        font-size: 14px;
        padding: 8px 16px;
    }
}

    </style>
</head>
<body>

<div class="if-parrafosix">
    <h3>6. ACTIVIDADES</h3>
</div>

<form action="guardar_Actn_e.php" method="POST" enctype="multipart/form-data">
    <table id="tablaB">
        <thead>
            <tr>
                <th>Codigo Equipo</th>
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
                <td><input type="text" name="codigo[]" value="<?php echo htmlspecialchars($codigo); ?>" placeholder="Codigo del equipo registrado" required readonly></td>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    function añadirFila() {
        var tableBody = document.querySelector('#tablaB tbody');
        var row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" name="codigo[]" value="<?php echo htmlspecialchars($codigo); ?>" placeholder="Codigo del equipo registrado" required readonly></td>    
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