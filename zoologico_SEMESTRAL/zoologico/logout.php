<?php
session_start();
$idioma = $_SESSION['idioma'] ?? 'es';
session_unset();
session_destroy();
session_start();
$_SESSION['idioma'] = $idioma; // conserva el idioma elegido
header("Location: login.php");
exit;
