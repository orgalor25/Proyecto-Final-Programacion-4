<?php
require 'config/conexion.php';
requerir_login();

// ---------- Acciones (guardar / eliminar) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') === 'eliminar') {
        sp_ejecutar($con, "CALL sp_eliminar_animal(?)", "i", [(int)$_POST['id']]);
        flash('exito', t('eliminado_ok'));
    } else {
        $fecha  = ($_POST['fecha_nacimiento'] ?? '') !== '' ? $_POST['fecha_nacimiento'] : null;
        $sexo   = in_array($_POST['sexo'], ['M', 'H']) ? $_POST['sexo'] : 'M';
        $estado = in_array($_POST['estado_salud'], ['sano', 'observacion', 'tratamiento']) ? $_POST['estado_salud'] : 'sano';
        sp_ejecutar($con, "CALL sp_guardar_animal(?, ?, ?, ?, ?, ?, ?, ?)", "isssssii", [
            (int)$_POST['id'], trim($_POST['nombre']), trim($_POST['especie']), $sexo,
            $fecha, $estado, (int)$_POST['id_habitat'], (int)$_POST['id_cuidador']
        ]);
        flash('exito', t('guardado_ok'));
    }
    header("Location: animales.php");
    exit;
}

// ---------- Datos ----------
$animales   = sp_consultar($con, "CALL sp_listar_animales()");
$habitats   = sp_consultar($con, "CALL sp_listar_habitats()");
$cuidadores = sp_consultar($con, "CALL sp_listar_cuidadores()");

// ¿Se está creando o editando un registro?
$editando = null;
if (isset($_GET['editar'])) {
    foreach ($animales as $a) {
        if ($a['id_animal'] == $_GET['editar']) $editando = $a;
    }
}
$mostrar_form = $editando || isset($_GET['nuevo']);
$f = $editando ?? ['id_animal' => 0, 'nombre' => '', 'especie' => '', 'sexo' => 'M', 'fecha_nacimiento' => '',
                   'estado_salud' => 'sano', 'id_habitat' => 0, 'id_cuidador' => 0];

function edad($fecha) {
    return $fecha ? (new DateTime($fecha))->diff(new DateTime())->y . ' ' . t('anios') : '—';
}

$pagina_actual = 'animales';
$titulo_pagina = t('animales_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>🦁 <?= t('animales_titulo') ?></h1>
        <p class="texto-suave"><?= t('animales_sub') ?></p>
    </div>
    <a href="animales.php?nuevo=1" class="btn btn-primario">+ <?= t('nuevo_animal') ?></a>
</div>

<?php if ($mostrar_form): ?>
<section class="tarjeta">
    <h2><?= $editando ? t('editar_animal') : t('nuevo_animal') ?></h2>
    <form method="post" class="formulario rejilla">
        <input type="hidden" name="id" value="<?= $f['id_animal'] ?>">
        <label><?= t('nombre') ?> *<input type="text" name="nombre" value="<?= e($f['nombre']) ?>" maxlength="50" required></label>
        <label><?= t('especie') ?> *<input type="text" name="especie" value="<?= e($f['especie']) ?>" maxlength="80" required></label>
        <label><?= t('sexo') ?>
            <select name="sexo">
                <?php foreach (['M', 'H'] as $s): ?>
                    <option value="<?= $s ?>" <?= $f['sexo'] === $s ? 'selected' : '' ?>><?= t('sexo_' . $s) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><?= t('fecha_nacimiento') ?><input type="date" name="fecha_nacimiento" value="<?= e($f['fecha_nacimiento']) ?>"></label>
        <label><?= t('estado_salud') ?>
            <select name="estado_salud">
                <?php foreach (['sano', 'observacion', 'tratamiento'] as $s): ?>
                    <option value="<?= $s ?>" <?= $f['estado_salud'] === $s ? 'selected' : '' ?>><?= t('estado_' . $s) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><?= t('habitat') ?>
            <select name="id_habitat">
                <option value="0"><?= t('ninguno') ?></option>
                <?php foreach ($habitats as $h): ?>
                    <option value="<?= $h['id_habitat'] ?>" <?= $f['id_habitat'] == $h['id_habitat'] ? 'selected' : '' ?>><?= e($h['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><?= t('cuidador') ?>
            <select name="id_cuidador">
                <option value="0"><?= t('ninguno') ?></option>
                <?php foreach ($cuidadores as $c): ?>
                    <option value="<?= $c['id_cuidador'] ?>" <?= $f['id_cuidador'] == $c['id_cuidador'] ? 'selected' : '' ?>><?= e($c['nombre'] . ' ' . $c['apellido']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="botones">
            <button type="submit" class="btn btn-primario"><?= t('guardar') ?></button>
            <a href="animales.php" class="btn btn-claro"><?= t('cancelar') ?></a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="tarjeta">
    <input type="search" class="buscador" placeholder="<?= t('buscar') ?>" data-filtro="tabla-animales">
    <div class="tabla-contenedor">
    <table id="tabla-animales">
        <thead><tr>
            <th><?= t('nombre') ?></th><th><?= t('especie') ?></th><th><?= t('sexo') ?></th><th><?= t('edad') ?></th>
            <th><?= t('estado_salud') ?></th><th><?= t('habitat') ?></th><th><?= t('cuidador') ?></th><th><?= t('acciones') ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($animales as $a): ?>
            <tr>
                <td><strong><?= e($a['nombre']) ?></strong></td>
                <td><?= e($a['especie']) ?></td>
                <td><?= t('sexo_' . $a['sexo']) ?></td>
                <td><?= edad($a['fecha_nacimiento']) ?></td>
                <td><span class="etiqueta etiqueta-<?= $a['estado_salud'] ?>"><?= t('estado_' . $a['estado_salud']) ?></span></td>
                <td><?= e($a['habitat'] ?? '—') ?></td>
                <td><?= e($a['cuidador'] ?? '—') ?></td>
                <td class="acciones">
                    <a href="animales.php?editar=<?= $a['id_animal'] ?>" class="btn btn-sm btn-claro"><?= t('editar') ?></a>
                    <form method="post" data-confirmar="<?= t('confirmar_eliminar') ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $a['id_animal'] ?>">
                        <button class="btn btn-sm btn-peligro"><?= t('eliminar') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$animales): ?><tr><td colspan="8" class="vacio"><?= t('sin_registros') ?></td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
