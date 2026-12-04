<?php
require_once __DIR__ . '/funciones.php';
$currentUser = usuario();
$titulo = ($titulo ?? 'Headwear collection') . ' | JANZU';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="JANZU Headwear Collection. Gorras seleccionadas para acompañar tu estilo, todos los días.">
    <meta name="theme-color" content="#151515">
    <meta name="csrf-token" content="<?= e(csrf()) ?>">
    <title><?= e($titulo) ?></title>
    <link rel="icon" href="<?= e(url('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= (int) filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Saltar al contenido</a>
<div class="announcement">Diseño para llevar todos los días <span aria-hidden="true">·</span> Cali, Colombia</div>
<header class="site-header">
    <div class="shell header-inner">
        <a class="wordmark" href="<?= e(url()) ?>" aria-label="JANZU, inicio">
            <span>JANZU</span><small>HEADWEAR COLLECTION</small>
        </a>
        <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="primary-nav" data-menu-toggle>
            <span></span><span></span>
        </button>
        <nav class="primary-nav" id="primary-nav" aria-label="Principal" data-primary-nav>
            <a class="nav-item" href="<?= e(url('tienda.php')) ?>"><?= icono('coleccion') ?><span>Colección</span></a>
            <a class="nav-item" href="<?= e(url('tienda.php?cat=adultos')) ?>"><?= icono('adultos') ?><span>Adultos</span></a>
            <a class="nav-item" href="<?= e(url('tienda.php?cat=jovenes')) ?>"><?= icono('jovenes') ?><span>Jóvenes</span></a>
            <a class="nav-item" href="<?= e(url('tienda.php?cat=ninos')) ?>"><?= icono('ninos') ?><span>Niños</span></a>
            <a class="nav-item" href="<?= e(url('nosotros.php')) ?>"><?= icono('marca') ?><span>La marca</span></a>
        </nav>
        <div class="header-actions">
            <?php if ($currentUser): ?><form class="header-logout" method="post" action="<?= e(url('auth/logout.php')) ?>"><?= csrf_campo() ?><button class="text-button nav-item" type="submit" aria-label="Cerrar sesión" title="Cerrar sesión"><?= icono('salir') ?><span>Cerrar sesión</span></button></form><?php endif; ?>
            <a class="icon-link account-link" href="<?= e(url($currentUser ? 'cliente/index.php' : 'auth/login.php')) ?>" aria-label="<?= $currentUser ? 'Mi cuenta' : 'Iniciar sesión' ?>">
                <?= icono('cuenta') ?>
                <span><?= $currentUser ? 'Mi cuenta' : 'Entrar' ?></span>
            </a>
            <?php if ($currentUser && $currentUser['rol'] === 'admin'): ?><a class="admin-shortcut nav-item" href="<?= e(url('admin/index.php')) ?>" aria-label="Abrir panel de administración" title="Panel de administración"><?= icono('panel') ?><span>Panel</span></a><?php endif; ?>
            <a class="icon-link bag-link" href="<?= e(url('carrito.php')) ?>" aria-label="Abrir bolsa con <?= carrito_cantidad() ?> unidades" data-cart-toggle>
                <?= icono('carrito') ?>
                <span class="bag-label">Bolsa</span><span class="bag-count" data-cart-count><?= carrito_cantidad() ?></span>
            </a>
        </div>
    </div>
</header>
<?php if ($flash = aviso()): ?>
    <div class="shell flash-wrap"><div class="flash <?= e($flash[0]) ?>" role="status" data-flash><?= e($flash[1]) ?></div></div>
<?php endif; ?>
<main id="main">
