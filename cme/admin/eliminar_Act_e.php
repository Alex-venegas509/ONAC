<?php
session_start();
?>
?>
<?php
include("encabezado/encabezado.php");
$host = 'localhost';
$usuario = 'root';  
$password = '';     
$database = 'sena'; 

// Crear una conexión a la base de datos
$db = new mysqli($host, $usuario, $password, $database);

// Comprobar la conexión
if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);
}

if (isset($_GET['id'])) {
    // Obtener el código del equipo a editar
    $id_act_seleccionada = $_GET['id'];

    // Obtener los detalles del equipo seleccionado 
    $sql_detalle_act = "SELECT * FROM actividades_e WHERE id = ?";
    $stmt_detalle_act = mysqli_prepare($db, $sql_detalle_act);
    mysqli_stmt_bind_param($stmt_detalle_act, 'i', $id_act_seleccionada);
    mysqli_stmt_execute($stmt_detalle_act);
    $resultado_detalle_act = mysqli_stmt_get_result($stmt_detalle_act);
    $detalle_act = mysqli_fetch_assoc($resultado_detalle_act);
}

if (isset($_GET['eliminar'])) {
    $id_act_eliminar = $_GET['eliminar'];

    // Eliminar la categoría de la base de datos
    $sql_eliminar_act = "DELETE FROM actividades_e WHERE id = ?";
    $stmt_eliminar_act = mysqli_prepare($db, $sql_eliminar_act);
    mysqli_stmt_bind_param($stmt_eliminar_act, 'i', $id_act_eliminar);
    $resultado_eliminar_act = mysqli_stmt_execute($stmt_eliminar_act);

    if ($resultado_eliminar_act) {
        echo "
        <script>
            alert('La actividad del equipo se ha eliminado correctamente');
            window.location.href = 'vistaEquipos.php';
        </script>";
        exit();
    } else {
        echo "
        <script>
            alert('Error al eliminar la actividad del equipo');
            window.location.href = 'vistaEquipos.php';
        </script>";
        exit();
    }
}
?>



<style>
/* Estilo para el botón Eliminar */
.btn-danger {
    background-color: #d9534f; /* Color de fondo rojo */
    color: white; /* Color del texto */
    padding: 10px 20px; /* Espaciado alrededor del texto */
    border: none; /* Sin borde */
    border-radius: 5px; /* Bordes redondeados */
    font-size: 16px; /* Tamaño de fuente */
    cursor: pointer; /* Cambia el cursor al pasar sobre el botón */
    transition: background-color 0.3s ease, transform 0.2s ease; /* Efecto de transición */
    text-align: center; /* Centra el texto */
    display: inline-block; /* Alineación en línea */
}

/* Efecto hover para el botón */
.btn-danger:hover {
    background-color: rgb(252, 252, 252); /* Color más oscuro de rojo al pasar el cursor */
    transform: scale(1.05); /* Efecto de aumento de tamaño */
}

/* Estilo para el botón flotante Regresar */
.floating-buttons {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #00AF00;
    color: black;
    padding: 15px;
    border-radius: 50%;
    border: none;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease;
}

.floating-buttons:hover {
    background-color: rgb(136, 247, 92);
}

/* Estilo general para el formulario */
.formulario {
    background-color: #fafafa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Estilo para la tabla dentro del formulario */
.vertical-table td input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc; /* Borde gris claro */
    border-radius: 5px; /* Bordes redondeados */
    background-color: #f9f9f9; /* Fondo gris claro */
    box-sizing: border-box; /* Evita que el padding rompa el layout */
}

/* Eliminar borde rojo si hay error de validación (si hay borde rojo por validación) */
.vertical-table td input:invalid {
    border-color: #ccc; /* Mantener el borde gris por defecto */
}

/* Estilo para el enfoque (focus) de los campos de entrada */
.vertical-table td input:focus {
    border-color: #007bff; /* Borde azul al enfocar */
    outline: none; /* Eliminar contorno por defecto */
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); /* Sombra sutil al enfocar */
}

/* Estilo para la tabla */
table {
    width: 100%;
    margin-bottom: 20px;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid;
}

th {
    font-size: 16px;
    color: #555;
    width: 25%;
    background-color: #f7f7f7;
}

td {
    font-size: 16px;
}

h2.title-1 {
    font-size: 28px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
}

h3 {
    color: #555;
    font-size: 20px;
    margin-bottom: 10px;
}
</style>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section_content section_content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <center>
                    <div class="overview-wrap">
                        <h2 class="title-1">Eliminar Actividad</h2>
                    </div>
                    <center>
                </div>
            </div>
            <br>
            <?php if (isset($detalle_act)) : ?>
                <div class="formulario">
                    <div class="if-parrafo">
                        <h3>Detalles de la actividad</h3>
                    </div>
                    <form action="" method="GET">
                        <table class="vertical-table">
                            <tbody>
                                <tr>
                                    <th>Codigo:</th>
                                    <td><input type="text" name="codigo" required value="<?php echo htmlspecialchars($detalle_act['codigo']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Actividad:</th>
                                    <td><input type="text" name="actividad" required value="<?php echo htmlspecialchars($detalle_act['actividad']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Fecha:</th>
                                    <td><input type="text" name="fecha" required value="<?php echo htmlspecialchars($detalle_act['fecha']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Realizada por:</th>
                                    <td><input type="text" name="realizada_por" required value="<?php echo htmlspecialchars($detalle_act['realizada_por']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Informe:</th>
                                    <td><input type="text" name="informe" required value="<?php echo htmlspecialchars($detalle_act['informe']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Punto de calibracion:</th>
                                    <td><input type="text" name="punto_cal" required value="<?php echo htmlspecialchars($detalle_act['punto_cal']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Error obtenido:</th>
                                    <td><input type="text" name="error_o" required value="<?php echo htmlspecialchars($detalle_act['error_o']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Incertidumbre:</th>
                                    <td><input type="text" name="incertidumbre" required value="<?php echo htmlspecialchars($detalle_act['incertidumbre']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Evaluación:</th>
                                    <td><input type="text" name="evaluacion" required value="<?php echo htmlspecialchars($detalle_act['evaluacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Observacion:</th>
                                    <td><input type="text" name="observacion" required value="<?php echo htmlspecialchars($detalle_act['observacion']); ?>" readonly></td>
                                </tr>
                                <tr>
                                    <th>Autorización:</th>
                                    <td><input type="text" name="autorizacion" required value="<?php echo htmlspecialchars($detalle_act['autorizacion']); ?>" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <form action="" method="GET" onsubmit="return confirm('¿Estás seguro que deseas eliminar esta actividad?');">
                            <input type="hidden" name="eliminar" value="<?php echo htmlspecialchars($detalle_act['id']); ?>">
                            <button type="submit" class="btn btn-danger">Eliminar actividad</button>
                        </form>
                    </form>
                </div>
                <a href="./vistaEquipos.php">
                    <button class="floating-buttons">Regresar</button>
                </a>
            <?php else : ?>
                <p>Selecciona una actividad para eliminar.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
