<?php
// Plantilla para las páginas públicas (login y registro).
// Recibe $titulo_pagina y $contenido_formulario (función que imprime el formulario).
?>
<!DOCTYPE html>
<html lang="<?= e($_SESSION['idioma']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina) ?> | <?= t('app_nombre') ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="auth">
    <div class="auth-idioma idioma">
        <a href="cambiar_idioma.php?lang=es" class="<?= $_SESSION['idioma'] === 'es' ? 'activo' : '' ?>">ES</a>
        <a href="cambiar_idioma.php?lang=en" class="<?= $_SESSION['idioma'] === 'en' ? 'activo' : '' ?>">EN</a>
    </div>
    <div class="auth-caja">
        <div class="auth-cabecera">
            <span class="logo-icono">🦒</span>
            <span class="logo-nombre"><?= t('app_nombre') ?></span>
            <span class="logo-lema"><?= t('app_lema') ?></span>
        </div>
        <div class="auth-cuerpo">
            <?php $contenido_formulario(); ?>
        </div>
    </div>
</body>
</html>
