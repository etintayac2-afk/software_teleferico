<?php
// logica/reset_admin_password.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Detecta config.php esté el script en raíz o en /logica
$candidates = [
    __DIR__ . '/../conexion/config.php', // correcto si estás en /logica
    __DIR__ . '/conexion/config.php',    // por si lo mueves a la raíz
];

$configPath = null;
foreach ($candidates as $p) {
    if (file_exists($p)) { $configPath = $p; break; }
}
if (!$configPath) {
    die("No encuentro config.php. Probé: \n" . implode("\n", $candidates));
}

require_once $configPath;

try {
    $pdo = getPDO();

    // Cambia aquí la clave que quieres para admin
    $nuevaClave = 'admin123';

    $hash = password_hash($nuevaClave, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE usuario SET password_hash = ? WHERE nombre = 'admin' LIMIT 1");
    $stmt->execute([$hash]);

    echo "Listo. Nueva clave para 'admin' aplicada: $nuevaClave<br>";
    echo "Usé config.php en: $configPath<br>";
    echo "Este script está en: " . __FILE__;
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}
