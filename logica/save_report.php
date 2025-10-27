<?php
// Endpoint para guardar reportes (reporte_incidente). Requiere sesión.
session_start();
require_once __DIR__ . '/../conexion/config.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$categoria = $data['categoria'] ?? null;
$descripcion = $data['descripcion'] ?? null;
$foto_url = $data['foto_url'] ?? null;
$estacion_id = isset($data['estacion_id']) ? (int)$data['estacion_id'] : null;

if (!$categoria || !$descripcion) {
    http_response_code(400);
    echo json_encode(['error' => 'Categoría y descripción son obligatorias']);
    exit;
}

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('INSERT INTO reporte_incidente (usuario_id, estacion_id, categoria, descripcion, foto_url) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], $estacion_id, $categoria, $descripcion, $foto_url]);
    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
