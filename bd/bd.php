<?php 
    $host 	   = "localhost";
    $usuariobd = "root";
    $password  = "";
    $nombrebd  = "sena";
    $dsn  	   = "mysql:host=$host;dbname=$nombrebd";
    
    try{
        $conexion = new PDO($dsn,$usuariobd,$password);

    }
    catch(PDOException $error){
        echo $error->getMessage();
    }
?>

