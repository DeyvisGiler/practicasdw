<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requerirAuth();
$usuario = obtenerUsuarioActual($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'actualizar_perfil') {
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        
        if (empty($nombre) || empty($correo)) {
            $_SESSION['error'] = 'Nombre y correo son obligatorios';
        } elseif (!validarCorreo($correo)) {
            $_SESSION['error'] = 'Correo electrónico no válido';
        } else {
            try {
                // Verificar si el correo ya está en uso por otro usuario
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
                $stmt->execute([$correo, $_SESSION['usuario_id']]);
                if ($stmt->fetch()) {
                    $_SESSION['error'] = 'El correo ya está en uso por otro usuario';
                } else {
                    $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
                    $stmt->execute([$nombre, $correo, $_SESSION['usuario_id']]);
                    
                    $_SESSION['usuario_nombre'] = $nombre;
                    $_SESSION['usuario_correo'] = $correo;
                    $_SESSION['success'] = 'Perfil actualizado exitosamente';
                    
                    header('Location: perfil.php');
                    exit();
                }
            } catch(PDOException $e) {
                $_SESSION['error'] = 'Error al actualizar: ' . $e->getMessage();
            }
        }
        
        header('Location: perfil.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Sistema de Usuarios</title>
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
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                        <h4><?php echo htmlspecialchars($usuario['nombre']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($usuario['correo']); ?></p>
                        <hr>
                        <p class="small text-muted mb-0">
                            <i class="fas fa-id-card me-1"></i>Cédula: <?php echo htmlspecialchars($usuario['cedula']); ?>
                        </p>
                        <p class="small text-muted mb-0">
                            <i class="fas fa-calendar-alt me-1"></i>Registro: <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2 text-primary"></i>Actualizar Perfil
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php echo mostrarMensajes(); ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="actualizar_perfil">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre y Apellido</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" 
                                       class="form-control" 
                                       id="correo" 
                                       name="correo" 
                                       value="<?php echo htmlspecialchars($usuario['correo']); ?>"
                                       required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Perfil
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h4 class="mb-0">
                            <i class="fas fa-key me-2 text-primary"></i>Seguridad
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Cambiar Contraseña</h6>
                                <small class="text-muted">Actualiza tu contraseña periódicamente</small>
                            </div>
                            <a href="cambiar_password.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-exchange-alt me-1"></i>Cambiar Contraseña
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>