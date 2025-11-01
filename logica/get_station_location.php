<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion/config.php';

try {
    $stationId = isset($_GET['station_id']) ? trim((string)$_GET['station_id']) : '';
    if ($stationId === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'station_id requerido']);
        exit;
    }

    $pdo = getPDO();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Intentamos obtener nombre siempre
    $stmt = $pdo->prepare('SELECT nombre FROM estacion WHERE estacion_id = ? LIMIT 1');
    $stmt->execute([$stationId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $stationName = $row['nombre'] ?? null;

    // Intentamos leer columnas latitud/longitud si existen en la tabla estacion
    try {
        $stmt2 = $pdo->prepare('SELECT latitud, longitud FROM estacion WHERE estacion_id = ? LIMIT 1');
        $stmt2->execute([$stationId]);
        $r2 = $stmt2->fetch(PDO::FETCH_ASSOC);
        if ($r2 && isset($r2['latitud']) && isset($r2['longitud']) && $r2['latitud'] !== null && $r2['longitud'] !== null) {
            echo json_encode(['ok' => true, 'lat' => (float)$r2['latitud'], 'lng' => (float)$r2['longitud'], 'name' => $stationName]);
            exit;
        }
    } catch (Throwable $e) {
        // columnas no existen o error; continuamos con fallback
    }

    // Fallback: buscar coordenadas en reportes recientes para esta estación
    try {
        $stmt3 = $pdo->prepare('SELECT latitud, longitud FROM reporte_incidente WHERE estacion_id = ? AND latitud IS NOT NULL AND longitud IS NOT NULL ORDER BY creado_en DESC LIMIT 1');
        $stmt3->execute([$stationId]);
        $r3 = $stmt3->fetch(PDO::FETCH_ASSOC);
        if ($r3 && isset($r3['latitud']) && isset($r3['longitud']) && $r3['latitud'] !== null && $r3['longitud'] !== null) {
            echo json_encode(['ok' => true, 'lat' => (float)$r3['latitud'], 'lng' => (float)$r3['longitud'], 'name' => $stationName]);
            exit;
        }
    } catch (Throwable $e) {
        // ignore
    }

    // Si no hay coordenadas, devolvemos el nombre para usar como query en Maps
    echo json_encode(['ok' => true, 'q' => $stationName ?: "Estación $stationId"]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}
