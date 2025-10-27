<?php
require_once __DIR__ . '/../conexion/config.php';
session_start();

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $password === '' || $email === '') {
        $error = 'Usuario, email y contraseña son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $pdo = getPDO();
            // comprobar usuario único
            // comprobar usuario único
            $stmt = $pdo->prepare('SELECT usuario_id FROM usuario WHERE nombre = ? OR email = ?');
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'El nombre de usuario o email ya está en uso.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare('INSERT INTO usuario (nombre, email, password_hash) VALUES (?, ?, ?)');
                $ins->execute([$username, $email, $hash]);
                $success = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
            }
        } catch (Throwable $e) {
            $error = 'Error interno: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar cuenta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="login-form">
            <h2>Registrar nueva cuenta</h2>
            <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <?php if ($success): ?><div class="ok"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <form method="post">
                <label>Usuario</label>
                <input name="username" required>
                <label>Email</label>
                <input name="email" type="email" required>
                <label>Contraseña</label>
                <input name="password" type="password" required>
                <label>Confirmar contraseña</label>
                <input name="password2" type="password" required>
                <div style="margin-top:0.5rem;"><button type="submit">Registrar</button></div>
            </form>
            <p><a href="login.php">Volver a iniciar sesión</a></p>
        </div>
    </main>
</body>
</html>
