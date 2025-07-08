<?php
session_start();
?>
<?php
include("encabezado/encabezado2.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMINISTRADOR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">
    <style>
        html, body {
            height: 100%; /* Asegúrate de que el body ocupe toda la altura */
            margin: 0; /* Elimina el margen por defecto */
            display: flex;
            flex-direction: column; /* Organiza el contenido en columna */
            justify-content: center; /* Centra el contenido verticalmente */
        }

        .content {
            flex: 1; /* Deja que el contenido principal ocupe el espacio restante */
            text-align: center; /* Centra el contenido */
        }

        .button-container {
            display: flex; /* Utiliza flexbox para alinear los botones */
            justify-content: space-around; /* Espacia los botones uniformemente */
            margin-top: 20px; /* Espacio superior */
        }

        .floating-button {
            display: flex; /* Flexbox para centrar el contenido */
            flex-direction: column; /* Alinear imagen y texto verticalmente */
            justify-content: center; /* Centrar verticalmente */
            align-items: center; /* Centrar horizontalmente */
            width: 100%; /* Ajuste el ancho al 100% del contenedor */
            max-width: 500px; /* Limitar el ancho máximo del botón */
            height: 200px; /* Altura del botón */
            padding: 0; /* Sin padding para ocupar el espacio completo */
            border: none;
            border-radius: 0; /* Sin bordes redondeados */
            background-color: white; 
            color: #39A900;
            text-align: center; /* Centrar el texto */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
            text-decoration: none; /* Sin subrayado */
        }

        .floating-button:hover {
            background-color: #39A900;
            color: white;
        }

        .image-container {
            width: 100%; /* Ocupa todo el ancho del botón */
            height: 180px; /* Altura de la imagen */
            background-size: cover; /* Asegura que la imagen cubra el contenedor */
            background-position: center; /* Centra la imagen */
            margin-bottom: 10px; /* Espacio entre la imagen y el texto */
        }

        .image-row {
            display: flex; /* Utiliza flexbox para la alineación de las imágenes */
            justify-content: center; /* Centra las imágenes */
            margin-top: 60px; /* Espacio superior */
        }

        .corner-image {
            width: 420px; /* Ancho de las imágenes de las esquinas */
            height: 120px; /* Altura de las imágenes */
            object-fit: cover; /* Asegura que la imagen cubra el área sin distorsión */
        }

        footer {
            background-color: #00AF00; /* Color de fondo del footer */
            color: white; /* Color del texto */
            padding: 1px; /* Espaciado interno */
            width: 100%; /* Asegúrate de que el footer ocupe el ancho completo */
        }

        .footer-content {
            display: flex;
            justify-content: space-between; /* Espacio entre el texto y la imagen */
            align-items: center; /* Centra verticalmente el contenido */
        }

        .footer-image {
            max-height: 40px; /* Ajusta la altura de la imagen */
        }

        /* Responsividad para pantallas pequeñas */
        @media (max-width: 768px) {
            .floating-button {
                max-width: 90%; /* Asegura que los botones no se salgan en pantallas pequeñas */
                height: auto; /* Deja que la altura se ajuste a la imagen */
            }

            .image-container {
                height: 150px; /* Ajusta la altura de la imagen en dispositivos pequeños */
            }
        }

        .contenedor-superior {
  width: 100%;
  display: flex;
  justify-content: flex-end; /* Empuja el contenido a la derecha */
  padding: 10px 10px; /* Opcional: espacio interno */
}

.bottonSalida {
  background-color: #007832;
  border: none;
  color: #FFFFFF;
  font-size: 16px;
  text-align: center;
  text-decoration: none;
  border-radius: 4px;
  cursor: pointer;
  font-family: 'Calibri Regular', sans-serif;
  padding: 10px;
  width: 100px;
}

.bottonSalida:hover{
    background-color: #39A900;
}
    </style>
</head>
<body>
    <div class = "contenedor-superior">
    <a class="bottonSalida" href="../admin/index.php">Cerrar</a>
    </div>
    <br><br><br><br>
    <div class="container content">
        <div class="button-container">
            <a href="admin/index.php" class="floating-button" id="button1">
                <div class="image-container" id="image1"></div>
                <b>Equipos y Computadores</b>
            </a>
            <a href="admin2/index.php" class="floating-button" id="button2">
                <div class="image-container" id="image2"></div>
                <b>Patrones</b>
            </a>
        </div>

        <div class="image-row">
           
                <img src="img/senova.png" class="corner-image" alt="Sena TR">

        </div>
    </div>

    <footer>
        <div class="footer-content">
            <img src="img/govcos.png" alt="Imagen de Footer" class="footer-image">
        </div>
    </footer>

    <script>
        const images1 = [
            'img/rectangular4.png',
            'img/rectangular2.png',
            'img/rectangular3.png',
            'img/rectangular7.png'
        ];

        const images2 = [
            'img/rectangular5.png',
            'img/rectangular6.png',
            'img/rectangular.png',
            'img/rectangular8.png'
        ];

        let index1 = 0;
        let index2 = 0;

        function changeImage1() {
            document.getElementById('image1').style.backgroundImage = `url(${images1[index1]})`;
            index1 = (index1 + 1) % images1.length;
        }

        function changeImage2() {
            document.getElementById('image2').style.backgroundImage = `url(${images2[index2]})`;
            index2 = (index2 + 1) % images2.length;
        }

        setInterval(changeImage1, 3600); // Cambia cada 3.6 segundos
        setInterval(changeImage2, 5100); // Cambia cada 5.1 segundos

        // Inicializa las imágenes al cargar la página
        window.onload = function() {
            changeImage1();
            changeImage2();
        }
    </script>
</body>
</html>
