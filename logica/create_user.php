<?php
require_once __DIR__ . '/../conexion/config.php';

try {
    $pdo = getPDO();
    // Nos aseguramos que la tabla 'usuario' tiene la columna password_hash
    $pdo->exec("ALTER TABLE usuario ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) DEFAULT NULL;");

    // Crear un usuario demo si no existe
    $username = 'admin';
    $password = 'admin123';
    $stmt = $pdo->prepare('SELECT usuario_id FROM usuario WHERE nombre = ?');
    $stmt->execute([$username]);
    if (!$stmt->fetch()) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO usuario (nombre, password_hash, rol) VALUES (?, ?, "Administrador")');
        $ins->execute([$username, $hash]);
        echo "Usuario 'admin' creado con contraseña 'admin123'.\n";
    } else {
        echo "Usuario 'admin' ya existe.\n";
    }
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}
