<?php
require 'config/conexion.php';
requerir_login();

$tipos = ['selva', 'sabana', 'acuatico', 'desierto', 'polar', 'montana'];
$iconos = ['selva' => '🌴', 'sabana' => '🦒', 'acuatico' => '🐬', 'desierto' => '🐪', 'polar' => '🐧', 'montana' => '🏔️'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') === 'eliminar') {
        sp_ejecutar($con, "CALL sp_eliminar_habitat(?)", "i", [(int)$_POST['id']]);
        flash('exito', t('eliminado_ok'));
    } else {
        $tipo = in_array($_POST['tipo'], $tipos) ? $_POST['tipo'] : 'selva';
        sp_ejecutar($con, "CALL sp_guardar_habitat(?, ?, ?, ?, ?)", "issis", [
            (int)$_POST['id'], trim($_POST['nombre']), $tipo, max(1, (int)$_POST['capacidad']), trim($_POST['descripcion'])
        ]);
        flash('exito', t('guardado_ok'));
    }
    header("Location: habitats.php");
    exit;
}

$habitats = sp_consultar($con, "CALL sp_listar_habitats()");

$editando = null;
if (isset($_GET['editar'])) {
    foreach ($habitats as $h) {
        if ($h['id_habitat'] == $_GET['editar']) $editando = $h;
    }
}
$mostrar_form = $editando || isset($_GET['nuevo']);
$f = $editando ?? ['id_habitat' => 0, 'nombre' => '', 'tipo' => 'selva', 'capacidad' => 10, 'descripcion' => ''];

$pagina_actual = 'habitats';
$titulo_pagina = t('habitats_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>🌳 <?= t('habitats_titulo') ?></h1>
        <p class="texto-suave"><?= t('habitats_sub') ?></p>
    </div>
    <a href="habitats.php?nuevo=1" class="btn btn-primario">+ <?= t('nuevo_habitat') ?></a>
</div>

<?php if ($mostrar_form): ?>
<section class="tarjeta">
    <h2><?= $editando ? t('editar_habitat') : t('nuevo_habitat') ?></h2>
    <form method="post" class="formulario rejilla">
        <input type="hidden" name="id" value="<?= $f['id_habitat'] ?>">
        <label><?= t('nombre') ?> *<input type="text" name="nombre" value="<?= e($f['nombre']) ?>" maxlength="60" required></label>
        <label><?= t('tipo') ?>
            <select name="tipo">
                <?php foreach ($tipos as $tp): ?>
                    <option value="<?= $tp ?>" <?= $f['tipo'] === $tp ? 'selected' : '' ?>><?= t('tipo_' . $tp) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><?= t('capacidad') ?> *<input type="number" name="capacidad" min="1" value="<?= (int)$f['capacidad'] ?>" required></label>
        <label class="ancho-completo"><?= t('descripcion') ?><textarea name="descripcion" maxlength="255" rows="2"><?= e($f['descripcion']) ?></textarea></label>
        <div class="botones">
            <button type="submit" class="btn btn-primario"><?= t('guardar') ?></button>
            <a href="habitats.php" class="btn btn-claro"><?= t('cancelar') ?></a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="grid-tarjetas">
    <?php foreach ($habitats as $h):
        $pct = min(100, round($h['ocupacion'] / max(1, $h['capacidad']) * 100)); ?>
        <article class="tarjeta habitat habitat-<?= $h['tipo'] ?>">
            <div class="habitat-cabecera">
                <span class="habitat-icono"><?= $iconos[$h['tipo']] ?></span>
                <div>
                    <h3><?= e($h['nombre']) ?></h3>
                    <span class="etiqueta"><?= t('tipo_' . $h['tipo']) ?></span>
                </div>
            </div>
            <p><?= e($h['descripcion']) ?></p>
            <div class="barra-texto"><span><?= t('ocupacion') ?></span><span><?= $h['ocupacion'] ?> / <?= $h['capacidad'] ?></span></div>
            <div class="barra"><div style="width: <?= $pct ?>%"></div></div>
            <div class="acciones">
                <a href="habitats.php?editar=<?= $h['id_habitat'] ?>" class="btn btn-sm btn-claro"><?= t('editar') ?></a>
                <form method="post" data-confirmar="<?= t('confirmar_eliminar') ?>">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id" value="<?= $h['id_habitat'] ?>">
                    <button class="btn btn-sm btn-peligro"><?= t('eliminar') ?></button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$habitats): ?><p class="vacio"><?= t('sin_registros') ?></p><?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
