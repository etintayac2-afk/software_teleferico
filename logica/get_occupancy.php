<?php
require_once __DIR__ . '/../conexion/config.php';
header('Content-Type: application/json; charset=utf-8');
$station_id = isset($_GET['station_id']) ? (int)$_GET['station_id'] : 0;
if (!$station_id) { http_response_code(400); echo json_encode(['error'=>'station_id requerido']); exit; }
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT personas_actuales, capacidad, porcentaje, ts FROM ocupacion_tiempo_real WHERE estacion_id = ? ORDER BY ts DESC LIMIT 1');
    $stmt->execute([$station_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) { echo json_encode(['ok'=>false,'message'=>'No hay datos']); exit; }
    echo json_encode(['ok'=>true,'personas_actuales'=>$row['personas_actuales'],'capacidad'=>$row['capacidad'],'porcentaje'=>floatval($row['porcentaje']),'ts'=>$row['ts']]);
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>$e->getMessage()]); }
