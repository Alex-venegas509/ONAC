<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("bd/bd.php");

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

if ($_POST) {

    $nombre = $_POST["nombre"] ?? "";
    $apellido = $_POST["apellido"] ?? "";
    $cedula = $_POST["cedula"] ?? "";
    $contrasena = $_POST["contrasena"] ?? "";
    $correo = $_POST["correo"] ?? "";
    $tipo = $_POST["tipo"] ?? "";

    // Verificar si el usuario ya está registrado
    $verificando = $conexion->prepare("SELECT * FROM usuarios WHERE cedula = :cedula OR correo = :correo");
    $verificando->bindParam(":cedula", $cedula);
    $verificando->bindParam(":correo", $correo);
    $verificando->execute();
    $resultado = $verificando->fetch();

    if ($resultado) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const box = document.getElementById('mensajeBox');
                box.textContent = 'El usuario ya está registrado.';
                box.style.display = 'block';
                setTimeout(() => {
                    box.style.display = 'none';
                }, 3000);
            });
        </script>";
    } else {
        $contrasena_hash = password_hash($contrasena, PASSWORD_BCRYPT);

        $sentencia = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, cedula, contrasena, correo, tipo) 
            VALUES (:nombre, :apellido, :cedula, :contrasena, :correo, :tipo)");
        $sentencia->bindParam(":nombre", $nombre);
        $sentencia->bindParam(":apellido", $apellido);
        $sentencia->bindParam(":cedula", $cedula);
        $sentencia->bindParam(":contrasena", $contrasena_hash);
        $sentencia->bindParam(":correo", $correo);
        $sentencia->bindParam(":tipo", $tipo);

        $sentencia->execute();
        $conexion = null;

        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const box = document.getElementById('mensajeBox');
                box.textContent = 'Registro exitoso. Redirigiendo...';
                box.style.display = 'block';
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            });
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="./View/styles/css/estilos.css?v=<?= $version ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<div id="mensajeBox" style="display: none;"></div>
<body>
    <div class="container">
        <img src="img/sena.png" alt="logo" width="40%" align-items="center">
        <h2 class="titulo-registro">Registro</h2>
        <form id="registration-form"  onsubmit="return validarFormulario()" method="post">
        <input type="hidden" id="tipo" name="tipo" value="cliente" required>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre" required><br>
        <input type="text" id="apellido" name="apellido" placeholder="Apellido" required><br>
        <input type="number" id="cedula" name="cedula" placeholder="Cedula" required><br>
        <input type="email" id="correo" name="correo" placeholder="Correo" required><br>
        <input type="email" id="correo2" name="correo2" placeholder="Confirmar correo" required><br>
        <input type="password" id="contrasena" name="contrasena" placeholder="Contraseña" required><br>
        <input type="password" id="confirmar-contrasena" name="confirmar-contrasena" placeholder="confirmar contrasena" required><br>
        <div class="btn-container">
            <button type="submit" class="btn-registrar">Registrar</button>
            <button type="button" class="btn-volver" onclick="volver()">Volver</button>
        </div>
    </form>
</div>  
    </div> 
        </form>
     <script>
        function volver(){
            window.location.href="login.php";
        }
    </script>
    <script>
    function volver() {
        window.location.href = "login.php";
    }

    function validarFormulario() {
        const contrasena = document.getElementById("contrasena").value;
        const confirmarContrasena = document.getElementById("confirmar-contrasena").value;
        const correo = document.getElementById("correo").value;
        const confirmarcorreo = document.getElementById("correo2").value;

        if (contrasena !== confirmarContrasena || correo !== confirmarcorreo) {
            mostrarModal("Los correos o contraseñas no coinciden.");
            return false;
        }

        return true; // se envía el formulario si todo está bien
    }

    function mostrarModal(mensaje) {
        const modal = document.getElementById("myModal");
        const mensajeElemento = document.getElementById("mensaje");
        mensajeElemento.textContent = mensaje;
        modal.style.display = "block";

        setTimeout(() => {
            modal.style.display = "none";
        }, 3000);
    }

    function cerrarModal() {
        document.getElementById("myModal").style.display = "none";
    }

    // Cerrar al hacer clic fuera del modal
    window.onclick = function(event) {
        const modal = document.getElementById("myModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };
</script>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Work Sans Regular:wght@300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Calibri Regular:wght@300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Calibri Bold:wght@300;400;500;600;700&display=swap');
                
    .titulo-registro {
    color: #000000;
    font-family: 'Calibri bold', sans-serif;
    font-size: 24px;
}

.container {
    width: 300px;
    padding: 16px;
    background-color: #ffffff;
    margin-top: 10px;
    border-radius: 8px;
    box-shadow: 0px 0px 10px 0px #00000020;
}

.container input {
    display: block;
    width: 90%;
    color: #000000; /* Color del texto ingresado */
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #39A900;
}

.container input::placeholder {
    color: #000000; /* Color del placeholder */
    font-family: 'Calibri Regular', sans-serif;
    font-size: 16px;
}

.btn-registrar {
    width: 100%;
    padding: 10px;
    background-color: #39A900 !important;  
    color: #ffffff;
    border: none;
    font-size: 12px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    font-family: 'Calibri Regular', sans-serif;
    font-size: 16px;
}

.btn-registrar:hover {
    background-color: #007832 !important;  
}

.btn-volver {
    width: 100%;
    padding: 10px;
    background-color: #007832 !important;  
    color: #ffffff;
    border: none;
    font-size: 12px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    font-family: 'Calibri Regular', sans-serif;
    font-size: 16px;
}

.btn-volver:hover {
    background-color: #39A900 !important; 
}

#mensajeBox {
    display: none;
    background-color: #00304D;
    color: white;
    border: 1px solid #00304D;
    padding: 10px;
    margin: 15px 0;
    border-radius: 5px;
    text-align: center;
    font-size: 14px;
}
    </style>
</body>
</html>