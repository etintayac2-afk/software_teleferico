<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../conexion/config.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $isLogged  = !empty($_SESSION['username']);
    $username  = $isLogged ? (string)$_SESSION['username'] : '';
    $isAdmin   = $isLogged && strtolower($username) === 'admin';

    if (!$isLogged) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'No autenticado.']);
        exit;
    }
    if ($isAdmin) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'El admin no puede comentar.']);
        exit;
    }

    $comentario = '';
    if (isset($_POST['comentario'])) {
        $comentario = (string)$_POST['comentario'];
    } else {
        $raw = file_get_contents('php://input');
        if ($raw) {
            $j = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($j['comentario'])) {
                $comentario = (string)$j['comentario'];
            }
        }
    }
    $comentario = trim($comentario);
    if ($comentario === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Comentario vacío.']);
        exit;
    }
    if (mb_strlen($comentario) > 500) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Máximo 500 caracteres.']);
        exit;
    }

    $pdo = getPDO();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // usuario_id por nombre (case-insensitive)
    $stmtU = $pdo->prepare('SELECT usuario_id FROM usuario WHERE LOWER(nombre) = LOWER(?) LIMIT 1');
    $stmtU->execute([$username]);
    $usuarioId = $stmtU->fetchColumn();
    if ($usuarioId === false) $usuarioId = null;

    $stmt = $pdo->prepare('
        INSERT INTO reporte_incidente (usuario_id, estacion_id, categoria, descripcion, foto_url, latitud, longitud, estado)
        VALUES (?, NULL, "Otro", ?, NULL, NULL, NULL, "Pendiente")
    ');
    $stmt->execute([$usuarioId, $comentario]);

    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}
