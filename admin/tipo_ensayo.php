<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM tipo_ensayos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipo de Ensayos</title>
    <link rel="stylesheet" href="..\View\styles\css\admin_tipo_ensayo.css?=v1.0">
</head>
<body>
    <h1>Tipo de Ensayos</h1>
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
                            <a href='editar.php?id={$row['id']}'>Editar</a>
                            <a href='eliminar.php?id={$row['id']}'>Eliminar</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No hay resultados</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <a href="agregar.php" class="button">Agregar Ensayo</a>
</body>
</html>

<?php
$conn->close();
?>
