<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Si el usuario ya está autenticado, mostrar página principal con su información
// Si no, mostrar página de bienvenida con opciones de login/registro
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Sistema de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>
    <?php if (estaAutenticado()): ?>
        <!-- Navbar para usuarios autenticados -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-user-circle me-2"></i>Sistema de Usuarios
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-home me-1"></i>Inicio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="perfil.php">
                                <i class="fas fa-user me-1"></i>Mi Perfil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cambiar_password.php">
                                <i class="fas fa-key me-1"></i>Cambiar Contraseña
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Contenido para usuarios autenticados -->
        <div class="container mt-5">
            <?php echo mostrarMensajes(); ?>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-gradient-primary text-white text-center py-4 rounded-top-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-smile-wink fa-4x mb-3"></i>
                            <h2 class="h3 mb-0">¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h2>
                            <p class="mb-0 mt-2">Has iniciado sesión correctamente</p>
                        </div>
                        <div class="card-body p-5">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <i class="fas fa-user-circle fa-3x text-primary mb-3"></i>
                                            <h5 class="card-title">Mi Perfil</h5>
                                            <p class="card-text text-muted">Visualiza y actualiza tus datos personales</p>
                                            <a href="perfil.php" class="btn btn-outline-primary btn-sm">
                                                Ir a Mi Perfil <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <i class="fas fa-key fa-3x text-warning mb-3"></i>
                                            <h5 class="card-title">Seguridad</h5>
                                            <p class="card-text text-muted">Cambia tu contraseña de forma segura</p>
                                            <a href="cambiar_password.php" class="btn btn-outline-warning btn-sm">
                                                Cambiar Contraseña <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Información de tu cuenta:</strong><br>
                                        <small>
                                            📧 Correo: <?php echo htmlspecialchars($_SESSION['usuario_correo']); ?><br>
                                            🆔 ID de usuario: <?php echo $_SESSION['usuario_id']; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Página de bienvenida para usuarios NO autenticados -->
        <div class="container">
            <div class="row justify-content-center min-vh-100 align-items-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-gradient-primary text-white text-center py-5 rounded-top-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-users fa-4x mb-3"></i>
                            <h1 class="h2 mb-0">Sistema de Usuarios</h1>
                            <p class="mb-0 mt-2">Autenticación y gestión de perfiles</p>
                        </div>
                        <div class="card-body p-5">
                            <?php echo mostrarMensajes(); ?>
                            
                            <div class="text-center mb-4">
                                <h4>Bienvenido</h4>
                                <p class="text-muted">Accede a tu cuenta o regístrate para comenzar</p>
                            </div>
                            
                            <div class="d-grid gap-3">
                                <a href="login.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                                </a>
                                <a href="registro.php" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Registrarse
                                </a>
                            </div>
                            
                            <hr class="my-4">
                            
                            <div class="row text-center">
                                <div class="col-12">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1"></i>
                                        Sistema seguro con hash de contraseñas
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>