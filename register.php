<?php
session_start();
require_once __DIR__ . '/conexion/config.php';

$isLogged  = !empty($_SESSION['username']);
$username  = $isLogged ? (string)$_SESSION['username'] : '';
$isAdmin   = $isLogged && strtolower($username) === 'admin';

// Mostrar notificación de registro exitóso si viene ?registered=1
$registered = isset($_GET['registered']) && $_GET['registered'] === '1';
// Mostrar errores desde el handler
$registerError = null;
if (isset($_GET['error'])) {
  $code = (string)$_GET['error'];
  $map = [
    'required'      => 'Usuario, email y contraseña son obligatorios.',
    'invalid_email' => 'El email no tiene un formato válido.',
    'pass_mismatch' => 'Las contraseñas no coinciden.',
    'duplicate'     => 'El nombre de usuario o email ya está en uso.',
    'internal'      => 'Error interno. Inténtalo en unos minutos.'
  ];
  $registerError = $map[$code] ?? 'No se pudo completar el registro.';
}

// Cargar y limpiar flash para repoblar campos
$flashRegister = $_SESSION['flash_register_input'] ?? null;
if ($flashRegister !== null) { unset($_SESSION['flash_register_input']); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar cuenta — Red de Monitoreo del Teleférico</title>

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
      <h2>Registrar nueva cuenta</h2>
      <?php if ($registerError): ?>
        <div class="error"><?php echo htmlspecialchars($registerError); ?></div>
      <?php endif; ?>
      <?php if ($registered): ?>
        <div class="ok">Cuenta creada correctamente. Ya puedes <a href="login.php" class="link">iniciar sesión</a>.</div>
      <?php endif; ?>
      <form method="post" action="logica/register.php">
        <label>Usuario</label>
        <input name="username" required value="<?php echo isset($flashRegister['username']) ? htmlspecialchars($flashRegister['username']) : '';?>">
        <label>Email</label>
        <input name="email" type="email" required value="<?php echo isset($flashRegister['email']) ? htmlspecialchars($flashRegister['email']) : '';?>">
        <label>Contraseña</label>
        <input name="password" type="password" required>
        <label>Confirmar contraseña</label>
        <input name="password2" type="password" required>
        <div class="form-actions"><button type="submit" class="btn btn-solid">Registrar</button></div>
      </form>
      <p><a href="login.php" class="link">Volver a iniciar sesión</a></p>
    </div>
  </main>
</body>
</html>
