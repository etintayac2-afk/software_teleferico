<?php
require_once __DIR__ . '/config.php';

// Script para probar la conexión desde línea de comandos
try {
    $pdo = getPDO();
    echo "Conexión establecida a la base de datos.\n";
    // Opcional: mostrar versión del servidor
    $version = $pdo->query('SELECT VERSION() as v')->fetchColumn();
    if ($version) {
        echo "MySQL versión: " . $version . "\n";
    }
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "Error al conectar: " . $e->getMessage() . "\n");
    exit(1);
}
