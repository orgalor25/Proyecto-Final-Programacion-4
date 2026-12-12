<?php
// =====================================================
// Conexión a la base de datos y funciones generales
// =====================================================
session_start();

// Datos de conexión (valores por defecto de XAMPP)
$host = "localhost";
$user = "root";
$pw   = "";
$db   = "zoologico";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $con = mysqli_connect($host, $user, $pw, $db);
    mysqli_set_charset($con, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("No se pudo conectar a la base de datos. Verifique que MySQL esté iniciado en XAMPP y que la BD 'zoologico' exista.");
}

// ---------- Idioma ----------
$idiomas_validos = ['es', 'en'];
if (!isset($_SESSION['idioma']) || !in_array($_SESSION['idioma'], $idiomas_validos)) {
    // Si no hay idioma en la sesión, se usa el guardado en la cookie (o español)
    $cookie_idioma = $_COOKIE['idioma'] ?? 'es';
    $_SESSION['idioma'] = in_array($cookie_idioma, $idiomas_validos) ? $cookie_idioma : 'es';
}
$TXT = require __DIR__ . '/../lang/' . $_SESSION['idioma'] . '.php';

// Devuelve el texto traducido de una clave
function t($clave) {
    global $TXT;
    return $TXT[$clave] ?? $clave;
}

// Escapa texto para mostrarlo de forma segura en HTML
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// ---------- Sesión ----------
// Impide ver cualquier página sin haber iniciado sesión
// y cierra la sesión si el usuario fue eliminado por el administrador.
function requerir_login() {
    global $con;
    if (!isset($_SESSION['usuario'])
        || !sp_consultar($con, "CALL sp_obtener_usuario(?)", "s", [$_SESSION['usuario']])) {
        header("Location: logout.php");
        exit;
    }
}

function es_admin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

// Mensajes flash (se muestran una vez tras redirigir)
function flash($tipo, $mensaje) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

// ---------- Procedimientos almacenados ----------
// Ejecuta un CALL que devuelve filas (SELECT) y retorna un arreglo asociativo
function sp_consultar($con, $sql, $tipos = "", $params = []) {
    $stmt = $con->prepare($sql);
    if ($params) {
        $stmt->bind_param($tipos, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $filas = [];
    if ($res) {
        while ($fila = $res->fetch_assoc()) {
            $filas[] = $fila;
        }
        $res->free();
    }
    // Un CALL deja resultados adicionales que hay que liberar
    while ($stmt->more_results() && $stmt->next_result()) { }
    $stmt->close();
    return $filas;
}

// Ejecuta un CALL que modifica datos (INSERT/UPDATE/DELETE)
function sp_ejecutar($con, $sql, $tipos = "", $params = []) {
    $stmt = $con->prepare($sql);
    if ($params) {
        $stmt->bind_param($tipos, ...$params);
    }
    $stmt->execute();
    $afectadas = $stmt->affected_rows;
    while ($stmt->more_results() && $stmt->next_result()) { }
    $stmt->close();
    return $afectadas;
}
