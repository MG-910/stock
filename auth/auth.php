<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: /stockim/auth/login.php");
    exit;
}

function requerirRol($roles_permitidos) {
    if (!in_array($_SESSION['rol'], $roles_permitidos)) {
        header("Location: /stockim/dashboard.php?error=acceso_denegado");
        exit;
    }
}
?>