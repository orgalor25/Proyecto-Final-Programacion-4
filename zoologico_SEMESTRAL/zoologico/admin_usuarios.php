<?php
require 'config/conexion.php';
requerir_login();

// Solo el administrador puede entrar a esta sección
if (!es_admin()) {
    flash('error', t('acceso_denegado'));
    header("Location: inicio.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $usuario = $_POST['usuario'] ?? '';
    // El procedimiento no elimina cuentas con rol admin
    $afectadas = sp_ejecutar($con, "CALL sp_eliminar_usuario(?)", "s", [$usuario]);
    if ($afectadas > 0) {
        flash('exito', t('usuario_eliminado'));
    } else {
        flash('error', t('no_eliminar_admin'));
    }
    header("Location: admin_usuarios.php");
    exit;
}

$usuarios = sp_consultar($con, "CALL sp_listar_usuarios()");

$pagina_actual = 'admin';
$titulo_pagina = t('admin_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>🛡️ <?= t('admin_titulo') ?></h1>
        <p class="texto-suave"><?= t('admin_sub') ?></p>
    </div>
    <div class="contador"><strong><?= count($usuarios) ?></strong> <?= t('total_usuarios') ?></div>
</div>

<section class="tarjeta">
    <input type="search" class="buscador" placeholder="<?= t('buscar') ?>" data-filtro="tabla-usuarios">
    <div class="tabla-contenedor">
    <table id="tabla-usuarios">
        <thead><tr>
            <th><?= t('usuario') ?></th><th><?= t('nombre') ?></th><th><?= t('email') ?></th><th><?= t('telefono') ?></th>
            <th><?= t('rol') ?></th><th><?= t('fecha_registro') ?></th><th><?= t('acciones') ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><strong><?= e($u['usuario']) ?></strong></td>
                <td><?= e($u['nombre'] . ' ' . $u['apellido']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['telefono'] ?: '—') ?></td>
                <td><span class="etiqueta etiqueta-rol-<?= $u['rol'] ?>"><?= t('rol_' . $u['rol']) ?></span></td>
                <td><?= date('d/m/Y H:i', strtotime($u['fecha_registro'])) ?></td>
                <td class="acciones">
                    <?php if ($u['rol'] !== 'admin'): ?>
                    <form method="post" data-confirmar="<?= t('confirmar_eliminar_usuario') ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="usuario" value="<?= e($u['usuario']) ?>">
                        <button class="btn btn-sm btn-peligro"><?= t('eliminar') ?></button>
                    </form>
                    <?php else: ?>—<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
