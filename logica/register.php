<?php
require_once __DIR__ . '/../conexion/config.php';
session_start();

// Este archivo maneja únicamente la lógica (no UI). Las vistas están en /register.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if ($username === '' || $password === '' || $email === '') {
    $_SESSION['flash_register_input'] = ['username' => $username, 'email' => $email];
    header('Location: ../register.php?error=required');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash_register_input'] = ['username' => $username, 'email' => $email];
    header('Location: ../register.php?error=invalid_email');
    exit;
}
if ($password !== $password2) {
    $_SESSION['flash_register_input'] = ['username' => $username, 'email' => $email];
    header('Location: ../register.php?error=pass_mismatch');
    exit;
}

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT usuario_id FROM usuario WHERE nombre = ? OR email = ?');
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        $_SESSION['flash_register_input'] = ['username' => $username, 'email' => $email];
        header('Location: ../register.php?error=duplicate');
        exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO usuario (nombre, email, password_hash) VALUES (?, ?, ?)');
    $ins->execute([$username, $email, $hash]);
    // Registro exitoso: limpiar flash por si existiera
    unset($_SESSION['flash_register_input']);
    header('Location: ../register.php?registered=1');
    exit;
} catch (Throwable $e) {
    $_SESSION['flash_register_input'] = ['username' => $username, 'email' => $email];
    header('Location: ../register.php?error=internal');
    exit;
}
