<?php
require 'config/conexion.php';
requerir_login();

$stats   = sp_consultar($con, "CALL sp_estadisticas()")[0];
$comidas = sp_consultar($con, "CALL sp_listar_alimentacion()");

$pagina_actual = 'inicio';
$titulo_pagina = t('menu_inicio');
require 'includes/header.php';
?>
<section class="hero">
    <div>
        <h1><?= t('bienvenida') ?>, <?= e($_SESSION['nombre']) ?> 👋</h1>
        <p><?= t('inicio_texto') ?></p>
    </div>
    <div class="hero-emoji">🐘🦓🦜</div>
</section>

<section class="stats">
    <div class="stat"><span class="stat-icono">🦁</span><strong><?= $stats['animales'] ?></strong><span><?= t('stat_animales') ?></span></div>
    <div class="stat"><span class="stat-icono">🌳</span><strong><?= $stats['habitats'] ?></strong><span><?= t('stat_habitats') ?></span></div>
    <div class="stat"><span class="stat-icono">🧑‍🌾</span><strong><?= $stats['cuidadores'] ?></strong><span><?= t('stat_cuidadores') ?></span></div>
    <div class="stat stat-alerta"><span class="stat-icono">🩺</span><strong><?= $stats['en_cuidado'] ?></strong><span><?= t('stat_cuidado') ?></span></div>
    <div class="stat"><span class="stat-icono">🍖</span><strong><?= number_format($stats['kg_diarios'], 1) ?></strong><span><?= t('stat_kg') ?></span></div>
</section>

<div class="dos-columnas">
    <section class="tarjeta">
        <h2><?= t('accesos_rapidos') ?></h2>
        <div class="accesos">
            <a href="animales.php" class="acceso"><span>🦁</span><div><strong><?= t('menu_animales') ?></strong><small><?= t('acceso_animales') ?></small></div></a>
            <a href="habitats.php" class="acceso"><span>🌳</span><div><strong><?= t('menu_habitats') ?></strong><small><?= t('acceso_habitats') ?></small></div></a>
            <a href="cuidadores.php" class="acceso"><span>🧑‍🌾</span><div><strong><?= t('menu_cuidadores') ?></strong><small><?= t('acceso_cuidadores') ?></small></div></a>
            <a href="alimentacion.php" class="acceso"><span>🍖</span><div><strong><?= t('menu_alimentacion') ?></strong><small><?= t('acceso_alimentacion') ?></small></div></a>
        </div>
    </section>
    <section class="tarjeta">
        <h2><?= t('proximas_comidas') ?></h2>
        <ul class="linea-tiempo">
            <?php foreach (array_slice($comidas, 0, 6) as $c): ?>
                <li><span class="hora"><?= substr($c['hora'], 0, 5) ?></span>
                    <strong><?= e($c['animal']) ?></strong> · <?= e($c['alimento']) ?> (<?= $c['cantidad_kg'] ?> kg)</li>
            <?php endforeach; ?>
            <?php if (!$comidas): ?><li><?= t('sin_registros') ?></li><?php endif; ?>
        </ul>
    </section>
</div>
<?php require 'includes/footer.php'; ?>
