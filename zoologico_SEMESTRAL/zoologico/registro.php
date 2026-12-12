<?php
require 'config/conexion.php';

if (isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}

$errores = [];
$datos = ['usuario' => '', 'nombre' => '', 'apellido' => '', 'email' => '', 'telefono' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($datos as $campo => $v) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Validaciones
    if ($datos['usuario'] === '' || $datos['nombre'] === '' || $datos['apellido'] === '' || $datos['email'] === '' || $password === '') {
        $errores[] = t('campos_obligatorios');
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $datos['usuario'])) {
        $errores[] = t('usuario_invalido');
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = t('email_invalido');
    }
    if (strlen($password) < 6) {
        $errores[] = t('password_corta');
    }
    if ($password !== $password2) {
        $errores[] = t('password_no_coincide');
    }
    // Verifica que el usuario (llave primaria) no exista
    if (!$errores && sp_consultar($con, "CALL sp_obtener_usuario(?)", "s", [$datos['usuario']])) {
        $errores[] = t('usuario_existe');
    }

    if (!$errores) {
        // La contraseña se guarda cifrada
        $hash = password_hash($password, PASSWORD_DEFAULT);
        sp_ejecutar($con, "CALL sp_registrar_usuario(?, ?, ?, ?, ?, ?)", "ssssss", [
            $datos['usuario'], $datos['nombre'], $datos['apellido'],
            $datos['email'], $datos['telefono'], $hash
        ]);
        flash('exito', t('registro_ok'));
        header("Location: login.php");
        exit;
    }
}

$titulo_pagina = t('registro_titulo');
$contenido_formulario = function () use ($errores, $datos) { ?>
    <h2><?= t('registro_titulo') ?></h2>
    <p class="texto-suave"><?= t('registro_sub') ?></p>

    <?php foreach ($errores as $err): ?>
        <div class="alerta alerta-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" class="formulario">
        <label><?= t('usuario') ?> *
            <input type="text" name="usuario" value="<?= e($datos['usuario']) ?>" maxlength="30" required>
        </label>
        <div class="fila-2">
            <label><?= t('nombre') ?> *
                <input type="text" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="50" required>
            </label>
            <label><?= t('apellido') ?> *
                <input type="text" name="apellido" value="<?= e($datos['apellido']) ?>" maxlength="50" required>
            </label>
        </div>
        <label><?= t('email') ?> *
            <input type="email" name="email" value="<?= e($datos['email']) ?>" maxlength="100" required>
        </label>
        <label><?= t('telefono') ?>
            <input type="tel" name="telefono" value="<?= e($datos['telefono']) ?>" maxlength="20">
        </label>
        <div class="fila-2">
            <label><?= t('password') ?> *
                <input type="password" name="password" minlength="6" required>
            </label>
            <label><?= t('confirmar_password') ?> *
                <input type="password" name="password2" minlength="6" required>
            </label>
        </div>
        <button type="submit" class="btn btn-primario btn-bloque"><?= t('registrarme') ?></button>
    </form>
    <p class="auth-enlace"><?= t('ya_cuenta') ?> <a href="login.php"><?= t('inicia_sesion') ?></a></p>
<?php };

require 'includes/auth_layout.php';
