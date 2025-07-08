<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>CME</title>
    <link rel="stylesheet" href="../CSS/encabezado.css">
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
</head> 

<body>
    <table>
        <tr>
            <th><img src="../img/Sena.png" alt="Logo Sena" width="150" height="150"></th>
            <th>
                <div class="text-content">
                    <h1 contenteditable="true" id="title">Centro de Materiales y Ensayos regional distrito capital</h1>
                </div>
            </th>
            <th>
                <div class="text-content">
                    <p class="izquierda" contenteditable="true" id="codigo">codigo f-045</p>
                    <p class="izquierda" contenteditable="true" id="version">version: 03</p>    
                    <p class="izquierda" contenteditable="true" id="pagina">pagina 1 de 1</p>
                    <p class="izquierda" contenteditable="true" id="vigencia">inicio de vigencia: 2021-11-17</p>
                </div>
            </th>
        </tr>
    </table>

    <button onclick="saveChanges()" type="button" class="btn btn-outline-success btn-fullwidth">Guardar Cambios Encabezado</button>

    <script>
        function saveChanges() {
            // Obtener los elementos y su contenido
            const title = document.getElementById('title').innerText;
            const codigo = document.getElementById('codigo').innerText;
            const version = document.getElementById('version').innerText;
            const pagina = document.getElementById('pagina').innerText;
            const vigencia = document.getElementById('vigencia').innerText;
            
            // Guardar en localStorage
            localStorage.setItem('title', title);
            localStorage.setItem('codigo', codigo);
            localStorage.setItem('version', version);
            localStorage.setItem('pagina', pagina);
            localStorage.setItem('vigencia', vigencia);

            alert('Los cambios han sido guardados.');
        }

        // Cargar los datos guardados al cargar la página
        window.onload = function() {
            if (localStorage.getItem('title')) {
                document.getElementById('title').innerText = localStorage.getItem('title');
            }
            if (localStorage.getItem('codigo')) {
                document.getElementById('codigo').innerText = localStorage.getItem('codigo');
            }
            if (localStorage.getItem('version')) {
                document.getElementById('version').innerText = localStorage.getItem('version');
            }
            if (localStorage.getItem('pagina')) {
                document.getElementById('pagina').innerText = localStorage.getItem('pagina');
            }
            if (localStorage.getItem('vigencia')) {
                document.getElementById('vigencia').innerText = localStorage.getItem('vigencia');
            }
        }
    </script>
</body>
</html>
