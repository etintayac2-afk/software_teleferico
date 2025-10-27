<?php
session_start();
require_once __DIR__ . '/../conexion/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT usuario_id, password_hash FROM usuario WHERE nombre = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['usuario_id'];
            $_SESSION['username'] = $username;

            // Ruta corregida: vuelve al index de la RAÍZ
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Credenciales incorrectas.';
        }
    } catch (Throwable $e) {
        $error = 'Error interno: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>

    <!-- Ruta corregida al CSS público -->
    <link rel="stylesheet" href="../interfaz/style.css">
    <style>
        .login-form { max-width:360px; margin:2rem auto; padding:1rem; border:1px solid #ddd; border-radius:6px; }
        .login-form input { width:100%; padding:0.5rem; margin:0.4rem 0; }
        .login-form button { padding:0.5rem 0.8rem; }
        .error { color:red; }
    </style>
</head>
<body>
    <main>
        <div class="login-form">
            <h2>Iniciar sesión</h2>
            <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <form method="post" action="">
                <label>Usuario</label>
                <input name="username" required>
                <label>Contraseña</label>
                <input name="password" type="password" required>
                <div style="margin-top:0.5rem;"><button type="submit">Entrar</button></div>
            </form>

            <!-- Enlace interno correcto dentro de /logica -->
            <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
        </div>
    </main>
</body>
</html>
