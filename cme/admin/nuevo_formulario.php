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

        $table_name = $_POST['table_name'];
        $column_names = $_POST['column_name'];
        $column_types = $_POST['column_type'];

        // Iniciar la consulta SQL para crear la tabla
        $sql = "CREATE TABLE $table_name (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY";

        // Añadir columnas a la consulta SQL
        for ($i = 0; $i < count($column_names); $i++) {
            $column_name = $conn->real_escape_string($column_names[$i]);
            $column_type = $conn->real_escape_string($column_types[$i]);
            $sql .= ", $column_name $column_type";
        }

        $sql .= ")";

        if ($conn->query($sql) === TRUE) {
            header("Location: add_data_for.php?table=$table_name");
            exit();
        } else {
            echo "Error al crear la tabla: " . $conn->error;
        }

        // Cerrar conexión
        $conn->close();
    }
    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Formulario</title>

    <script>
        function addColumn() {
            const columnDiv = document.createElement('div');
            columnDiv.className = 'column-input';
            columnDiv.innerHTML = `
                <label for="column_name[]">Nombre de la Columna:</label>
                <input type="text" name="column_name[]" required>
                <label for="column_type[]">Tipo de Dato:</label>
                <select name="column_type[]" required>
                    <option value="INT">INT</option>
                    <option value="VARCHAR(255)">VARCHAR</option>
                    <option value="TEXT">TEXT</option>
                    <!-- Agrega más tipos de datos según sea necesario -->
                </select>
                <br><br>
            `;
            document.getElementById('columns-container').appendChild(columnDiv);
        }

        function removeColumn() {
            const container = document.getElementById('columns-container');
            const columns = container.getElementsByClassName('column-input');
            if (columns.length > 0) {
                // Elimina el último bloque de columna
                container.removeChild(columns[columns.length - 1]);
            }
        }

    </script>
    
</head>
<body>
    
    <h1>Crear Nuevo Formulario</h1>
    <form method="post" action="">
        <label for="table_name">Nombre de la Tabla:</label>
        <input type="text" id="table_name" name="table_name" required>
        <br><br>
        
        <div id="columns-container">
            <div class="column-input">
                <label for="column_name[]">Nombre de la Columna:</label>
                <input type="text" name="column_name[]" required>
                <label for="column_type[]">Tipo de Dato:</label>
                <select name="column_type[]" required>
                    <option value="INT">INT</option>
                    <option value="VARCHAR(255)">VARCHAR</option>
                    <option value="TEXT">TEXT</option>
                    <!-- Agrega más tipos de datos según sea necesario -->
                </select>
                <br><br>
            </div>
        </div>
        <button type="button" onclick="removeColumn()">Eliminar Última Columna</button>
        <!-- Agregar columna -->
        <button type="button" onclick="addColumn()">Añadir Otra Columna</button>
        <br><br>
        <input type="submit" value="Crear Tabla">
    </form>
</body>
</html>