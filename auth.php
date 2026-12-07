<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaLogueado(): bool
{
    return isset($_SESSION['admin_id']);
}

function adminActual(): ?array
{
    if (!estaLogueado()) {
        return null;
    }
    return [
        'id' => $_SESSION['admin_id'],
        'usuario' => $_SESSION['admin_usuario'] ?? '',
        'nombre' => $_SESSION['admin_nombre'] ?? '',
    ];
}


function requiereLogin(): void
{
    if (!estaLogueado()) {
        header('Location: ' . BASE_URL . '/paginas/admin/login.php');
        exit;
    }
}

function redirigirSiLogueado(): void
{
    if (estaLogueado()) {
        header('Location: ' . BASE_URL . '/paginas/admin/pedidos.php');
        exit;
    }
}