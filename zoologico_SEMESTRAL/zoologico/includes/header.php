<?php
// Encabezado común: barra superior, header con menú (nav) y banner de la página.
// Antes de incluirlo, cada página define $pagina_actual y $titulo_pagina.
$menu = [
    'inicio'       => ['inicio.php',       t('menu_inicio')],
    'animales'     => ['animales.php',     t('menu_animales')],
    'habitats'     => ['habitats.php',     t('menu_habitats')],
    'cuidadores'   => ['cuidadores.php',   t('menu_cuidadores')],
    'alimentacion' => ['alimentacion.php', t('menu_alimentacion')],
    'perfil'       => ['perfil.php',       t('menu_perfil')],
];
// Menú adicional solo para el administrador
if (es_admin()) {
    $menu['admin'] = ['admin_usuarios.php', t('menu_admin')];
}
?>
<!DOCTYPE html>
<html lang="<?= e($_SESSION['idioma']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina) ?> | <?= t('app_nombre') ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="container">

    <header>
        <div class="header-contenido">
            <a href="inicio.php" class="logo">
                <span class="logo-icono">🦒</span>
                <span>
                    <span class="logo-nombre"><?= t('app_nombre') ?></span>
                    <span class="logo-lema"><?= t('app_lema') ?></span>
                </span>
            </a>
            <!-- Usuario conectado, idioma y cerrar sesión -->
            <div class="header-usuario">
                <span class="chip-usuario">👤 <?= t('conectado_como') ?>: <strong><?= e($_SESSION['usuario']) ?></strong></span>
                <span class="idioma">
                    <a href="cambiar_idioma.php?lang=es" class="<?= $_SESSION['idioma'] === 'es' ? 'activo' : '' ?>">ES</a>
                    <a href="cambiar_idioma.php?lang=en" class="<?= $_SESSION['idioma'] === 'en' ? 'activo' : '' ?>">EN</a>
                </span>
                <a href="logout.php" class="btn-salir"><?= t('cerrar_sesion') ?></a>
            </div>
        </div>
        <nav>
            <?php foreach ($menu as $clave => [$url, $texto]): ?>
                <a href="<?= $url ?>" class="<?= $pagina_actual === $clave ? 'activo' : '' ?>"><?= e($texto) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <!-- Banner con el título de la página.
         Usa la foto img/banner_<sección>.jpg; si no existe, usa img/banner.jpg -->
    <div class="banner" style="background-image:
        linear-gradient(90deg, rgba(20, 83, 45, 0.92) 0%, rgba(20, 83, 45, 0.55) 45%, rgba(20, 83, 45, 0.1) 100%),
        url('img/banner_<?= $pagina_actual ?>.jpg'), url('img/banner.jpg'),
        linear-gradient(120deg, #1f7a45, #5c7a3a);">
        <div class="banner-texto">
            <span class="banner-sub"><?= t('app_nombre') ?></span>
            <h1><?= e($titulo_pagina) ?></h1>
        </div>
    </div>

    <main>
        <section>
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alerta alerta-<?= e($_SESSION['flash']['tipo']) ?>"><?= e($_SESSION['flash']['mensaje']) ?></div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
