<?php
require 'config/conexion.php';

// Si ya inició sesión, va directo al inicio
if (isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}

$error = "";
// Si el usuario marcó "Recordar usuario", su nombre viene guardado en una cookie
$usuario = $_COOKIE['recordar_usuario'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    // Busca al usuario mediante el procedimiento almacenado
    $filas = sp_consultar($con, "CALL sp_obtener_usuario(?)", "s", [$usuario]);

    if (count($filas) === 1 && password_verify($password, $filas[0]['password'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $filas[0]['usuario'];
        $_SESSION['nombre']  = $filas[0]['nombre'];
        $_SESSION['rol']     = $filas[0]['rol'];

        // Cookie "Recordar usuario": dura 30 días. Si no se marca, se borra.
        if (isset($_POST['recordar'])) {
            setcookie('recordar_usuario', $filas[0]['usuario'], time() + 60 * 60 * 24 * 30, '/');
        } else {
            setcookie('recordar_usuario', '', time() - 3600, '/');
        }
        header("Location: inicio.php");
        exit;
    }
    $error = t('login_error');
}

$titulo_pagina = t('login_titulo');
$contenido_formulario = function () use ($error, $usuario) { ?>
    <h2><?= t('login_titulo') ?></h2>
    <p class="texto-suave"><?= t('login_sub') ?></p>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alerta alerta-<?= e($_SESSION['flash']['tipo']) ?>"><?= e($_SESSION['flash']['mensaje']) ?></div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    <?php if ($error): ?><div class="alerta alerta-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" class="formulario">
        <label><?= t('usuario') ?>
            <input type="text" name="usuario" value="<?= e($usuario) ?>" required <?= $usuario === '' ? 'autofocus' : '' ?>>
        </label>
        <label><?= t('password') ?>
            <input type="password" name="password" required>
        </label>
        <label class="recordar">
            <input type="checkbox" name="recordar" <?= isset($_COOKIE['recordar_usuario']) ? 'checked' : '' ?>>
            <?= t('recordar_usuario') ?>
        </label>
        <button type="submit" class="btn btn-primario btn-bloque"><?= t('entrar') ?></button>
    </form>
    <p class="auth-enlace"><?= t('no_cuenta') ?> <a href="registro.php"><?= t('registrate') ?></a></p>
<?php };

require 'includes/auth_layout.php';
