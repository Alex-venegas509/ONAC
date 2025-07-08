<?php
// solicitar_reset.php
session_start();
include ("bd/bd.php");

$host = 'localhost';
$usuario = 'root';
$password = '';
$database = 'sena';

$db = new mysqli($host, $usuario, $password, $database);

if ($db->connect_error) {
    die("Conexión fallida: " . $db->connect_error);
}

$errors = array();
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $documento = $db->real_escape_string($_POST['documento']);
    $email = $db->real_escape_string($_POST['email']);
    
    // Verificar si el documento y email coinciden
    $query = "SELECT id, email FROM usuarios WHERE documento = '$documento' AND email = '$email'";
    $result = $db->query($query);
    
    if ($result->num_rows > 0) {
        // Generar token único
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour')); // Expira en 1 hora
        
        // Guardar token en la base de datos
        $insert_token = "INSERT INTO password_reset_tokens (documento, token, expires_at, created_at) 
                        VALUES ('$documento', '$token', '$expires', NOW())
                        ON DUPLICATE KEY UPDATE 
                        token = '$token', expires_at = '$expires', created_at = NOW()";
        
        if ($db->query($insert_token)) {
            // Enviar email con enlace de recuperación
            $reset_link = "http://tu-sitio.com/reset_password.php?token=$token";
            
            // Aquí implementarías el envío de email
            // mail($email, "Recuperación de contraseña", "Enlace: $reset_link");
            
            $success = true;
        } else {
            $errors[] = "Error al procesar la solicitud.";
        }
    } else {
        $errors[] = "El documento y email no coinciden con nuestros registros.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Recuperar Contraseña</h4>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <strong>¡Enviado!</strong> Se ha enviado un enlace de recuperación a tu email.
                            El enlace expirará en 1 hora.
                        </div>
                    <?php else: ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="form-group">
                                <label for="documento">Documento:</label>
                                <input id="documento" type="text" class="form-control" 
                                       name="documento" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input id="email" type="email" class="form-control" 
                                       name="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                Enviar enlace de recuperación
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="text-center mt-3">
                        <a href="login.php">Volver al login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<?php
// security_utils.php - Utilidades de seguridad
class SecurityUtils {
    
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }
    
    public static function rateLimitCheck($ip, $action, $maxAttempts = 5, $timeWindow = 3600) {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Limpiar intentos antiguos
        $stmt = $conn->prepare("DELETE FROM rate_limits WHERE ip = ? AND action = ? AND created_at < ?");
        $stmt->execute([$ip, $action, date('Y-m-d H:i:s', time() - $timeWindow)]);
        
        // Contar intentos actuales
        $stmt = $conn->prepare("SELECT COUNT(*) FROM rate_limits WHERE ip = ? AND action = ?");
        $stmt->execute([$ip, $action]);
        $attempts = $stmt->fetchColumn();
        
        if ($attempts >= $maxAttempts) {
            return false;
        }
        
        // Registrar intento
        $stmt = $conn->prepare("INSERT INTO rate_limits (ip, action, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$ip, $action]);
        
        return true;
    }
    
    public static function validatePassword($password) {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = "La contraseña debe tener al menos 8 caracteres.";
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "La contraseña debe contener al menos una mayúscula.";
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "La contraseña debe contener al menos una minúscula.";
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "La contraseña debe contener al menos un número.";
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = "La contraseña debe contener al menos un carácter especial.";
        }
        
        return $errors;
    }
}

// solicitar_reset.php - Solicitud de recuperación mejorada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include ("bd/bd.php");
require_once 'email_service.php';
require_once 'security_utils.php';

$db = new Database();
$conn = $db->getConnection();
$emailService = new EmailService();

$errors = [];
$success = false;
$clientIp = $_SERVER['REMOTE_ADDR'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar CSRF
    if (!SecurityUtils::validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token de seguridad inválido.";
    }
    
    // Verificar rate limiting
    if (!SecurityUtils::rateLimitCheck($clientIp, 'password_reset', 3, 1800)) {
        $errors[] = "Demasiados intentos. Inténtalo en 30 minutos.";
    }
    
    if (empty($errors)) {
        $documento = trim($_POST['documento']);
        $email = trim($_POST['email']);
        
        // Validar formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Formato de email inválido.";
        }
        
        if (empty($errors)) {
            // Verificar credenciales (usando prepared statements)
            $stmt = $conn->prepare("SELECT id, email, nombre FROM usuarios WHERE documento = ? AND email = ?");
            $stmt->execute([$documento, $email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Generar token seguro
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Guardar token
                $stmt = $conn->prepare("INSERT INTO password_reset_tokens (documento, token, expires_at, created_at) 
                                       VALUES (?, ?, ?, NOW()) 
                                       ON DUPLICATE KEY UPDATE 
                                       token = ?, expires_at = ?, created_at = NOW()");
                $stmt->execute([$documento, $token, $expires, $token, $expires]);
                
                // Enviar email
                if ($emailService->sendPasswordResetEmail($email, $token, $documento)) {
                    $success = true;
                    // Log del evento
                    error_log("Password reset requested for documento: $documento");
                } else {
                    $errors[] = "Error al enviar el email. Inténtalo más tarde.";
                }
            } else {
                // Mensaje genérico para prevenir enumeración de usuarios
                $success = true; // Mentimos por seguridad
            }
        }
    }
}

$csrfToken = SecurityUtils::generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Cambiar Contraseña</h4>
                </div>
                <div class="card-body">
                    <?php if (!$valid_token): ?>
                        <div class="alert alert-danger">
                            <strong>Enlace inválido o expirado.</strong>
                            <br>Por favor, solicita un nuevo enlace de recuperación.
                        </div>
                        <a href="solicitar_reset.php" class="btn btn-primary">
                            Solicitar nuevo enlace
                        </a>
                    <?php elseif ($success): ?>
                        <div class="alert alert-success">
                            <strong>¡Contraseña actualizada!</strong>
                            <br>Ya puedes iniciar sesión con tu nueva contraseña.
                        </div>
                        <a href="login.php" class="btn btn-primary">Ir al login</a>
                    <?php else: ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="form-group">
                                <label for="new_password">Nueva Contraseña:</label>
                                <input id="new_password" type="password" class="form-control" 
                                       name="new_password" required minlength="8">
                                <small class="form-text text-muted">
                                    Mínimo 8 caracteres
                                </small>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirmar Contraseña:</label>
                                <input id="confirm_password" type="password" class="form-control" 
                                       name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                Cambiar contraseña
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>