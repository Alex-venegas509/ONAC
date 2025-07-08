<?php
        $host = "localhost"; 
        $username = "root"; 
        $password = ""; 
        $dbname = "sena"; 

        // Crear conexión
        $conn = new mysqli($host, $username, $password, $dbname);

        // Verificar conexión
        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }
        $table_name = $_GET['table'];

// Obtener la estructura de la tabla
$sql = "DESCRIBE $table_name";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Agregar Datos a la Tabla '$table_name'</h1>";
    echo "<form method='post' action='insert_datan.php?table=$table_name'>";
    
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] != 'id') { // Excluir la columna id
            echo "<label for='{$row['Field']}'>{$row['Field']}:</label>";

            // Determina el tipo de input basado en el tipo de columna
            if (strpos($row['Type'], 'VARCHAR') !== false || strpos($row['Type'], 'TEXT') !== false) {
                echo "<input type='text' name='{$row['Field']}' id='{$row['Field']}' required>";
            } elseif (strpos($row['Type'], 'INT') !== false) {
                echo "<input type='number' name='{$row['Field']}' id='{$row['Field']}' required>";
            } elseif (strpos($row['Type'], 'DATE') !== false) {
                echo "<input type='date' name='{$row['Field']}' id='{$row['Field']}' required>";
            } elseif (strpos($row['Type'], 'FLOAT') !== false || strpos($row['Type'], 'DOUBLE') !== false) {
                echo "<input type='number' step='any' name='{$row['Field']}' id='{$row['Field']}' required>";
            } else {
                echo "<input type='text' name='{$row['Field']}' id='{$row['Field']}' required>";
            }

            echo "<br><br>";
        }
    }

    echo "<input type='submit' value='Añadir Datos'>";
    echo "</form>";
} else {
    echo "No se encontró información sobre la tabla.";
}

// Cerrar conexión
$conn->close();
?>