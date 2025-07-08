<?php
session_start();
?>
<?php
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

// Obtener el nombre de la tabla desde la URL
$table_name = $_GET['table'];

// Consultar los datos de la tabla
$sql = "SELECT * FROM $table_name";
$result = $conn->query($sql);

echo "<h1>Datos de la Tabla '$table_name'</h1>";

if ($result->num_rows > 0) {
    // Mostrar los datos en una tabla HTML
    echo "<table border='1'>";
    echo "<tr>";

    // Mostrar los nombres de las columnas
    $fields = $result->fetch_fields();
    foreach ($fields as $field) {
        echo "<th>" . htmlspecialchars($field->name) . "</th>";
    }
    echo "</tr>";

    // Mostrar los datos de las filas
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No hay datos en la tabla.";
}

// Cerrar conexión
$conn->close();
?>