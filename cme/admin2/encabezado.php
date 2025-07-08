<?php
session_start();
?>
<?php
$servername = "localhost";
$username = "root"; // Cambia esto por tu usuario de MySQL
$password = ""; // Cambia esto por tu contraseña de MySQL
$dbname = "sena"; // Cambia esto si tu base de datos tiene un nombre diferente

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener el encabezado más reciente (asumiendo que solo hay uno)
$result = $conn->query("SELECT * FROM encabezado WHERE id=1");
$encabezado = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>CME</title>
    <link rel="stylesheet" href="../CSS/encabezado.css">
</head>

<body>
   <table>
    <tr>
        <th><img src="../img/Sena.png" alt="Logo Sena" width="150" height="150"></th>
        <th><h1 contenteditable="true" id="espacio_central_1"><?= htmlspecialchars($encabezado['espacio_central_1']); ?></h1></th>
        <th>
            <p class="derecha" contenteditable="true" id="espacio_derecha_1"><?= htmlspecialchars($encabezado['espacio_derecha_1']); ?></p>
            <p class="derecha" contenteditable="true" id="espacio_derecha_2"><?= htmlspecialchars($encabezado['espacio_derecha_2']); ?></p>
            <p class="derecha" contenteditable="true" id="espacio_derecha_3"><?= htmlspecialchars($encabezado['espacio_derecha_3']); ?></p>
            <p class="derecha" contenteditable="true" id="espacio_derecha_4"><?= htmlspecialchars($encabezado['espacio_derecha_4']); ?></p>
        </th>
    </tr>
   </table>
   <br>

   <style>
        table {
            width: 100%;
            border-collapse: collapse; /* Elimina espacios entre celdas */
        }

        th {
            padding: 0;
            border: none; /* Elimina el borde de la celda */
            vertical-align: top; /* Alinea el contenido de la celda al principio */
        }

        th img {
            margin-left: 35px;
            margin-right: 35px;
            display: block; /* Elimina el espacio debajo de la imagen */
            
        }

        th:nth-child(2) {
            width: 78%; /* Ocupa la mitad del ancho disponible */
        }

        th:nth-child(3) {
            width: 50%; /* Ocupa la otra mitad del ancho disponible */
            text-align: left; /* Alinea el texto a la izquierda */
        }

        .text-content {
            display: flex;
            flex-direction: column; /* Alinea los párrafos verticalmente */
            gap: 5px; /* Espacio entre los párrafos */
        }

        .text-content h1 {
            margin: 0; /* Elimina el margen alrededor del título */
        }

        .text-content p {
            margin: 0; /* Elimina el margen alrededor de los párrafos */
        }

        .btn-fullwidth {
            width: 100%; /* Ajusta el botón para que ocupe todo el ancho disponible */
            max-width: 100%;
            padding: 10px 20px;
            font-size: 24px; /* Ajusta el tamaño de fuente para que sea más manejable */
            border: 2px solid #28a745; /* Color del borde del botón */
            background-color: transparent; /* Fondo transparente para mostrar solo el borde */
            color: #28a745; /* Color del texto del botón */
            cursor: pointer;
            border-radius: 5px; /* Esquinas redondeadas */
            transition: background-color 0.3s, color 0.3s; /* Transición suave para cambios de color */
        }

        .btn-fullwidth:hover {
            background-color: #28a745; /* Color de fondo en hover */
            color: white; /* Color del texto en hover */
        }

        .btn-fullwidth:focus {
            outline: none; /* Eliminar el borde por defecto en el foco */
        }
        
    </style>
      
   
   <button onclick="saveChanges()" type="button" class="btn btn-outline-success btn-fullwidth">
        Guardar Cambios Encabezado
    </button>

   <script>
       function saveChanges() {
           const espacioCentral1 = document.getElementById('espacio_central_1').innerText;
           const espacioDerecha1 = document.getElementById('espacio_derecha_1').innerText;
           const espacioDerecha2 = document.getElementById('espacio_derecha_2').innerText;
           const espacioDerecha3 = document.getElementById('espacio_derecha_3').innerText;
           const espacioDerecha4 = document.getElementById('espacio_derecha_4').innerText;

           // Enviar los datos a save.php usando fetch
           fetch('save.php', {
               method: 'POST',
               headers: {
                   'Content-Type': 'application/json'
               },
               body: JSON.stringify({ 
                   espacio_central_1: espacioCentral1,
                   espacio_derecha_1: espacioDerecha1,
                   espacio_derecha_2: espacioDerecha2,
                   espacio_derecha_3: espacioDerecha3,
                   espacio_derecha_4: espacioDerecha4
               })
           })
           .then(response => response.json())
           .then(data => {
               alert(data.message);
               // Aquí puedes recargar el encabezado si es necesario
           })
           .catch(error => console.error('Error:', error));
       }
   </script>

</body>
</html>