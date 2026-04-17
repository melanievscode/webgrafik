<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Grafik Universo';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Estudio creativo Grafik Universo: diseño, sublimación, desarrollo y branding.">
    <meta name="keywords" content="grafik universo, diseño, sublimación, branding, web">
    <meta name="author" content="Grafik Universo">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="/assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top border-bottom border-secondary-subtle">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/index.php">🚀 Grafik Universo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="menu" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="/index.php#inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/index.php#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="/index.php#proyectos">Proyectos</a></li>
                <li class="nav-item"><a class="nav-link" href="/index.php#contacto">Contacto</a></li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item"><a class="nav-link" href="/pages/dashboard.php">Mi panel</a></li>
                    <?php if (is_admin()): ?><li class="nav-item"><a class="nav-link" href="/admin/index.php">Admin</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="/pages/logout.php">Salir</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/pages/login.php">Ingresar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="pt-5">
