<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaAutenticado() {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_nombre']);
}

function requerirAuth() {
    if (!estaAutenticado()) {
        $_SESSION['error'] = 'Debes iniciar sesión para acceder a esta página';
        header('Location: login.php');
        exit();
    }
}

function requerirNoAuth() {
    if (estaAutenticado()) {
        header('Location: perfil.php');
        exit();
    }
}

function obtenerUsuarioActual($pdo) {
    if (estaAutenticado()) {
        $stmt = $pdo->prepare("SELECT id, cedula, nombre, correo, fecha_registro, ultimo_acceso FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        return $stmt->fetch();
    }
    return null;
}

function actualizarUltimoAcceso($pdo, $usuario_id) {
    $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
    $stmt->execute([$usuario_id]);
}
?>