<?php
session_start();
header("Location: " . (isset($_SESSION['usuario']) ? "inicio.php" : "login.php"));
exit;
