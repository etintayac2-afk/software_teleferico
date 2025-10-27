<?php
/**
 * Migra datos de la tabla `users` a `usuario`, añade la columna password_hash a `usuario` si falta
 * y elimina la tabla `users` al final.
 * Ejecutar desde CLI: php migrate_users.php
 */
require_once __DIR__ . '/../conexion/config.php';

try {
    $pdo = getPDO();

    // 1) Añadir columna password_hash si no existe
    $pdo->exec("ALTER TABLE usuario ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) DEFAULT NULL;");

    // 2) Obtener filas de users
    $rows = $pdo->query('SELECT id, username, password_hash, created_at FROM users')->fetchAll(PDO::FETCH_ASSOC);
    $migrated = 0;
    $stmtCheck = $pdo->prepare('SELECT usuario_id FROM usuario WHERE nombre = ?');
    $stmtIns = $pdo->prepare('INSERT INTO usuario (nombre, email, rol, preferencias, creado_en, password_hash) VALUES (?, NULL, ?, NULL, ?, ?)');

    foreach ($rows as $r) {
        $username = $r['username'];
        $hash = $r['password_hash'];
        $created = $r['created_at'];

        $stmtCheck->execute([$username]);
        if ($stmtCheck->fetch()) {
            // ya existe, actualizar password si está vacío
            $pdo->prepare('UPDATE usuario SET password_hash = ? WHERE nombre = ?')->execute([$hash, $username]);
        } else {
            $role = ($username === 'admin') ? 'Administrador' : 'Usuario';
            $stmtIns->execute([$username, $role, $created, $hash]);
            $migrated++;
        }
    }

    // 3) Borrar la tabla users
    $pdo->exec('DROP TABLE IF EXISTS users');

    echo "Migración completada. Filas migradas: {$migrated}. Tabla 'users' eliminada.\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}
