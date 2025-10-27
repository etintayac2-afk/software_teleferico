<?php
session_start();

// Limpiar sesión con cariño minimalista
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_destroy();

/**
 * Resolver destino:
 * - Si la URL solicitada es /teleferico_simple/logica/logout.php → redirige a /teleferico_simple/index.php
 * - Si la URL solicitada es /teleferico_simple/logout.php (wrapper) → redirige a /teleferico_simple/index.php
 */
$requestedDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$base = preg_replace('#/logica$#', '', $requestedDir); // quita '/logica' si está al final
if ($base === '') { $base = '/'; }
$target = rtrim($base, '/').'/index.php';

header('Location: ' . $target);
exit;
