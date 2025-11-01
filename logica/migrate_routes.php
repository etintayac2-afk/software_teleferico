<?php
declare(strict_types=1);
require_once __DIR__ . '/../conexion/config.php';

try {
    $pdo = getPDO();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear tabla ruta_alterna
    $pdo->exec("CREATE TABLE IF NOT EXISTS ruta_alterna (
        ruta_id INT AUTO_INCREMENT PRIMARY KEY,
        estacion_id INT NOT NULL,
        titulo VARCHAR(255) NOT NULL,
        duracion VARCHAR(64) DEFAULT NULL,
        pasos JSON DEFAULT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Insertar datos de ejemplo (solo si no existen)
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM ruta_alterna');
    $stmt->execute();
    $count = (int)$stmt->fetchColumn();
    if ($count === 0) {
        $examples = [
            [ 'estacion_id' => 1, 'titulo' => 'Tomar Av. Central → Ruta 5', 'duracion' => '20 min', 'pasos' => json_encode(['Salir por Av. Central', 'Tomar Ruta 5 hacia el sur', 'Girar en Calle Libertad']) ],
            [ 'estacion_id' => 1, 'titulo' => 'Vía rápida por Circunvalación', 'duracion' => '18 min', 'pasos' => json_encode(['Acceso a Circunvalación', 'Mantener carril derecho', 'Salida 7 hacia Estación X']) ],
            [ 'estacion_id' => 2, 'titulo' => 'Callejón urbano → Av. Norte', 'duracion' => '15 min', 'pasos' => json_encode(['Tomar Callejón Urbano', 'Continuar por Av. Norte', 'Llegar a Estación Y']) ]
        ];

        $ins = $pdo->prepare('INSERT INTO ruta_alterna (estacion_id, titulo, duracion, pasos) VALUES (?, ?, ?, ?)');
        foreach ($examples as $e) {
            $ins->execute([$e['estacion_id'], $e['titulo'], $e['duracion'], $e['pasos']]);
        }
    }

    echo "OK: tablas creadas y datos de ejemplo insertados.\n";
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
