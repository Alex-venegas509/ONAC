<?php
session_start();
?>
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        
        $table_name = $_GET['table'];

    // Construir la consulta SQL para insertar los datos
    $columns = array();
    $values = array();

    foreach ($_POST as $column => $value) {
        if ($column !== 'submit') { // Asegúrate de no incluir el campo 'submit'
            $columns[] = $column;
            $values[] = "'" . $conn->real_escape_string($value) . "'";
        }
    }

    $sql = "INSERT INTO $table_name (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ")";

    if ($conn->query($sql) === TRUE) {
        echo "Datos añadidos exitosamente a la tabla";
    } else {
        echo "Error al añadir los datos" . $conn->error;
    }

    // Cerrar conexión
    $conn->close();
}
?>