<?php 
session_start();
require '../conexion.php'; 

if(isset($_POST["ingresar"])) {
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    
    $sql = "SELECT * FROM usuarios WHERE correo = :correo";
    $statement = $conexion->prepare($sql);
    $statement->bindParam(':correo', $correo, PDO::PARAM_STR);
    $statement->execute();
    $usuario = $statement->fetch(PDO::FETCH_ASSOC);
    
    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["apellido"] = $usuario["apellido"];
        $_SESSION['tipo'] = $usuario['tipo'];
        $_SESSION['id'] = $usuario['id'];

        if ($usuario["tipo"] == "admin") {
            header("Location: admin/index.php");
            exit;
        } else if ($usuario["tipo"] == "cliente") {
            header("Location: cliente/index.php");
            exit;
        } else {
            header("Location: error.html");
            exit;
        }
    } else {
        $_SESSION['error'] = "Correo o Contraseña incorrectos";
        header("Location: login.php"); 
        exit;
    }
}
?>
