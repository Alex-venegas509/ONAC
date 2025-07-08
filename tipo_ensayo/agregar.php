<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "sena"; 

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    $ensayo_a_realizar = $_POST['ensayo_a_realizar'];
    $valor_unitario = $_POST['valor_unitario'];
    $parametros = $_POST['parametros'];
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'];
    $acreditado = $_POST['acreditado'];
    $laboratorio = $_POST['laboratorio'];
    $tiempo_requerido_horas = $_POST['tiempo_requerido_horas'];

    $sql = "INSERT INTO tipo_ensayos (ensayo_a_realizar, valor_unitario, parametros, metodo_de_ensayo, acreditado, laboratorio, tiempo_requerido_horas) VALUES ('$ensayo_a_realizar', '$valor_unitario', '$parametros', '$metodo_de_ensayo', '$acreditado', '$laboratorio', '$tiempo_requerido_horas')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Ensayo</title>
    <link rel="stylesheet" href="..\View\styles\css\tipo_ensayo_agregar.css?v=1.0">
</head>
<body>
    <div class="container">
        <h1>Agregar Ensayo</h1>
        <form method="post" action="">
            <label>Ensayo a Realizar:</label>
            <input type="text" name="ensayo_a_realizar" required>

            <label>Valor Unitario:</label>
            <input type="number" step="0.01" name="valor_unitario" required>

            <label>Parámetros:</label>
            <textarea name="parametros" required></textarea>

            <label>Método de Ensayo:</label>
            <input type="text" name="metodo_de_ensayo" required>

            <label>Acreditado:</label>
            <input type="text" name="acreditado" required>

            <label>Laboratorio:</label>
            <input type="text" name="laboratorio" required>

            <label>Tiempo Requerido (Horas):</label>
            <input type="number" name="tiempo_requerido_horas" required>

            <input type="submit" value="Agregar">
        </form>
        <a href="index.php" class="button">Volver</a>
    </div>
</body>
</html>
