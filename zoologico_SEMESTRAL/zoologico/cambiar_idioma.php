<?php
// Cambia el idioma de la interfaz y regresa a la página anterior
session_start();
$idioma = $_GET['lang'] ?? 'es';
if (in_array($idioma, ['es', 'en'])) {
    $_SESSION['idioma'] = $idioma;
    // Cookie que recuerda el idioma elegido durante 1 año
    setcookie('idioma', $idioma, time() + 60 * 60 * 24 * 365, '/');
}
// Solo se regresa a una página de este mismo sitio
$pagina = basename(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: 'index.php');
if (!preg_match('/^[a-z_]+\.php$/', $pagina)) {
    $pagina = 'index.php';
}
header("Location: " . $pagina);
exit;
