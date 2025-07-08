<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CME</title>
    <style>
  body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Estilos para la tabla con la clase .enca */
        .enca {
            width: 100%;
            height: 140px;
            border-collapse: collapse;
            background-color: #00AF00; /* Fondo verde */
            color: black; /* Color del texto blanco */
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        /* Estilos para las celdas de la tabla */
        .enca th {
            text-align: center;
            vertical-align: middle;
            color: black;
        }

        /* Primer columna (logo) */
        .enca th:nth-child(1) {
            width: 150px;
            padding-right: 20px; /* Espacio entre la imagen y el texto */
        }

        /* Segunda columna (texto) */
        .enca th:nth-child(2) {
            width: calc(100% - 170px); /* Ajuste por el padding añadido */
            font-size: 1.8em; /* Tamaño del texto */
            padding-left: 20px;
        }

        /* Estilo para la imagen (logo) */
        img {
            width: 120px;
            height: 120px;
            object-fit: contain; /* Asegura que la imagen no se deforme */
        }

        /* Responsividad: Ajuste de la tabla en pantallas más pequeñas */
        @media screen and (max-width: 768px) {
            .enca {
                flex-direction: column;
                height: auto;
                padding: 20px 10px;
            }

            .enca th {
                font-size: 1.2em;
                padding: 10px;
            }

            .enca th:nth-child(1) {
                margin-bottom: 10px;
            }

            img {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
   <table class="enca">
    <tr>
        <th><img src="img/image.png" alt="Logo Sena"></th>
        <th>Centro de Materiales y Ensayos regional distrito capital</th>
    </tr>
   </table>
</body>
</html>
