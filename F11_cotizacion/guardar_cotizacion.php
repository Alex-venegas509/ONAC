<?php 
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "sena";  

$conn = new mysqli($servername, $username, $password, $dbname);  

if ($conn->connect_error) {     
    die("Conexión fallida: " . $conn->connect_error); 
}  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {     
    $no_cotizacion = $_POST['no_cotizacion'] ?? '';     
    $fecha_cotizacion = $_POST['fecha_cotizacion'] ?? '';     
    $nombre_empresa = $_POST['nombre_empresa'] ?? '';     
    $nombre_cliente = $_POST['nombre_cliente'] ?? '';     
    $direccion = $_POST['direccion'] ?? '';     
    $telefono = $_POST['telefono'] ?? '';     
    $nit = $_POST['nit'] ?? '';     
    $ciudad = $_POST['ciudad'] ?? '';     
    $email = $_POST['email'] ?? '';     
    $observaciones_cliente = $_POST['observaciones_cliente'] ?? '';     
    $observaciones_laboratorio = $_POST['observaciones_laboratorio'] ?? '';     
    $respuesta = $_POST['respuesta'] ?? '';     
    
    // Arrays de items
    $id_lab = $_POST['id_lab'] ?? [];     
    $id_cliente = $_POST['id_cliente'] ?? [];     
    $descripcion_item_ensayo = $_POST['descripcion_item_ensayo'] ?? [];     
    $ensayo_a_realizar = $_POST['ensayo_a_realizar'] ?? [];     
    $acreditado = $_POST['acreditado'] ?? [];     
    $metodo_de_ensayo = $_POST['metodo_de_ensayo'] ?? [];     
    $cantidad_ensayos = $_POST['cantidad_ensayos'] ?? [];     
    $valor_unitario = $_POST['valor_unitario'] ?? [];     
    $valor_total = $_POST['valor_total'] ?? [];     
    $suma_total = floatval($_POST['suma_total'] ?? 0);           
    
    $condiciones_comerciales = $_POST['condiciones_comerciales'] ?? ''; // Nuevo campo para condiciones comerciales
    $nombre_autoriza = $_POST['nombre_autoriza'] ?? '';
    $cargo_autoriza = $_POST['cargo_autoriza'] ?? '';
    $fields_count = count($id_lab);     
    
    // Validar que todos los arrays tengan la misma longitud
    if (         
        $fields_count === count($id_cliente) &&         
        $fields_count === count($descripcion_item_ensayo) &&         
        $fields_count === count($ensayo_a_realizar) &&         
        $fields_count === count($acreditado) &&         
        $fields_count === count($metodo_de_ensayo) &&         
        $fields_count === count($cantidad_ensayos) &&         
        $fields_count === count($valor_unitario) &&         
        $fields_count === count($valor_total)      
    ) {         
        // SQL SIN id_grupo
        $sql = "INSERT INTO f011 (             
            no_cotizacion, fecha_cotizacion, nombre_empresa, nombre_cliente, direccion, telefono, 
            nit, ciudad, email, observaciones_cliente, observaciones_laboratorio, respuesta, 
            id_lab, id_cliente, descripcion_item_ensayo, ensayo_a_realizar, acreditado, 
            metodo_de_ensayo, cantidad_ensayos, valor_unitario, valor_total, suma_total , condiciones_comerciales, nombre_autoriza, cargo_autoriza    
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";          
        
        $stmt = $conn->prepare($sql);         
        if ($stmt === false) {             
            die("Error al preparar la consulta: " . $conn->error);         
        }          
        
        for ($i = 0; $i < $fields_count; $i++) {             
            // CORREGIDO: bind_param con tipos correctos
            $stmt->bind_param(                 
              "ssssssssssssssssssidddsss",  
              $no_cotizacion, $fecha_cotizacion, $nombre_empresa, $nombre_cliente, 
              $direccion, $telefono, $nit, $ciudad, $email, $observaciones_cliente, 
              $observaciones_laboratorio, $respuesta, $id_lab[$i], $id_cliente[$i], 
              $descripcion_item_ensayo[$i], $ensayo_a_realizar[$i], $acreditado[$i], 
              $metodo_de_ensayo[$i], $cantidad_ensayos[$i], $valor_unitario[$i], 
              $valor_total[$i], $suma_total, $condiciones_comerciales, $nombre_autoriza, $cargo_autoriza          
          );
             
            
            if (!$stmt->execute()) {                 
                echo "Error al insertar el registro $i: " . $stmt->error . "<br>";             
            } else {                 
                echo "Registro $i insertado correctamente.<br>";             
            }         
        }           
        
        $stmt->close();     
    } else {         
        echo "Error: El número de campos de ensayo no coincide.<br>";     
    } 
}  

$conn->close(); 
?>