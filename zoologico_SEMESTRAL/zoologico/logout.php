<?php
session_start();
$idioma = $_SESSION['idioma'] ?? 'es';
session_unset();
session_destroy();
session_start();
$_SESSION['idioma'] = $idioma; 
header("Location: login.php");
exit;
