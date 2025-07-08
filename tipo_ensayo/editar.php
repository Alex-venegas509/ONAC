<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sena"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'];
    $valor_unitario = $_POST['valor_unitario'];
    $parametros = $_POST['parametros'];
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'];
    $acreditado = $_POST['acreditado'];
    $laboratorio = $_POST['laboratorio'];
    $tiempo_requerido_horas = $_POST['tiempo_requerido_horas'];

    $sql = "UPDATE tipo_ensayos SET ensayo_a_realizar='$ensayo_a_realizar', valor_unitario='$valor_unitario', parametros='$parametros', metodo_de_ensayo='$metodo_de_ensayo', acreditado='$acreditado', laboratorio='$laboratorio', tiempo_requerido_horas='$tiempo_requerido_horas' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tipo_ensayos WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ensayo</title>
    <link rel="stylesheet" href="..\View\styles\css\tipo_ensayo_editar.css?=v1.0">
</head>
<body>
    <div class="container">
        <h1>Editar Ensayo</h1>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <label>Ensayo a Realizar:</label>
            <input type="text" name="ensayo_a_realizar" value="<?php echo htmlspecialchars($row['ensayo_a_realizar']); ?>" required>

            <label>Valor Unitario:</label>
            <input type="number" step="0.01" name="valor_unitario" value="<?php echo htmlspecialchars($row['valor_unitario']); ?>" required>

            <label>Parámetros:</label>
            <textarea name="parametros" required><?php echo htmlspecialchars($row['parametros']); ?></textarea>

            <label>Método de Ensayo:</label>
            <input type="text" name="metodo_de_ensayo" value="<?php echo htmlspecialchars($row['metodo_de_ensayo']); ?>" required>

            <label>Acreditado:</label>
            <input type="text" name="acreditado" value="<?php echo htmlspecialchars($row['acreditado']); ?>" required>

            <label>Laboratorio:</label>
            <input type="text" name="laboratorio" value="<?php echo htmlspecialchars($row['laboratorio']); ?>" required>

            <label>Tiempo Requerido (Horas):</label>
            <input type="number" name="tiempo_requerido_horas" value="<?php echo htmlspecialchars($row['tiempo_requerido_horas']); ?>" required>

            <input type="submit" value="Actualizar">
        </form>
        <a href="index.php" class="button">Volver</a>
    </div>
</body>
</html>