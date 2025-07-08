<?php
session_start();
?>
<?php

require_once("../encabezado/encabezado.php");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recuperacion del valor del campo 'nombre'
$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';

// Inicializar variables
$result_actividades = null;
$stmt = null;

// Verificar que $row esté definido y que contenga 'nombre'
if (isset($row['nombre'])) {
    $nombre = $row['nombre'];

    //consulta preparada 
    $stmt = $conn->prepare("SELECT * FROM actividades_c WHERE nombre = ?");
    if ($stmt) {
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $result_actividades = $stmt->get_result();
    } else {
        echo "<p>Error al preparar la consulta.</p>";
    }
} else {
    // Si $row['nombre'] no está definido, manejar el caso adecuadamente
    echo "<p class='if_parrafo'>Atividades del equipo: $nombre</p>";
}

?>
<style>
    .if_parrafo   {
    display: flex;
    width: 100%;
    background-color: rgb(4, 216, 4);
    color: rgb(15, 2, 2); 
    padding: 10px; 
    
}
</style>

<div class="if-p">
    <h3>6. Actividades</h3>
</div>

<table class="vertical-table">
        <thead>
            <tr>
                <th>Nombre Equipo</th>
                <th>Actividad</th>
                <th>Fecha</th>
                <th>Realizada por</th>
                <th>Informe</th>
                <th>Punto Cal.</th>
                <th>Error</th>
                <th>Incertidumbre</th>
                <th>Evaluación</th>
                <th>Observación</th>
                <th>Autorización</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Suponiendo que ya tienes la conexión a la base de datos
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "sena";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Conexión fallida: " . $conn->connect_error);
            }

            $sql_actividades = "SELECT * FROM actividades_c WHERE nombre = '$nombre'";
            $result_actividades = $conn->query($sql_actividades);

            if ($result_actividades && $result_actividades->num_rows > 0):
                while ($actividad = $result_actividades->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($actividad['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['actividad']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['realizada_por']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['informe']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['punto_cal']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['error_o']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['incertidumbre']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['evaluacion']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['observacion']); ?></td>
                        <td><?php echo htmlspecialchars($actividad['autorizacion']); ?></td>
                    </tr>
                <?php endwhile;
            else: ?>
                <tr>
                    <td colspan="10">No se encontraron actividades para el nombre proporcionado.</td>
                </tr>
            <?php endif;

            $conn->close();
            ?>