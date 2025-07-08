<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location:login.php");
    exit;
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena"; // Reemplaza con el nombre de tu base de datos

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM tipo_ensayos";
$result = $conn->query($sql);

if (isset($_GET['eliminado']) && $_GET['eliminado'] == 'true') {
    echo "<script>alert('El ensayo ha sido eliminado exitosamente.');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipo de Ensayos</title>
    <link rel="stylesheet" href="..\View\styles\css\tipo_ensayo_index.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<div id="toast" class="toast"></div>
<body>
    <h1><strong>TIPO DE ENSAYO</strong></h1>
    <div class="right" id="infoBlock">
    <a href="../tipo_ensayo/agregar.php" class="button">Agregar Ensayo</a>
    <a class="back-btn" href="../admin/index.php">Volver</a>
    </div>
    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Ensayo a Realizar</th>
                <th>Valor Unitario</th>
                <th>Parámetros</th>
                <th>Método de Ensayo</th>
                <th>Acreditado</th>
                <th>Laboratorio</th>
                <th>Tiempo Requerido (Horas)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['ensayo_a_realizar']}</td>
                        <td>{$row['valor_unitario']}</td>
                        <td>{$row['parametros']}</td>
                        <td>{$row['metodo_de_ensayo']}</td>
                        <td>{$row['acreditado']}</td>
                        <td>{$row['laboratorio']}</td>
                        <td>{$row['tiempo_requerido_horas']}</td>
                        <td>
                            <div class='botones-acciones'>
                            <a href='../tipo_ensayo/editar.php?id={$row['id']}' class='edit-button'>Editar</a>
                            <button type='button' class='delete-button' data-id='{$row["id"]}'>Eliminar</button>
                            </div>
                    </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No hay resultados</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
    <script>
document.querySelectorAll('.delete-button').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este ensayo?")) {
            fetch('../tipo_ensayo/eliminar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === 'success') {
                    showToast("Ensayo eliminado correctamente.");
                    // Opcional: eliminar visualmente la fila de la tabla
                    button.closest('tr').remove();
                } else {
                    showToast("Error al eliminar el ensayo.", 'error');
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
</script>
</body>
</html>

<?php
$conn->close();
?>

<script>
    function confirmDeletion(event, id) {
        event.preventDefault();
        if (confirm("¿Estás seguro de que deseas eliminar este ensayo?")) {
            window.location.href = "eliminar.php?id=" + id;
        }
    }
</script>
