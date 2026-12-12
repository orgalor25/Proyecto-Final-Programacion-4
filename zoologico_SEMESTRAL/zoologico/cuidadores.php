<?php
require 'config/conexion.php';
requerir_login();

$turnos = ['manana', 'tarde', 'noche'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') === 'eliminar') {
        sp_ejecutar($con, "CALL sp_eliminar_cuidador(?)", "i", [(int)$_POST['id']]);
        flash('exito', t('eliminado_ok'));
    } else {
        $turno = in_array($_POST['turno'], $turnos) ? $_POST['turno'] : 'manana';
        sp_ejecutar($con, "CALL sp_guardar_cuidador(?, ?, ?, ?, ?, ?)", "isssss", [
            (int)$_POST['id'], trim($_POST['nombre']), trim($_POST['apellido']),
            trim($_POST['especialidad']), trim($_POST['telefono']), $turno
        ]);
        flash('exito', t('guardado_ok'));
    }
    header("Location: cuidadores.php");
    exit;
}

$cuidadores = sp_consultar($con, "CALL sp_listar_cuidadores()");

$editando = null;
if (isset($_GET['editar'])) {
    foreach ($cuidadores as $c) {
        if ($c['id_cuidador'] == $_GET['editar']) $editando = $c;
    }
}
$mostrar_form = $editando || isset($_GET['nuevo']);
$f = $editando ?? ['id_cuidador' => 0, 'nombre' => '', 'apellido' => '', 'especialidad' => '', 'telefono' => '', 'turno' => 'manana'];

$pagina_actual = 'cuidadores';
$titulo_pagina = t('cuidadores_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>🧑‍🌾 <?= t('cuidadores_titulo') ?></h1>
        <p class="texto-suave"><?= t('cuidadores_sub') ?></p>
    </div>
    <a href="cuidadores.php?nuevo=1" class="btn btn-primario">+ <?= t('nuevo_cuidador') ?></a>
</div>

<?php if ($mostrar_form): ?>
<section class="tarjeta">
    <h2><?= $editando ? t('editar_cuidador') : t('nuevo_cuidador') ?></h2>
    <form method="post" class="formulario rejilla">
        <input type="hidden" name="id" value="<?= $f['id_cuidador'] ?>">
        <label><?= t('nombre') ?> *<input type="text" name="nombre" value="<?= e($f['nombre']) ?>" maxlength="50" required></label>
        <label><?= t('apellido') ?> *<input type="text" name="apellido" value="<?= e($f['apellido']) ?>" maxlength="50" required></label>
        <label><?= t('especialidad') ?> *<input type="text" name="especialidad" value="<?= e($f['especialidad']) ?>" maxlength="80" required></label>
        <label><?= t('telefono') ?><input type="tel" name="telefono" value="<?= e($f['telefono']) ?>" maxlength="20"></label>
        <label><?= t('turno') ?>
            <select name="turno">
                <?php foreach ($turnos as $tu): ?>
                    <option value="<?= $tu ?>" <?= $f['turno'] === $tu ? 'selected' : '' ?>><?= t('turno_' . $tu) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="botones">
            <button type="submit" class="btn btn-primario"><?= t('guardar') ?></button>
            <a href="cuidadores.php" class="btn btn-claro"><?= t('cancelar') ?></a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="tarjeta">
    <input type="search" class="buscador" placeholder="<?= t('buscar') ?>" data-filtro="tabla-cuidadores">
    <div class="tabla-contenedor">
    <table id="tabla-cuidadores">
        <thead><tr>
            <th><?= t('nombre') ?></th><th><?= t('especialidad') ?></th><th><?= t('telefono') ?></th>
            <th><?= t('turno') ?></th><th><?= t('animales_a_cargo') ?></th><th><?= t('acciones') ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($cuidadores as $c): ?>
            <tr>
                <td><strong><?= e($c['nombre'] . ' ' . $c['apellido']) ?></strong></td>
                <td><?= e($c['especialidad']) ?></td>
                <td><?= e($c['telefono'] ?: '—') ?></td>
                <td><span class="etiqueta etiqueta-turno"><?= t('turno_' . $c['turno']) ?></span></td>
                <td><?= $c['animales_a_cargo'] ?></td>
                <td class="acciones">
                    <a href="cuidadores.php?editar=<?= $c['id_cuidador'] ?>" class="btn btn-sm btn-claro"><?= t('editar') ?></a>
                    <form method="post" data-confirmar="<?= t('confirmar_eliminar') ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $c['id_cuidador'] ?>">
                        <button class="btn btn-sm btn-peligro"><?= t('eliminar') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$cuidadores): ?><tr><td colspan="6" class="vacio"><?= t('sin_registros') ?></td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
