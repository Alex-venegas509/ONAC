<?php
session_start();
class usuario {
    public function ingresar($correo,$contrasena) {
        include("conexion.php");

        // Verificar que los campos no estén vacíos
        if (empty($correo) || empty($contrasena)) {
            header("Location: login.php?error=4"); // Error por campos vacíos
            exit();
        }

        // Consulta preparada para evitar inyecciones SQL
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        
        // Ejecutar la consulta
        if (!$stmt->execute()) {
            die('Error en la ejecución de la consulta: [' . $db->error . ']');
        }

        // Obtener el resultado
        $result = $stmt->get_result();

        // Inicializar variables
        $ccontraseña = '';
        $idd = '';
        $tipo = '';

        if ($row = $result->fetch_assoc()) {
            $ccontraseña = $row["clave"]; // Contraseña encriptada
            $idd = $row["id"]; // ID usuario
            $tipo = $row["tipo"]; // Tipo de usuario
        }

        // Verificación de contraseña
        if ($contrasena == $ccontraseña) {
            // Almacena los datos del usuario en la sesión
            $_SESSION['id'] = $idd;

            // Redirige según el tipo de usuario
            if ($tipo == "admin") {
                header("Location: index.php");
            } elseif ($tipo == "cliente") {
                header("Location: admin2/index.php");
            } else {
                header("Location: login.php?error=3");
            }
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=2");
            exit();
        }
    }
}

$final = new usuario();
$final->ingresar($_POST["correo"], $_POST["contrasena"]);
?>