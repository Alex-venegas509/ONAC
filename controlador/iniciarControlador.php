<?php 
session_start();
if(isset($_POST["ingresar"])) {
    
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    // Realizar la consulta para verificar si el usuario está en la base de datos
    $sql = "SELECT * FROM usuarios WHERE correo = :correo";
    $statement = $conexion->prepare($sql);
    $statement->bindParam(':correo', $correo, PDO::PARAM_STR);
    $statement->execute();
    $usuario = $statement->fetch(PDO::FETCH_ASSOC);
    
    if ($usuario) {
        // Comparar la contraseña ingresada con la contraseña almacenada en la base de datos
        if (password_verify($contrasena, $usuario['contrasena'])) {

            
            echo $usuario["tipo"];
            $_SESSION["nombre"]=$usuario["nombre"];
            $_SESSION["apellido"]=$usuario["apellido"];
            $_SESSION['tipo']=$usuario['tipo'];
            $_SESSION['id']=$usuario['id'];


            if($usuario["tipo"]=="admin"){
                header("Location: admin/index.php");
            }else if ($usuario["tipo"]=="cliente"){
                header("Location: cliente/index.php");
            }else{
                header("Location: error.html");
            }
           
            exit;
        } else {
            echo "no estas ingresando";
            //echo "<script>document.addEventListener('DOMContentLoaded', function() {document.getElementById('myModal').style.display = 'block';});</script>";
        }
    } else {
        
        echo "El usuario no está registrado.";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div id="myModal" class="modal">
        <div class="modal-content">
        <video muted autoplay loop width="55%">
            <source src="img/llorando.mp4">
        </video>
            <span class="close">&times;</span>
            <p class="mensaje"> Correo o Contraseña incorrecto</p>
        </div>
</div>



</body>
<script>
        var modal = document.getElementById("myModal");
        var span = document.getElementsByClassName("close")[0];
    

        span.onclick = function() {
            modal.style.display = "none";
        }

        

</script>

</html>




