<?php
require 'config/conexion.php';
requerir_login();

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // El usuario (llave primaria) se toma de la sesión, nunca del formulario,
    // por lo que no puede modificarse.
    if (($_POST['accion'] ?? '') === 'datos') {
        $nombre   = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '' || $apellido === '' || $email === '') $errores[] = t('campos_obligatorios');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = t('email_invalido');

        if (!$errores) {
            sp_ejecutar($con, "CALL sp_actualizar_perfil(?, ?, ?, ?, ?)", "sssss",
                [$_SESSION['usuario'], $nombre, $apellido, $email, $telefono]);
            $_SESSION['nombre'] = $nombre;
            flash('exito', t('perfil_ok'));
            header("Location: perfil.php");
            exit;
        }
    } elseif (($_POST['accion'] ?? '') === 'password') {
        $actual = sp_consultar($con, "CALL sp_obtener_usuario(?)", "s", [$_SESSION['usuario']])[0];
        if (!password_verify($_POST['password_actual'] ?? '', $actual['password'])) {
            $errores[] = t('password_actual_error');
        } elseif (strlen($_POST['password_nueva'] ?? '') < 6) {
            $errores[] = t('password_corta');
        } elseif ($_POST['password_nueva'] !== ($_POST['password2'] ?? '')) {
            $errores[] = t('password_no_coincide');
        } else {
            sp_ejecutar($con, "CALL sp_cambiar_password(?, ?)", "ss",
                [$_SESSION['usuario'], password_hash($_POST['password_nueva'], PASSWORD_DEFAULT)]);
            flash('exito', t('password_ok'));
            header("Location: perfil.php");
            exit;
        }
    }
}

$u = sp_consultar($con, "CALL sp_obtener_usuario(?)", "s", [$_SESSION['usuario']])[0];

$pagina_actual = 'perfil';
$titulo_pagina = t('perfil_titulo');
require 'includes/header.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>👤 <?= t('perfil_titulo') ?></h1>
        <p class="texto-suave"><?= t('perfil_sub') ?></p>
    </div>
</div>

<?php foreach ($errores as $err): ?>
    <div class="alerta alerta-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="dos-columnas">
    <section class="tarjeta">
        <div class="perfil-cabecera">
            <span class="avatar avatar-grande"><?= e(strtoupper(substr($u['usuario'], 0, 1))) ?></span>
            <div>
                <h2><?= e($u['nombre'] . ' ' . $u['apellido']) ?></h2>
                <span class="etiqueta"><?= t('rol_' . $u['rol']) ?></span>
                <small class="texto-suave"> · <?= t('fecha_registro') ?>: <?= date('d/m/Y', strtotime($u['fecha_registro'])) ?></small>
            </div>
        </div>
        <form method="post" class="formulario">
            <input type="hidden" name="accion" value="datos">
            <label><?= t('usuario') ?>
                <input type="text" value="<?= e($u['usuario']) ?>" disabled>
                <small class="texto-suave">🔒 <?= t('usuario_no_editable') ?></small>
            </label>
            <div class="fila-2">
                <label><?= t('nombre') ?> *<input type="text" name="nombre" value="<?= e($u['nombre']) ?>" maxlength="50" required></label>
                <label><?= t('apellido') ?> *<input type="text" name="apellido" value="<?= e($u['apellido']) ?>" maxlength="50" required></label>
            </div>
            <label><?= t('email') ?> *<input type="email" name="email" value="<?= e($u['email']) ?>" maxlength="100" required></label>
            <label><?= t('telefono') ?><input type="tel" name="telefono" value="<?= e($u['telefono']) ?>" maxlength="20"></label>
            <button type="submit" class="btn btn-primario"><?= t('actualizar_datos') ?></button>
        </form>
    </section>

    <section class="tarjeta">
        <h2>🔑 <?= t('cambiar_password') ?></h2>
        <form method="post" class="formulario">
            <input type="hidden" name="accion" value="password">
            <label><?= t('password_actual') ?><input type="password" name="password_actual" required></label>
            <label><?= t('password_nueva') ?><input type="password" name="password_nueva" minlength="6" required></label>
            <label><?= t('confirmar_password') ?><input type="password" name="password2" minlength="6" required></label>
            <button type="submit" class="btn btn-primario"><?= t('cambiar_password') ?></button>
        </form>
    </section>
</div>
<?php require 'includes/footer.php'; ?>
