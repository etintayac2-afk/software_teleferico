<?php
session_start();
require_once __DIR__ . '/../conexion/config.php';

// Este archivo maneja únicamente la lógica (no UI). Las vistas están en /login.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
if ($username === '' || $password === '') {
    // Guardar flash de entrada para repoblar formulario (sin password)
    $_SESSION['flash_login_input'] = ['username' => $username];
    header('Location: ../login.php?error=empty');
    exit;
}

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT usuario_id, password_hash FROM usuario WHERE nombre = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['usuario_id'];
        $_SESSION['username'] = $username;
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['flash_login_input'] = ['username' => $username];
        header('Location: ../login.php?error=creds');
        exit;
    }
} catch (Throwable $e) {
    $_SESSION['flash_login_input'] = ['username' => $username];
    header('Location: ../login.php?error=internal');
    exit;
}
