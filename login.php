<?php 
include ("bd/bd.php");

//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
<link rel="stylesheet" href="./View/styles/css/login.css?v=<?= $version ?>">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <div id="errorBox" class="error-message"></div>
    <div class="login-container">
        <div class="images-container">
            <img src="img/sena.png" alt="Logo SENA">
        </div>
        <form id="loginForm">
            <h2>Usuario</h2>
            <input type="email" name="correo" id="correo" required>
            
            <h2>Contraseña</h2>
            <input type="password" name="contrasena" id="contrasena" required>
            
            <button type="submit">Iniciar Sesión</button>
            
            <div class="recordar">
                <a href="renovar_contrasena.php">¿Olvide Contraseña?</a>
            </div>
            <div class="register-link-container">
                <a href="registro.php">Registrarse</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault(); // evita recargar la página
            const correo = document.getElementById('correo').value;
            const contrasena = document.getElementById('contrasena').value;
            const errorBox = document.getElementById('errorBox');

            fetch('login_procesar.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `correo=${encodeURIComponent(correo)}&contrasena=${encodeURIComponent(contrasena)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.tipo === 'admin') {
                        window.location.href = 'admin/index.php';
                    } else if (data.tipo === 'cliente') {
                        window.location.href = 'cliente/index.php';
                    } else {
                        window.location.href = 'error.html';
                    }
                } else {
                    errorBox.textContent = data.message;
                    errorBox.style.display = 'block';
                    setTimeout(() => {
                        errorBox.style.display = 'none';
                    }, 2000);
                }
            })
            .catch(error => {
                errorBox.textContent = "Error del servidor. Intente más tarde.";
                errorBox.style.display = 'block';
                setTimeout(() => {
                    errorBox.style.display = 'none';
                }, 2000);
            });
        });
    </script>
</body>
</html>
