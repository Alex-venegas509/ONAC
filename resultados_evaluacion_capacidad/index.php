<?php
session_start();
if (empty($_SESSION["id"])) {
exit;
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

$idLabFilter = '';
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['searchIdLab']) && !empty($_GET['searchIdLab'])) {
  $idLabFilter = $conn->real_escape_string($_GET['searchIdLab']);
  $sql = "SELECT * FROM evaluacion_capacidad WHERE id_lab = '$idLabFilter'";
} else {
  
  $sql = "SELECT * FROM evaluacion_capacidad";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="..\View\styles\css\resultados_evaluacion_index.css?v=<?= $version ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <h1><strong>Registro de Evaluación de Capacidad</strong></h1>
    <form action="" method="GET">
    <div class="info">
      <div class="info-left">
        <input type="text" id="searchIdLab" name="searchIdLab" placeholder="Buscar ID Lab" value="<?php echo htmlspecialchars($idLabFilter); ?>">
        <button type="submit" class="button-buscar">Buscar</button>  
    </div>
        <div class="info-right">
            <a class="back-btn" href="../admin/index.php" class="button">Volver</a>
        </div>
    </div>
    </form>
       <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Fecha de ingreso</th>
                    <th>Equipos</th>
                    <th>Método de ensayo</th>
                    <th>Personal</th>
                    <th>Condiciones ambientales</th>
                    <th>Materiales requeridos</th>
                    <th>ID Lab</th>
                    <th>Ensayos</th>
                    <th>Número de ensayos</th>
                    <th>Tiempo requerido (horas)</th>
                    <th>Ensayos pendientes</th>
                    <th>Fecha entrega - analista</th>
                    <th>Fecha entrega - cliente</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['fecha_ingreso'] . "</td>";
                        echo "<td>" . $row['equipos'] . "</td>";
                        echo "<td>" . $row['metodo_ensayo'] . "</td>";
                        echo "<td>" . $row['personal'] . "</td>";
                        echo "<td>" . $row['condiciones_ambientales'] . "</td>";
                        echo "<td>" . $row['materiales_requeridos'] . "</td>";
                        echo "<td>" . $row['id_lab'] . "</td>";
                        echo "<td>" . $row['ensayo'] . "</td>";
                        echo "<td>" . $row['numero_ensayos'] . "</td>";
                        echo "<td>" . $row['tiempo_ejecucion'] . "</td>";
                        echo "<td>" . $row['ensayos_pendientes'] . "</td>";
                        echo "<td>" . $row['fecha_entrega_analista'] . "</td>";
                        echo "<td>" . $row['fecha_entrega_cliente'] . "</td>";
                        echo "<td>" . $row['estado'] . "</td>";
                        echo "<td>";
                        echo "<button class='btn btn-edit' onclick=\"window.location.href='../resultados_evaluacion_capacidad/editar_evaluacion.php?id=" . $row['id'] . "'\">Editar</button>";
                        echo "<button class='btn btn-delete' data-id='" . $row['id'] . "'>Eliminar</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='15'>No hay datos disponibles</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    <script>
    document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            fetch('../resultados_evaluacion_capacidad/eliminar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === 'success') {
                    showToast("Registro eliminado correctamente.");
                    button.closest('tr').remove();
                } else {
                    showToast("Error al eliminar el registro.", 'error');
                }
            })
            .catch(error => {
                console.error('Error en la petición:', error);
                showToast("Error en la conexión con el servidor.", 'error');
            });
        }
    });
});

function showToast(message, type = 'success') {
    const toast = document.getElementById("toast");
    toast.textContent = message;

    toast.style.backgroundColor = type === 'error' ? '#dc3545' : '#00304D';
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000); // se oculta después de 3 segundos
}

           document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('searchIdLab'); 
    if (input) {
        input.addEventListener('input', function () {
            if (this.value.trim() === '') {
                this.form.submit(); // envía el formulario si el campo está vacío
            }
        });
    }
});
    </script>

</body>
</html>
