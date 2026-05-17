<?php
function mostrarMensajes() {
    $output = '';
    if (isset($_SESSION['success'])) {
        $output = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    ' . htmlspecialchars($_SESSION['success']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                   </div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        $output = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    ' . htmlspecialchars($_SESSION['error']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                   </div>';
        unset($_SESSION['error']);
    }
    return $output;
}

function validarCorreo($correo) {
    return filter_var($correo, FILTER_VALIDATE_EMAIL);
}

function validarCedula($cedula) {
    // Validación básica para cédula ecuatoriana (10 dígitos)
    return preg_match('/^\d{10}$/', $cedula);
}

function sanitizarInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>