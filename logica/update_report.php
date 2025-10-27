<?php
session_start();
require_once __DIR__ . '/../conexion/config.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'No autenticado']); exit; }
$id = (int)($_POST['id'] ?? 0);
$categoria = $_POST['categoria'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
if (!$id || !$categoria || !$descripcion) { http_response_code(400); echo json_encode(['error'=>'Parámetros inválidos']); exit; }
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT usuario_id FROM reporte_incidente WHERE reporte_id = ?');
    $stmt->execute([$id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) { http_response_code(404); echo json_encode(['error'=>'Reporte no encontrado']); exit; }
    $owner = $r['usuario_id'];
    $me = $_SESSION['user_id'];
    $roleRow = $pdo->prepare('SELECT rol FROM usuario WHERE usuario_id = ?'); $roleRow->execute([$me]); $rr = $roleRow->fetch(PDO::FETCH_ASSOC); $role = $rr['rol'] ?? null;
    if ($me != $owner && $role !== 'Administrador') { http_response_code(403); echo json_encode(['error'=>'Sin permiso']); exit; }
    $upd = $pdo->prepare('UPDATE reporte_incidente SET categoria = ?, descripcion = ? WHERE reporte_id = ?');
    $upd->execute([$categoria, $descripcion, $id]);
    echo json_encode(['ok'=>true]);
} catch (Throwable $e) { http_response_code(500); echo json_encode(['error'=>$e->getMessage()]); }
