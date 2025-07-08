<?php
session_start();

// Conexión a la base de datos
try {
    $conn = new PDO('mysql:host=localhost;dbname=cme', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST["nombre"] ?? "";
    $apellido = $_POST["apellido"] ?? "";
    $documento = $_POST["documento"] ?? "";
    $contrasena = $_POST["contrasena"] ?? "";
    $correo = $_POST["correo"] ?? "";
    $tipo = $_POST["tipo"] ?? "";

    // Verificar si el usuario ya está registrado
    $verificando = $conn->prepare("SELECT * FROM usuarios WHERE documento = :documento OR correo = :correo");
    $verificando->bindParam(":documento", $documento);
    $verificando->bindParam(":correo", $correo);
    $verificando->execute();
    $resultado = $verificando->fetch();

    if ($resultado) {
        $mensaje = "El usuario ya está registrado.";
    } else {
        /*
        $contrasena_hash = password_hash($contrasena,  PASSWORD_BCRYPT, array("cost"=>12))."\n";
        */
        // Insertar nuevo usuario
        $sentencia = $conn->prepare("INSERT INTO usuarios (nombre, apellido, documento, clave, correo, tipo) VALUES (?, ?, ?, ?, ?, ?)");
        $sentencia->execute([$nombre, $apellido, $documento, $contrasena, $correo, $tipo]);

        // Establece la sesión con el ID del nuevo usuario
        if ($sentencia->execute()) {
            // Asignamos el último ID insertado en la sesión
            $_SESSION["id"] = $conn->lastInsertId();
        }

        if ($tipo == "admin") {
            header("Location: admin/index.php");
        } elseif ($tipo == "cliente") {
            header("Location: admin2/index.php");
        }
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.3/minty/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/registro.css">
</head>
<body>

<center>
    <div class="container">
        <img src="img/LogoSena.png" alt="logo" width="30%">
        <h2>Registro</h2>
        <?php if (isset($mensaje)) { ?>
            <div class="alert alert-danger"><?php echo $mensaje; ?></div>
        <?php } ?>
        <form id="registration-form" onsubmit="return validarFormulario()" method="post">
            <input type="hidden" id="tipo" name="tipo" value="cliente" required>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre" required><br>
            <input type="text" id="apellido" name="apellido" placeholder="Apellido" required><br>
            <input type="text" id="documento" name="documento" placeholder="Documento" required><br>
            <input type="email" id="correo" name="correo" placeholder="Correo" required><br>
            <input type="email" id="correo2" name="correo2" placeholder="Confirmar correo" required><br>
            <input type="password" id="contrasena" name="contrasena" placeholder="Contraseña" required><br>
            <input type="password" id="confirmar-contrasena" name="confirmar-contrasena" placeholder="Confirmar contraseña" required><br>
            <br><br>
            <button type="submit" name="registrar" class="btn btn-primary">Registrar</button>
            <button type="button" onclick="volver()" class="btn btn-secondary">Volver</button>
        </form>
    </div>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <video muted autoplay loop width="75%">
                <source src="img/llorando.mp4">
            </video>
            <span class="close" onclick="cerrarModal('myModal')">&times;</span>
            <p class="mensaje">Correo o contraseña no coinciden.</p>
        </div>
    </div>

    <script>
        function volver() {
            window.location.href = "login.php";
        }

        function validarFormulario() {
            const contrasena = document.getElementById("contrasena").value;
            const confirmarContrasena = document.getElementById("confirmar-contrasena").value;
            const correo = document.getElementById("correo").value;
            const confirmarCorreo = document.getElementById("correo2").value;

            if (contrasena !== confirmarContrasena || correo !== confirmarCorreo) {
                document.getElementById("myModal").style.display = "block";
                return false;
            }
            
            return true;
        }

        function cerrarModal(id) {
            var modal = document.getElementById(id);
            modal.style.display = "none";
        }
    </script>
</body>
</html>
