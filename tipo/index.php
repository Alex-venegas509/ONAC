<?php
session_start();
if (empty($_SESSION["id"])) {
    exit;
}
//$version = '1.0'; // para producción
$version = time(); // descomenta esto para evitar cache en desarrollo

$servername = "localhost";
$username = "root";
$password = "";
$database = "sena";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT id, nombre, apellido, cedula, correo, tipo FROM usuarios";
$result = $conn->query($sql);
?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registros</title>
        <link rel="stylesheet" href="..\View\styles\css\cambio_de_tipo.css?v=<?= $version ?>">
        <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">        
    </head>
    <div id="toast"></div>
    <body>
    <form id="formulario-usuarios" method="POST">
    <h1><strong>REGISTROS</strong></h1>
        <div class="buttons">
            <button type="submit" class="btn">Guardar</button>
            <a href="../admin/index.php" class="btn-Back">Volver</a>
        </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Cedula</th>
                    <th>Correo</th>
                    <th>Tipo</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["apellido"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["cedula"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["correo"]) . "</td>";
                    echo "<td>";
                    echo "<select name='tipo[" . $row["id"] . "]' class='selector-tipo'>";
                    echo "<option value='Seleccione una opción'" . ($row["tipo"] === "Seleccione una opción" ? " selected" : "") . ">Seleccione una opción</option>";
                    echo "<option value='admin'" . ($row["tipo"] === "admin" ? " selected" : "") . ">Administrador</option>";
                    echo "<option value='cliente'" . ($row["tipo"] === "cliente" ? " selected" : "") . ">Analista</option>";
                    echo "</select>";
                    echo "</td>";
                    echo "<td><button type='button' class='btn-eliminar' data-id='" . $row["id"] . "'>Eliminar</button></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay registros</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
    </form>
    <script>
            const cambiosPendientes = {};

            document.querySelectorAll('.selector-tipo').forEach(function(select) {
                select.addEventListener('change', function() {
                    const tipoNuevo = this.value;
                    const fila = this.closest('tr');
                    const idUsuario = fila.querySelector('select').name.match(/\d+/)[0]; // Extrae el ID del name='tipo[ID]'
                    cambiosPendientes[idUsuario] = tipoNuevo;
        });
    });

            document.getElementById('formulario-usuarios').addEventListener('submit', function(e) {
                e.preventDefault();

                    const formData = new FormData();
                        for (const id in cambiosPendientes) {
                        formData.append(`tipo[${id}]`, cambiosPendientes[id]);
        }

            if (Object.keys(cambiosPendientes).length === 0) {
                showToast("No hay cambios por guardar.");
                return;
        }

            fetch('../tipo/actualizar_tipo.php', {
            method: 'POST', 
            body: formData
        })
            .then(response => response.text())
            .then(data => {
                console.log(data);
                showToast("Todos los cambios se han guardado.");
                for (let id in cambiosPendientes) {
                    delete cambiosPendientes[id];
        }
    })
            .catch(error => {
                console.error('Error al guardar cambios:', error);
                    showToast("Error al guardar cambios.");
    });
});
    </script>

    <script>
       document.querySelectorAll('.btn-eliminar').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        if (confirm("¿Estás seguro de que deseas eliminar este ensayo?")) {
            fetch('../tipo/eliminar_usuario.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === 'success') {
                    showToast("Ensayo eliminado correctamente.");
                    // Opcional: eliminar visualmente la fila de la tabla
                    button.closest('tr').remove();
                } else {
                    showToast("Error al eliminar el ensayo.", 'error');
                }
            })
            .catch(error => {
                console.error('Error en la petición:', error);
                showToast("Error en la conexión con el servidor.", 'error');
            });
        }
    });
});

function showToast(message, type = 'success') {
    const toast = document.getElementById("toast");
    if (!toast) return;

    toast.textContent = message;

    // Color según tipo
    toast.style.backgroundColor = {
        success: '#00304D',
        error: '#dc3545',
        warning: '#ffc107'
    }[type] || '#00304D';

    toast.classList.add("show");

    // Ocultar automáticamente luego de 3 segundos
    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}
</script>

</body>
</html>
