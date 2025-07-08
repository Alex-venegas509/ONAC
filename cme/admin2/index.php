
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMINISTRADOR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">
    
</head>

<body>
    
<style>
body {
    background-image: url('imagenes/fondocmee.jpg');
    background-repeat: no-repeat; /* No repetir la imagen */
    background-size: cover; /* Ajustar la imagen para cubrir todo el fondo */
    background-position: center; /* Centrar la imagen */
    position: relative; /* Para posicionar el botón en relación al body */
    height: 100vh; /* Asegurar que el body ocupe todo el alto de la ventana */
    margin: 0; /* Eliminar márgenes por defecto */
}


.button-container {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    flex-direction: column; 
    gap: 20px; 
}



button.floating-button {
            border: none;
            padding: 15px 30px;
            background-color: rgba(4, 50,77, 0.7);  /* Fondo ligeramente transparente */
            color:rgb(255, 255, 255);  
            border-radius: 50px;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: background-color 0.3s;
            width: 100%;
            backdrop-filter: blur(5px); /* Efecto de desenfoque en el fondo */
}

button.floating-button:hover {
            background-color: #04324D;
            color: black;
        }
button.float {
    border: none;
    padding: 10px 20px;
    background-color: rgba(225, 0, 0, 0.7);
    color: white;
    border-radius: 50px;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    text-align: center;
    z-index: 1000;
}


button a {
    color: rgb(0, 0, 0);
    text-decoration: none;
    display: block;
}


button:hover {
    background-color: #000000; 
    color: #20ec05; 
}


.button-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        button {
            border: none;
            padding: 15px 30px;
            background-color: white; 
            color: #39A900;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: background-color 0.3s;
            width: 100%;
        }

        button:hover {
            background-color: #FFFFFF;
            color: black;
        }

        button a {
            color: inherit; 
            text-decoration: none;
            display: block;
            height: 100%; 
            width: 100%; 
        }

        .salir {
            background-color: white; /* Cambiar el color de fondo a rojo */
            color: #04324D; /* Cambiar el color del texto a blanco */
        }

        .salir:hover {
            background-color: darkred; /* Cambiar a un rojo más oscuro al pasar el mouse */
            color: white; /* Mantener el texto en blanco */
        }

        .floating-buttonss {
            position: absolute; /* Cambiar a posición absoluta */
            bottom: 0; /* Alinear al fondo */
            left: 0; /* Alinear a la izquierda */
            width: 100%; /* Asegurar que el botón ocupe el 100% del ancho */
            padding: 8px 0; /* Ajustar el padding para una mejor apariencia */
            font-size: 16px;
            border: none;
            border-radius: 0; /* Eliminar el radio para que se ajuste al borde */
            background-color: #00304D; 
            color: white;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
        }

        .floating-buttonss:hover {
            background-color: white;
            color: #00304D;
        }

        .floating-buttonss:focus {
            outline: none;
        }
</style>
<div class="button-container">
    <button class="floating-button" id="button1">
        <a href="registrarPatron.php"><b>Registrar Patron</b></a>
    </button>

    <button class="floating-button" id="button2">
        <a href="patrones_registrados.php"><b>Patrones Registrados</b></a>
    </button>

<!-- DESAHBILITADO
    <button class="floating-button" id="button4">
        <a href="registrarComputador.php"><b>Registrar nuevo computador</b></a>
    </button>
    

    <button class="floating-button" id="button4">
        <a href="vistaComputador.php"><b>Hoja de vida computadores</b></a>
    </button>
    -->
    <button class="float" id="button3">
        <a href="../index.php"><b>volver</b>
    </button>
</div>
    
</body>
</html>