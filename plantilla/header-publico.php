<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piñatas-Mel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/estilos/styles.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #D4005B;">
    <div class="container-fluid px-4">

        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>/index.php">
            <img src="<?= BASE_URL ?>/imagenes/logo.png" alt="Logo" width="40" class="me-2">
            <span class="fs-6 fst-italic">Donde la diversión comienza a palazos.</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublico">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end text-center" id="navbarPublico">
            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/Usuario/nosotros.php">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/Usuario/contactos.php">Contáctanos</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/Usuario/catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/Usuario/personalizado.php">Personalización</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/Usuario/distribuidor.php">Distribuidores</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="<?= BASE_URL ?>/paginas/admin/login.php">Iniciar sesión</a></li>

                <li class="nav-item ms-lg-3">
                    <a class="nav-link text-white fs-4" href="<?= BASE_URL ?>/paginas/Usuario/carrito.php" aria-label="Ver carrito de compras">
                        <i class="bi bi-cart3"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="container-fluid p-0 flex-grow-1">