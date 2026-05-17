<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requerirAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nueva = $_POST['password_nueva'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';
    
    if (empty($password_actual) || empty($password_nueva) || empty($confirmar_password)) {
        $_SESSION['error'] = 'Todos los campos son obligatorios';
    } elseif (strlen($password_nueva) < 6) {
        $_SESSION['error'] = 'La nueva contraseña debe tener al menos 6 caracteres';
    } elseif ($password_nueva !== $confirmar_password) {
        $_SESSION['error'] = 'Las contraseñas nuevas no coinciden';
    } else {
        // Verificar contraseña actual
        $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        $usuario = $stmt->fetch();
        
        if (password_verify($password_actual, $usuario['password'])) {
            // Actualizar con nueva contraseña
            $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->execute([$nuevo_hash, $_SESSION['usuario_id']]);
            
            $_SESSION['success'] = 'Contraseña actualizada exitosamente';
            header('Location: perfil.php');
            exit();
        } else {
            $_SESSION['error'] = 'Contraseña actual incorrecta';
        }
    }
    
    header('Location: cambiar_password.php');
    exit();
}

$usuario = obtenerUsuarioActual($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Sistema de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand" href="perfil.php">
                <i class="fas fa-user-circle me-2"></i>Sistema de Usuarios
            </a>
            <div class="ms-auto">
                <span class="text-white me-3">
                    <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($usuario['nombre']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0">
                            <i class="fas fa-key me-2"></i>Cambiar Contraseña
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <?php echo mostrarMensajes(); ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="password_actual" class="form-label">
                                    <i class="fas fa-lock me-1"></i>Contraseña Actual
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_actual" 
                                       name="password_actual" 
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password_nueva" class="form-label">
                                    <i class="fas fa-key me-1"></i>Nueva Contraseña
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_nueva" 
                                       name="password_nueva" 
                                       placeholder="Mínimo 6 caracteres"
                                       required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="confirmar_password" class="form-label">
                                    <i class="fas fa-check-circle me-1"></i>Confirmar Nueva Contraseña
                                </label>
                                <input type="password" 
                                       class="form-control" 
                                       id="confirmar_password" 
                                       name="confirmar_password" 
                                       required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Actualizar Contraseña
                                </button>
                                <a href="perfil.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>