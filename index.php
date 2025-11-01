<?php
session_start();
require_once __DIR__ . '/conexion/config.php';

$isLogged  = !empty($_SESSION['username']);
$username  = $isLogged ? (string)$_SESSION['username'] : '';
$isAdmin   = $isLogged && strtolower($username) === 'admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Red de Monitoreo del Teleférico</title>

  <script>
    window.API = {
      base: 'logica/',
      // Endpoints públicos para listar (sin depender de sesión)
      listReportsAdmin: 'logica/list_reports_admin.php',        // solo reportes del admin
      listReportsNonAdmin: 'logica/list_reports_non_admin.php', // reportes de no-admin (Comentarios)

      // CRUD de reportes (solo usas si eres admin)
      listReports: 'logica/list_reports.php',
      saveReport: 'logica/save_report.php',
      updateReport: 'logica/update_report.php',
      deleteReport: 'logica/delete_report.php',

      // Ocupación
      getOccupancy: 'logica/get_occupancy.php',

      // Guardar “comentario” como reporte “Otro”
      saveComment: 'logica/save_comment.php',

      // Auth
      login: 'login.php',
      logout: 'logica/logout.php'
    };
  </script>

  <link rel="stylesheet" href="interfaz/style.css" />
  <script src="interfaz/script.js?v=8" defer></script>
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
    <p class="banner" aria-live="polite">Selecciona una línea y una estación para visualizar su estado actual.</p>

    <!-- BOTONES DE LÍNEA -->
    <nav class="toolbar" aria-label="Líneas del teleférico">
      <?php
      try {
        $pdo = getPDO();
        $lines = $pdo->query('SELECT linea_id, nombre, color FROM linea ORDER BY linea_id')->fetchAll(PDO::FETCH_ASSOC);
        $stmtStations = $pdo->prepare('SELECT estacion_id, nombre FROM estacion WHERE linea_id = ? ORDER BY estacion_id');

        foreach ($lines as $line) {
          $lineName = htmlspecialchars($line['nombre']);
          $colorLower = strtolower($line['color'] ?? '');
          $colorClass = '';
          if (strpos($colorLower, 'rojo') !== false) $colorClass = 'cable-rojo';
          elseif (strpos($colorLower, 'amarillo') !== false) $colorClass = 'cable-amarillo';
          elseif (strpos($colorLower, 'morado') !== false || strpos($colorLower, 'morada') !== false) $colorClass = 'cable-morado';

          echo '<div class="cable" data-linea-id="' . (int)$line['linea_id'] . '">';
          echo   '<button class="cable-btn ' . $colorClass . '" type="button" aria-haspopup="listbox" aria-expanded="false">'
                . $lineName . ' ▾</button>';
          echo   '<ul class="stations hidden" role="listbox">';
          $stmtStations->execute([$line['linea_id']]);
          while ($st = $stmtStations->fetch(PDO::FETCH_ASSOC)) {
            echo '<li role="option" tabindex="0" data-station-id="' . (int)$st['estacion_id'] . '">'
                . htmlspecialchars($st['nombre']) . '</li>';
          }
          echo   '</ul>';
          echo '</div>';
        }
      } catch (Throwable $e) {
        echo '<div class="err">No se pudieron cargar las líneas: ' . htmlspecialchars($e->getMessage()) . '</div>';
      }
      ?>
    </nav>

    <!-- PANEL DE ESTACIÓN -->
    <section class="station-card hidden" id="stationPanel" aria-live="polite">
      <div class="card-body">
        <div class="inner-frame">
          <h2 id="stationTitle" class="station-title">Estación</h2>
          <div class="lights" role="group" aria-label="Estado de ocupación">
            <div class="light" data-state="rojo"><div class="bulb" aria-hidden="true"></div><div class="label">Lleno</div><div class="range">&gt; 85%</div></div>
            <div class="light" data-state="amarillo"><div class="bulb" aria-hidden="true"></div><div class="label">Normal</div><div class="range">50–85%</div></div>
            <div class="light" data-state="verde"><div class="bulb" aria-hidden="true"></div><div class="label">Vacío</div><div class="range">&lt; 50%</div></div>
          </div>
        </div>
      </div>
      <small class="updated">Actualizado: ahora</small>

      <!-- Botón para rutas alternas y contenedor de resultados -->
      <div class="station-footer">
        <button id="alternateRoutesBtn" class="btn btn-solid" type="button">Ver rutas alternas</button>
        <a id="openMapsBtn" class="btn btn-solid hidden" target="_blank" rel="noopener noreferrer">Abrir en Google Maps</a>
        <div id="alternateRoutes" class="alternate-routes hidden" aria-live="polite"></div>
        <!-- Contenedor del mapa de la estación (se muestra al seleccionar la estación) -->
        <div id="stationMapContainer" class="alternate-routes hidden" aria-live="polite"></div>
      </div>
    </section>

    <!-- REPORTES (siempre visibles; solo admin en esta lista) -->
    <section class="outline-box" aria-labelledby="leg-reports">
      <span id="leg-reports" class="legend">Reportes</span>
      <div class="outline-body">
        <div class="reports-toolbar">
          <?php if ($isAdmin): ?>
            <button id="openReportBtn" class="btn btn-solid" type="button">Crear reporte</button>
          <?php else: ?>
            <span class="info">Solo el usuario <strong>admin</strong> puede crear reportes.</span>
          <?php endif; ?>
        </div>
        <div id="reportsList"></div>
      </div>
    </section>

    <!-- COMENTARIOS (siempre visibles; son los reportes de no-admin) -->
    <section class="outline-box" aria-labelledby="leg-comments">
      <span id="leg-comments" class="legend">Comentarios</span>
      <div class="outline-body" id="commentsBox">
        <?php if ($isLogged && !$isAdmin): ?>
          <form id="commentForm" class="comment-form" autocomplete="off" method="post" action="logica/save_comment.php">
            <label for="commentText">Escribe tu comentario</label>
            <textarea id="commentText" name="comentario" rows="3" maxlength="500" required></textarea>
            <div class="form-actions">
              <button type="submit" class="btn btn-solid">Publicar comentario</button>
            </div>
          </form>
        <?php elseif (!$isLogged): ?>
          <p class="info">Inicia sesión para comentar.</p>
        <?php else: ?>
          <p class="info">Hoy eres admin. Mejor gestiona reportes.</p>
        <?php endif; ?>

        <div id="commentsList" class="comments-list"></div>
      </div>
    </section>
  </main>

  <?php if ($isAdmin): ?>
  <!-- MODAL SOLO PARA ADMIN -->
  <div id="reportModal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="reportTitle">
    <div class="modal-content">
      <button class="modal-close" id="closeReportBtn" type="button" aria-label="Cerrar">×</button>
      <h3 id="reportTitle">Nuevo reporte</h3>

      <form id="reportForm">
        <label>Categoría</label>
        <select name="categoria" required>
          <option>Bloqueo</option><option>Mantenimiento</option><option>Falla técnica</option><option>Emergencia</option><option>Otro</option>
        </select>

        <label>Descripción</label>
        <textarea name="descripcion" rows="4" required></textarea>

        <label>Foto URL (opcional)</label>
        <input name="foto_url" type="url" />

        <div class="form-actions">
          <button type="submit" class="btn btn-solid">Enviar</button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>
</body>
</html>
