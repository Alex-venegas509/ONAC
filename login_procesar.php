<?php
session_start();
include("bd/bd.php"); // Asegúrate de que $conexion esté inicializado

header('Content-Type: application/json');

$response = ["success" => false, "message" => "Usuario o contraseña incorrectos."];

if (isset($_POST["correo"], $_POST["contrasena"])) {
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

        $response["success"] = true;
        $response["tipo"] = $usuario['tipo']; // redirigir según tipo
    }
}

echo json_encode($response);
exit;
