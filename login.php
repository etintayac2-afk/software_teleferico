<?php
session_start();
require_once __DIR__ . '/conexion/config.php';

$isLogged  = !empty($_SESSION['username']);
$username  = $isLogged ? (string)$_SESSION['username'] : '';
$isAdmin   = $isLogged && strtolower($username) === 'admin';

// Mostrar errores provenientes del handler
$loginError = null;
if (isset($_GET['error'])) {
  $code = (string)$_GET['error'];
  $map = [
    'empty'    => 'Usuario y contraseña son obligatorios.',
    'creds'    => 'Credenciales incorrectas.',
    'internal' => 'Error interno. Inténtalo de nuevo más tarde.'
  ];
  $loginError = $map[$code] ?? 'No se pudo iniciar sesión.';
}

// Cargar y limpiar flash para repoblar campos
$flashLogin = $_SESSION['flash_login_input'] ?? null;
if ($flashLogin !== null) { unset($_SESSION['flash_login_input']); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Iniciar sesión — Red de Monitoreo del Teleférico</title>

  <script>
    window.API = window.API || { base: 'logica/', login: 'login.php', logout: 'logica/logout.php' };
  </script>

  <link rel="stylesheet" href="interfaz/style.css?v=9" />
  <script src="interfaz/script.js?v=9" defer></script>
</head>
<body data-is-admin="<?php echo $isAdmin ? '1' : '0'; ?>" data-is-logged="<?php echo $isLogged ? '1' : '0'; ?>">
  <!-- HEADER -->
  <header class="site-header" role="banner">
    <div class="header-inner">
      <div class="logo-area">
        <div class="logo-placeholder" aria-hidden="true">LOGO</div>
        <h1 class="site-title">RED DE MONITOREO DEL TELEFÉRICO</h1>
      </div>
      <div class="actions-area">
        <?php if ($isLogged): ?>
          <span class="hello">Hola, <?php echo htmlspecialchars($username); ?></span>
          <a class="btn btn-login" href="logica/logout.php">Cerrar sesión</a>
        <?php else: ?>
          <a class="btn btn-login" href="login.php">Iniciar sesión</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main id="main" class="page" role="main">
    <div class="login-form">
      <h2>Iniciar sesión</h2>
      <?php if ($loginError): ?>
        <div class="error"><?php echo htmlspecialchars($loginError); ?></div>
      <?php endif; ?>
      <form method="post" action="logica/login.php">
        <label>Usuario</label>
        <input name="username" required value="<?php echo isset($flashLogin['username']) ? htmlspecialchars($flashLogin['username']) : '';?>">
        <label>Contraseña</label>
        <input name="password" type="password" required>
        <div class="form-actions"><button type="submit" class="btn btn-solid">Entrar</button></div>
      </form>
      <p>¿No tienes cuenta? <a href="register.php" class="link">Regístrate aquí</a></p>
    </div>
  </main>
</body>
</html>
