<?php
// reset_password.php - Cambiar contraseña con token
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de base de datos
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sena';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para generar token CSRF
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para validar token CSRF
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Función para validar contraseña
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "La contraseña debe tener al menos 8 caracteres.";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Debe contener al menos una mayúscula.";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Debe contener al menos una minúscula.";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Debe contener al menos un número.";
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Debe contener al menos un carácter especial (!@#$%^&*).";
    }
    
    return $errors;
}

// Variables
$errors = [];
$success = false;
$validToken = false;
$tokenExpired = false;
$documento = '';

// Verificar token del URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Verificar si el token existe y no ha expirado
    $stmt = $pdo->prepare("SELECT documento, expires_at FROM password_reset_tokens 
                          WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $tokenData = $stmt->fetch();
    
    if ($tokenData) {
        $validToken = true;
        $documento = $tokenData['documento'];
    } else {
        // Verificar si el token existe pero ha expirado
        $stmt = $pdo->prepare("SELECT documento FROM password_reset_tokens WHERE token = ?");
        $stmt->execute([$token]);
        if ($stmt->fetch()) {
            $tokenExpired = true;
        }
    }
}

// Procesar formulario de cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    // Verificar CSRF
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Token de seguridad inválido.";
    }
    
    if (empty($errors)) {
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Validar contraseñas
        $passwordErrors = validatePassword($newPassword);
        if (!empty($passwordErrors)) {
            $errors = array_merge($errors, $passwordErrors);
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = "Las contraseñas no coinciden.";
        }
        
        if (empty($errors)) {
            // Encriptar nueva contraseña
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Actualizar contraseña en la base de datos
            $stmt = $pdo->prepare("UPDATE usuarios SET clave = ? WHERE documento = ?");
            
            if ($stmt->execute([$hashedPassword, $documento])) {
                // Eliminar token usado
                $stmt = $pdo->prepare("DELETE FROM password_reset_tokens WHERE token = ?");
                $stmt->execute([$token]);
                
                // Limpiar tokens expirados
                $stmt = $pdo->prepare("DELETE FROM password_reset_tokens WHERE expires_at < NOW()");
                $stmt->execute();
                
                $success = true;
                
                // Log del cambio exitoso
                error_log("Password successfully changed for documento: $documento");
            } else {
                $errors[] = "Error al actualizar la contraseña. Inténtalo de nuevo.";
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cambiar Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .reset-card { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px); 
            border: none;
            border-radius: 15px;
        }
        .btn-primary { 
            background: linear-gradient(45deg, #667eea, #764ba2); 
            border: none; 
            border-radius: 25px;
        }
        .btn-primary:hover { 
            background: linear-gradient(45deg, #764ba2, #667eea); 
            transform: translateY(-2px);
        }
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
        }
        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
            border: none;
            border-radius: 25px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card reset-card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">🔐 Cambiar Contraseña</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!$validToken): ?>
                        <!-- Token inválido o expirado -->
                        <div class="alert alert-danger border-0 text-center">
                            <h5>❌ <?php echo $tokenExpired ? 'Enlace Expirado' : 'Enlace Inválido'; ?></h5>
                            <p class="mb-0">
                                <?php if ($tokenExpired): ?>
                                    El enlace ha expirado. Los enlaces de recuperación son válidos por 1 hora.
                                <?php else: ?>
                                    El enlace no es válido o ya ha sido utilizado.
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="text-center">
                            <a href="renovar_contrasena.php" class="btn btn-primary">
                                🔄 Solicitar Nuevo Enlace
                            </a>
                        </div>
                        
                    <?php elseif ($success): ?>
                        <!-- Contraseña cambiada exitosamente -->
                        <div class="alert alert-success border-0 text-center">
                            <h5>✅ ¡Contraseña Actualizada!</h5>
                            <p class="mb-0">Tu contraseña ha sido cambiada exitosamente. Ya puedes iniciar sesión.</p>
                        </div>
                        <div class="text-center">
                            <a href="login.php" class="btn btn-success">
                                🚀 Ir al Login
                            </a>
                        </div>
                        
                    <?php else: ?>
                        <!-- Formulario para cambiar contraseña -->
                        <div class="alert alert-info border-0 text-center">
                            <small>📄 Documento: <strong><?php echo htmlspecialchars($documento); ?></strong></small>
                        </div>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger border-0">
                                <h6>⚠️ Errores:</h6>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" id="passwordForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            
                            <div class="mb-3">
                                <label for="new_password" class="form-label">🔑 Nueva Contraseña</label>
                                <input id="new_password" type="password" class="form-control" 
                                       name="new_password" required minlength="8" maxlength="100"
                                       placeholder="Mínimo 8 caracteres">
                                <div id="password-strength" class="password-strength"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">🔒 Confirmar Contraseña</label>
                                <input id="confirm_password" type="password" class="form-control" 
                                       name="confirm_password" required minlength="8" maxlength="100"
                                       placeholder="Repite la contraseña">
                                <div id="password-match" class="password-strength"></div>
                            </div>
                            
                            <div class="alert alert-light border-0 small">
                                <strong>Requisitos de contraseña:</strong>
                                <ul class="mb-0 mt-1">
                                    <li>Mínimo 8 caracteres</li>
                                    <li>Al menos una mayúscula (A-Z)</li>
                                    <li>Al menos una minúscula (a-z)</li>
                                    <li>Al menos un número (0-9)</li>
                                    <li>Al menos un carácter especial (!@#$%^&*)</li>
                                </ul>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                                🔄 Cambiar Contraseña
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="login.php" class="text-decoration-none">
                                ← Volver al Login
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordStrengthDiv = document.getElementById('password-strength');
    const passwordMatchDiv = document.getElementById('password-match');
    const submitBtn = document.getElementById('submitBtn');
    
    // Función para evaluar la fortaleza de la contraseña
    function checkPasswordStrength(password) {
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength++;
        else feedback.push('Mínimo 8 caracteres');
        
        if (/[A-Z]/.test(password)) strength++;
        else feedback.push('Una mayúscula');
        
        if (/[a-z]/.test(password)) strength++;
        else feedback.push('Una minúscula');
        
        if (/[0-9]/.test(password)) strength++;
        else feedback.push('Un número');
        
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        else feedback.push('Un carácter especial');
        
        return { strength, feedback };
    }
    
    // Evaluar contraseña en tiempo real
    if (newPasswordInput) {
        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            const result = checkPasswordStrength(password);
            
            let strengthText = '';
            let strengthClass = '';
            
            if (password.length === 0) {
                strengthText = '';
            } else if (result.strength <= 2) {
                strengthText = '❌ Débil - Faltan: ' + result.feedback.join(', ');
                strengthClass = 'strength-weak';
            } else if (result.strength <= 4) {
                strengthText = '⚠️ Media - Faltan: ' + result.feedback.join(', ');
                strengthClass = 'strength-medium';
            } else {
                strengthText = '✅ Fuerte';
                strengthClass = 'strength-strong';
            }
            
            passwordStrengthDiv.textContent = strengthText;
            passwordStrengthDiv.className = 'password-strength ' + strengthClass;
        });
    }
    
    // Verificar coincidencia de contraseñas
    function checkPasswordMatch() {
        const password = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (confirmPassword.length === 0) {
            passwordMatchDiv.textContent = '';
            passwordMatchDiv.className = 'password-strength';
        } else if (password === confirmPassword) {
            passwordMatchDiv.textContent = '✅ Las contraseñas coinciden';
            passwordMatchDiv.className = 'password-strength strength-strong';
        } else {
            passwordMatchDiv.textContent = '❌ Las contraseñas no coinciden';
            passwordMatchDiv.className = 'password-strength strength-weak';
        }
    }
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        newPasswordInput.addEventListener('input', checkPasswordMatch);
    }
    
    // Deshabilitar botón durante el envío
    if (submitBtn) {
        document.getElementById('passwordForm').addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Cambiando...';
        });
    }
});
</script>
</body>
</html>