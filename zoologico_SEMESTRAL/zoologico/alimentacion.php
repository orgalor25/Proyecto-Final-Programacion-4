<?php
require 'config/conexion.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') === 'eliminar') {
        sp_ejecutar($con, "CALL sp_eliminar_alimentacion(?)", "i", [(int)$_POST['id']]);
        flash('exito', t('eliminado_ok'));
    } else {
        sp_ejecutar($con, "CALL sp_guardar_alimentacion(?, ?, ?, ?, ?)", "iisds", [
            (int)$_POST['id'], (int)$_POST['id_animal'], trim($_POST['alimento']),
            max(0, (float)$_POST['cantidad_kg']), $_POST['hora']
        ]);
        flash('exito', t('guardado_ok'));
    }
    header("Location: alimentacion.php");
    exit;
}

$comidas  = sp_consultar($con, "CALL sp_listar_alimentacion()");
$animales = sp_consultar($con, "CALL sp_listar_animales()");
$total    = array_sum(array_column($comidas, 'cantidad_kg'));

$editando = null;
if (isset($_GET['editar'])) {
    foreach ($comidas as $c) {
        if ($c['id_alimentacion'] == $_GET['editar']) $editando = $c;
    }
}
$mostrar_form = $editando || isset($_GET['nuevo']);
$f = $editando ?? ['id_alimentacion' => 0, 'id_animal' => 0, 'alimento' => '', 'cantidad_kg' => '', 'hora' => '08:00'];

$pagina_actual = 'alimentacion';
$titulo_pagina = t('alimentacion_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>🍖 <?= t('alimentacion_titulo') ?></h1>
        <p class="texto-suave"><?= t('alimentacion_sub') ?></p>
    </div>
    <a href="alimentacion.php?nuevo=1" class="btn btn-primario">+ <?= t('nueva_comida') ?></a>
</div>

<?php if ($mostrar_form): ?>
<section class="tarjeta">
    <h2><?= $editando ? t('editar_comida') : t('nueva_comida') ?></h2>
    <form method="post" class="formulario rejilla">
        <input type="hidden" name="id" value="<?= $f['id_alimentacion'] ?>">
        <label><?= t('animal') ?> *
            <select name="id_animal" required>
                <?php foreach ($animales as $a): ?>
                    <option value="<?= $a['id_animal'] ?>" <?= $f['id_animal'] == $a['id_animal'] ? 'selected' : '' ?>><?= e($a['nombre'] . ' (' . $a['especie'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><?= t('alimento') ?> *<input type="text" name="alimento" value="<?= e($f['alimento']) ?>" maxlength="80" required></label>
        <label><?= t('cantidad') ?> *<input type="number" name="cantidad_kg" step="0.01" min="0" value="<?= e($f['cantidad_kg']) ?>" required></label>
        <label><?= t('hora') ?> *<input type="time" name="hora" value="<?= e(substr($f['hora'], 0, 5)) ?>" required></label>
        <div class="botones">
            <button type="submit" class="btn btn-primario"><?= t('guardar') ?></button>
            <a href="alimentacion.php" class="btn btn-claro"><?= t('cancelar') ?></a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="tarjeta">
    <input type="search" class="buscador" placeholder="<?= t('buscar') ?>" data-filtro="tabla-comidas">
    <div class="tabla-contenedor">
    <table id="tabla-comidas">
        <thead><tr>
            <th><?= t('hora') ?></th><th><?= t('animal') ?></th><th><?= t('especie') ?></th>
            <th><?= t('alimento') ?></th><th><?= t('cantidad') ?></th><th><?= t('acciones') ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($comidas as $c): ?>
            <tr>
                <td><span class="hora"><?= substr($c['hora'], 0, 5) ?></span></td>
                <td><strong><?= e($c['animal']) ?></strong></td>
                <td><?= e($c['especie']) ?></td>
                <td><?= e($c['alimento']) ?></td>
                <td><?= $c['cantidad_kg'] ?></td>
                <td class="acciones">
                    <a href="alimentacion.php?editar=<?= $c['id_alimentacion'] ?>" class="btn btn-sm btn-claro"><?= t('editar') ?></a>
                    <form method="post" data-confirmar="<?= t('confirmar_eliminar') ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $c['id_alimentacion'] ?>">
                        <button class="btn btn-sm btn-peligro"><?= t('eliminar') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$comidas): ?><tr><td colspan="6" class="vacio"><?= t('sin_registros') ?></td></tr><?php endif; ?>
        </tbody>
        <tfoot><tr><td colspan="4"><strong><?= t('total_diario') ?></strong></td><td colspan="2"><strong><?= number_format($total, 2) ?> kg</strong></td></tr></tfoot>
    </table>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
