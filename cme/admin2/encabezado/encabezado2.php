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

/* Clase única para esta tabla */
.unique-table {
    width: 100%;
    height: 140px;
    border-collapse: collapse;
    background-color: #00AF00;
    color: white; /* Color del texto por defecto */
}

.unique-table th {
    text-align: center;
    vertical-align: middle;
    color: green; /* Cambié el color del texto de los encabezados a verde */
}

.unique-table th:nth-child(1) {
    width: 150px;
    padding-right: 20px; /* Añade espacio entre la imagen y el texto */
}

.unique-table th:nth-child(2) {
    width: calc(100% - 170px); /* Ajuste por el padding añadido */
    font-size: 2.5em; /* Aumenté el tamaño del texto */
}

.unique-table img {
    width: 120px;
    height: 120px;
}


    </style>
</head>
<body>
   <table class="unique-table">
    <tr>
        <th><img src="./img/sena.png" alt="Logo Sena"></th>
        <th><center>Centro de Materiales y Ensayos - Regional Distrito Capital</center></th>
    </tr>
   </table>
</body>
</html>
