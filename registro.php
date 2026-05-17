<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requerirNoAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpiar y validar cédula (eliminar cualquier caracter no numérico)
    $cedula = preg_replace('/[^0-9]/', '', trim($_POST['cedula'] ?? ''));
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';
    
    // Validaciones
    if (empty($cedula) || empty($nombre) || empty($correo) || empty($password)) {
        $_SESSION['error'] = 'Todos los campos son obligatorios';
    } elseif (!ctype_digit($cedula)) {
        $_SESSION['error'] = 'La cédula solo debe contener números';
    } elseif (strlen($cedula) !== 10) {
        $_SESSION['error'] = 'La cédula debe tener exactamente 10 dígitos';
    } elseif (!validarCorreo($correo)) {
        $_SESSION['error'] = 'Correo electrónico no válido';
    } elseif (strlen($password) < 6) {
        $_SESSION['error'] = 'La contraseña debe tener al menos 6 caracteres';
    } elseif ($password !== $confirmar_password) {
        $_SESSION['error'] = 'Las contraseñas no coinciden';
    } else {
        try {
            // Verificar si el correo ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'El correo ya está registrado';
            } else {
                // Verificar si la cédula ya existe
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
                $stmt->execute([$cedula]);
                if ($stmt->fetch()) {
                    $_SESSION['error'] = 'La cédula ya está registrada';
                } else {
                    // Crear usuario
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$cedula, $nombre, $correo, $hash]);
                    $_SESSION['success'] = 'Usuario registrado exitosamente. Ahora puedes iniciar sesión.';
                    header('Location: login.php');
                    exit();
                }
            }
        } catch(PDOException $e) {
            $_SESSION['error'] = 'Error al registrar: ' . $e->getMessage();
        }
    }
    
    // Guardar datos del formulario en sesión para mantenerlos
    $_SESSION['form_data'] = ['cedula' => $cedula, 'nombre' => $nombre, 'correo' => $correo];
    header('Location: registro.php');
    exit();
}

// Recuperar datos del formulario si existen
$form_data = $_SESSION['form_data'] ?? ['cedula' => '', 'nombre' => '', 'correo' => ''];
unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <?php echo mostrarMensajes(); ?>
                        
                        <form method="POST" action="" id="registroForm">
                            <div class="mb-3">
                                <label for="cedula" class="form-label">
                                    <i class="fas fa-id-card me-1"></i>Cédula
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="cedula" 
                                       name="cedula" 
                                       value="<?php echo htmlspecialchars($form_data['cedula']); ?>"
                                       placeholder="10 dígitos"
                                       maxlength="10"
                                       inputmode="numeric"
                                       pattern="\d*"
                                       autocomplete="off"
                                       required>
                                <small class="text-muted">Ingrese su número de cédula (solo números, 10 dígitos)</small>
                                <div class="invalid-feedback" id="cedulaFeedback"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="fas fa-user me-1"></i>Nombre y Apellido
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="<?php echo htmlspecialchars($form_data['nombre']); ?>"
                                       placeholder="Deyvis Moreno"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="correo" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Correo Electrónico
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="correo" 
                                       name="correo" 
                                       value="<?php echo htmlspecialchars($form_data['correo']); ?>"
                                       placeholder="usuario@gmail.com"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-1"></i>Contraseña
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Mínimo 6 caracteres"
                                       required>
                                <div class="invalid-feedback" id="passwordFeedback"></div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="confirmar_password" class="form-label">
                                    <i class="fas fa-check-circle me-1"></i>Confirmar Contraseña
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="confirmar_password" 
                                       name="confirmar_password" 
                                       placeholder="Repita su contraseña"
                                       required>
                                <div class="invalid-feedback" id="confirmPasswordFeedback"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3" id="btnRegistro">
                                <i class="fas fa-user-plus me-2"></i>Registrarse
                            </button>
                            
                            <div class="text-center">
                                <a href="login.php" class="text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i>¿Ya tienes cuenta? Inicia sesión
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Validación en tiempo real para la cédula
    const cedulaInput = document.getElementById('cedula');
    const cedulaFeedback = document.getElementById('cedulaFeedback');
    
    cedulaInput.addEventListener('input', function(e) {
        // Permitir solo números
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Limitar a 10 dígitos
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
        
        // Validar longitud
        if (this.value.length > 0 && this.value.length !== 10) {
            this.classList.add('is-invalid');
            cedulaFeedback.textContent = 'La cédula debe tener exactamente 10 dígitos';
        } else if (this.value.length === 10) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            cedulaFeedback.textContent = '';
        } else {
            this.classList.remove('is-invalid');
            this.classList.remove('is-valid');
        }
    });
    
    // Prevenir pegado de caracteres no numéricos
    cedulaInput.addEventListener('paste', function(e) {
        e.preventDefault();
        let pastedText = (e.clipboardData || window.clipboardData).getData('text');
        let numbersOnly = pastedText.replace(/[^0-9]/g, '');
        this.value = numbersOnly.slice(0, 10);
        
        // Disparar evento input para validar
        this.dispatchEvent(new Event('input'));
    });
    
    // Validación de contraseñas
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmar_password');
    const passwordFeedback = document.getElementById('passwordFeedback');
    const confirmPasswordFeedback = document.getElementById('confirmPasswordFeedback');
    
    password.addEventListener('input', function() {
        if (this.value.length > 0 && this.value.length < 6) {
            this.classList.add('is-invalid');
            passwordFeedback.textContent = 'La contraseña debe tener al menos 6 caracteres';
        } else if (this.value.length >= 6) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            passwordFeedback.textContent = '';
        } else {
            this.classList.remove('is-invalid');
            this.classList.remove('is-valid');
        }
        
        // Validar confirmación si ya tiene valor
        if (confirmPassword.value.length > 0) {
            validarConfirmacion();
        }
    });
    
    function validarConfirmacion() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.classList.add('is-invalid');
            confirmPasswordFeedback.textContent = 'Las contraseñas no coinciden';
            return false;
        } else {
            confirmPassword.classList.remove('is-invalid');
            confirmPassword.classList.add('is-valid');
            confirmPasswordFeedback.textContent = '';
            return true;
        }
    }
    
    confirmPassword.addEventListener('input', validarConfirmacion);
    
    // Validación del formulario antes de enviar
    document.getElementById('registroForm').addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validar cédula
        if (cedulaInput.value.length !== 10) {
            cedulaInput.classList.add('is-invalid');
            cedulaFeedback.textContent = 'La cédula debe tener exactamente 10 dígitos';
            isValid = false;
        }
        
        // Validar contraseña
        if (password.value.length < 6) {
            password.classList.add('is-invalid');
            passwordFeedback.textContent = 'La contraseña debe tener al menos 6 caracteres';
            isValid = false;
        }
        
        // Validar confirmación
        if (password.value !== confirmPassword.value) {
            confirmPassword.classList.add('is-invalid');
            confirmPasswordFeedback.textContent = 'Las contraseñas no coinciden';
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
    </script>
</body>
</html>