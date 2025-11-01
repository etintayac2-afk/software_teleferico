<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

// Devuelve rutas alternas de automóviles según la estación seleccionada.
// Como este proyecto no muestra una tabla de rutas, devolvemos ejemplos basados en station_id.

try {
    $stationId = isset($_GET['station_id']) ? trim((string)$_GET['station_id']) : '';
    if ($stationId === '') {
        http_response_code(400);
        echo json_encode(['error' => 'station_id requerido']);
        exit;
    }

    // Intentar leer desde la base de datos (tabla ruta_alterna)
    try {
        require_once __DIR__ . '/../conexion/config.php';
        $pdo = getPDO();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare('SELECT ruta_id, titulo AS title, duracion AS duration, pasos FROM ruta_alterna WHERE estacion_id = ? ORDER BY ruta_id');
        $stmt->execute([$stationId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $routes = [];
        foreach ($rows as $r) {
            $steps = [];
            if (!empty($r['pasos'])) {
                $decoded = json_decode($r['pasos'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) $steps = $decoded;
            }
            $routes[] = ['title' => $r['title'], 'duration' => $r['duration'], 'steps' => $steps];
        }

        if (empty($routes)) {
            // fallback a ejemplos embebidos
            $routes = [
                ['title' => 'Ruta por carretera principal', 'duration' => '25 min', 'steps' => ['Tomar carretera principal', 'Seguir señales hacia la ciudad', 'Girar en la rotonda']]
            ];
        }

        echo json_encode(['routes' => $routes]);
    } catch (Throwable $e) {
        // si hay error con la BD, devolver ejemplo por defecto
        $routes = [
            ['title' => 'Ruta por carretera principal', 'duration' => '25 min', 'steps' => ['Tomar carretera principal', 'Seguir señales hacia la ciudad', 'Girar en la rotonda']]
        ];
        echo json_encode(['routes' => $routes]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error del servidor: ' . $e->getMessage()]);
}
