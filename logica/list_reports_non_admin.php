<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion/config.php';

try {
    $pdo = getPDO();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = '
      SELECT
        r.reporte_id,
        u.nombre AS nombre,
        r.categoria,
        r.descripcion,
        DATE_FORMAT(r.creado_en, "%Y-%m-%d %H:%i") AS creado_en
      FROM reporte_incidente r
      JOIN usuario u ON u.usuario_id = r.usuario_id
      WHERE LOWER(u.nombre) <> "admin"
      ORDER BY r.reporte_id DESC
      LIMIT 200
    ';
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($rows ?: []);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: '.$e->getMessage()]);
}
