<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Red de Monitoreo del Teleférico</title>

<style>
/* ===========================
   PALETA DE COLORES: TROPICAL BLUE
   =========================== */
:root {
  --tropical-blue-50:  #f1f6fd;
  --tropical-blue-100: #e0ecf9;
  --tropical-blue-200: #bcd6f3;
  --tropical-blue-300: #a2c8ee;
  --tropical-blue-400: #76aae4;
  --tropical-blue-500: #558cdc;
  --tropical-blue-600: #4171cf;
  --tropical-blue-700: #375fbe;
  --tropical-blue-800: #324e9b;
  --tropical-blue-900: #2d437b;
  --tropical-blue-950: #202b4b;

  /* estados ocupación */
  --ok:#2b9348;
  --warn:#ffb703;
  --err:#d90429;
}

/* Reset ligero */
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: "Segoe UI", Roboto, system-ui, -apple-system, Arial, sans-serif;
  background: linear-gradient(180deg, var(--tropical-blue-50), #ffffff 30%);
  color: var(--tropical-blue-950);
  min-height: 100vh;
  display: flex; flex-direction: column;
}

/* Header */
.site-header {
  display: flex; align-items: center; justify-content: space-between;
  background: linear-gradient(90deg, var(--tropical-blue-700), var(--tropical-blue-500));
  color: #fff;
  padding: .9rem 1.25rem;
  box-shadow: 0 6px 18px rgba(32,43,75,.2);
  position: sticky; top: 0; z-index: 50;
}

.logo-area { display: flex; align-items: center; gap: .75rem; }
.logo-placeholder {
  background: rgba(255,255,255,.22);
  border: 1px solid rgba(255,255,255,.3);
  border-radius: 10px;
  padding: .45rem .8rem;
  font-weight: 700; letter-spacing: .6px;
}

.title-area { text-align: center; }
.title-area h1 { text-transform: uppercase; font-size: 1.05rem; font-weight: 600; }
.title-area small { opacity: .9; font-weight: 500; }

.actions-area { display: flex; align-items: center; gap: .75rem; }
.badge {
  background: rgba(255,255,255,.18);
  padding: .35rem .6rem; border-radius: 999px; font-weight: 600;
}
.btn-login {
  background: #fff;
  color: var(--tropical-blue-700);
  padding: .5rem .9rem; border-radius: 8px; text-decoration: none; font-weight: 700;
  border: 1px solid var(--tropical-blue-200);
  transition: .2s;
}
.btn-login:hover { background: var(--tropical-blue-100); }

/* Layout principal */
.container { max-width: 1100px; margin: 0 auto; padding: 1.1rem; width: 100%; }
.grid { display: grid; grid-template-columns: 360px 1fr; gap: 1.1rem; }
@media (max-width: 860px){ .grid{ grid-template-columns: 1fr; } }

/* Panel izquierdo: controles */
.panel {
  background: #fff;
  border: 1px solid var(--tropical-blue-200);
  border-radius: 14px;
  box-shadow: 0 8px 20px rgba(32,43,75,.08);
  overflow: hidden;
}
.panel h3 {
  padding: .9rem 1rem;
  background: linear-gradient(180deg, var(--tropical-blue-100), var(--tropical-blue-50));
  border-bottom: 1px solid var(--tropical-blue-200);
  color: var(--tropical-blue-900);
  font-size: 1rem;
}
.controls { padding: 1rem; display: grid; gap: .9rem; }

/* Select estilizado */
.select {
  display: grid; gap: .35rem;
}
.select label { font-weight: 700; color: var(--tropical-blue-900); font-size: .9rem; }
.select select {
  appearance: none;
  width: 100%; padding: .6rem .8rem;
  border-radius: 10px; border: 1px solid var(--tropical-blue-300);
  background: linear-gradient(180deg, #fff, var(--tropical-blue-50));
  font-weight: 600; color: var(--tropical-blue-950);
  outline: none;
}
.select select:focus { box-shadow: 0 0 0 4px rgba(65,113,207,.18); }

/* Botones de líneas */
.cable { display: grid; gap: .4rem; }
.cable label { font-weight: 700; color: var(--tropical-blue-900); font-size: .9rem; }
.cable-btn {
  width: 100%; padding: .65rem .8rem; border: none; border-radius: 10px;
  color: #fff; font-weight: 800; cursor: pointer; font-size: 1rem;
  box-shadow: 0 6px 12px rgba(45,67,123,.25);
  transition: transform .12s ease, filter .2s ease;
}
.cable-btn:hover { transform: translateY(-1px); filter: brightness(1.06); }
.cable-rojo { background: linear-gradient(180deg, #ef2f3a, #d90429); }
.cable-amarillo { background: linear-gradient(180deg, #ffd24d, #ffb703); color: #2b2b2b; }
.cable-morado { background: linear-gradient(180deg, #9a6df6, #8338ec); }

/* Estaciones */
.stations {
  list-style: none; background: #fff; border-radius: 10px; border: 1px solid var(--tropical-blue-200);
  margin-top: .3rem; overflow: hidden;
}
.stations li {
  padding: .7rem .9rem; cursor: pointer;
  border-bottom: 1px solid var(--tropical-blue-100);
  transition: background .15s ease;
}
.stations li:hover { background: var(--tropical-blue-100); }
.stations li.active { background: var(--tropical-blue-200); font-weight: 700; }

/* Panel estación derecha */
.station-panel {
  background: #fff; border: 1px solid var(--tropical-blue-200);
  border-radius: 16px; padding: 1.2rem;
  box-shadow: 0 10px 22px rgba(32,43,75,.1);
}
.station-head { display: flex; justify-content: space-between; align-items: center; gap: .6rem; }
.station-panel h2 { color: var(--tropical-blue-900); font-size: 1.25rem; }
.meta { color: var(--tropical-blue-700); font-size: .9rem; }

/* Semáforo */
.lights { display: grid; grid-template-columns: repeat(3,1fr); gap: .9rem; padding: 1rem 0 0; }
.light { background: linear-gradient(180deg, var(--tropical-blue-50), #fff);
  border: 1px solid var(--tropical-blue-200); border-radius: 12px; padding: .9rem;
  display: grid; justify-items: center; gap: .45rem;
  transition: transform .15s ease; }
.light:hover { transform: translateY(-2px); }
.bulb {
  width: 64px; height: 64px; border-radius: 999px;
  background: #bfc9df; box-shadow: inset 0 0 10px rgba(32,43,75,.35);
  transition: .25s;
}
.label { font-weight: 800; color: var(--tropical-blue-900); }
.range { font-size: .85rem; color: var(--tropical-blue-700); }

/* Estados activos */
.light.active[data-state="rojo"] .bulb {
  background: radial-gradient(circle at 32% 30%, #ff9ba5 0%, #ef2f3a 35%, #a40f1c 100%);
  box-shadow: 0 0 0 3px rgba(239,47,58,.15), 0 16px 28px rgba(239,47,58,.35);
}
.light.active[data-state="amarillo"] .bulb {
  background: radial-gradient(circle at 32% 30%, #fff6b0 0%, #ffca2d 35%, #b8860b 100%);
  box-shadow: 0 0 0 3px rgba(255,202,45,.15), 0 16px 28px rgba(255,202,45,.35);
}
.light.active[data-state="verde"] .bulb {
  background: radial-gradient(circle at 32% 30%, #b3ffd1 0%, #2b9348 35%, #0b6b3a 100%);
  box-shadow: 0 0 0 3px rgba(43,147,72,.18), 0 16px 28px rgba(43,147,72,.35);
}

/* Secciones inferiores */
.section {
  margin-top: 1.1rem;
  background: #fff; border: 1px solid var(--tropical-blue-200);
  border-radius: 14px; padding: 1rem;
}
.section h3 { color: var(--tropical-blue-900); margin-bottom: .6rem; }
.muted { color: var(--tropical-blue-700); }

.hidden { display: none; }
.ok { color: var(--ok); font-weight: 800; }
.err { color: var(--err); font-weight: 800; }
</style>
</head>

<body>
<header class="site-header">
  <div class="logo-area">
    <div class="logo-placeholder">LOGO</div>
    <div class="title-area">
      <h1>Red de Monitoreo del Teleférico</h1>
      <small>Estado en tiempo real de líneas y estaciones</small>
    </div>
  </div>
  <div class="actions-area">
    <span class="badge">v1.0</span>
    <a class="btn-login" href="#">Iniciar sesión</a>
  </div>
</header>

<div class="container">
  <div class="grid">

    <!-- Panel izquierdo -->
    <aside class="panel">
      <h3>Selecciona línea y estación</h3>
      <div class="controls">
        <div class="cable">
          <label>Líneas</label>
          <button class="cable-btn cable-rojo"   onclick="setLinea('Roja')">Línea Roja</button>
          <button class="cable-btn cable-amarillo" onclick="setLinea('Amarilla')">Línea Amarilla</button>
          <button class="cable-btn cable-morado" onclick="setLinea('Morada')">Línea Morada</button>
        </div>

        <div class="select">
          <label for="estacion">Estación</label>
          <select id="estacion" onchange="setEstacion(this.value)">
            <option>16 de Julio</option>
            <option>Central</option>
            <option>Alto Obrajes</option>
          </select>
        </div>

        <ul class="stations" id="stationsList">
          <li class="active" onclick="setStationFromList(this,'16 de Julio')">16 de Julio</li>
          <li onclick="setStationFromList(this,'Central')">Central</li>
          <li onclick="setStationFromList(this,'Alto Obrajes')">Alto Obrajes</li>
        </ul>
      </div>
    </aside>

    <!-- Panel estación -->
    <main class="station-panel">
      <div class="station-head">
        <h2 id="stationTitle">Línea Roja • Estación 16 de Julio</h2>
        <div class="meta">Actualizado: hace 2 min</div>
      </div>

      <section class="lights" id="lights">
        <div class="light" data-state="rojo" onclick="activar('rojo')">
          <div class="bulb"></div>
          <div class="label">Lleno</div>
          <div class="range">&gt; 85 %</div>
        </div>

        <div class="light" data-state="amarillo" onclick="activar('amarillo')">
          <div class="bulb"></div>
          <div class="label">Normal</div>
          <div class="range">40–85 %</div>
        </div>

        <div class="light active" data-state="verde" onclick="activar('verde')">
          <div class="bulb"></div>
          <div class="label">Vacío</div>
          <div class="range">&lt; 40 %</div>
        </div>
      </section>

      <section class="section">
        <h3>Reportes</h3>
        <p class="muted">No hay reportes recientes para esta estación.</p>
      </section>

      <section class="section">
        <h3>Comentarios</h3>
        <p class="muted">Sé el primero en comentar tiempos de espera y flujo de personas.</p>
      </section>
    </main>

  </div>
</div>

<script>
let lineaActual = 'Roja';
let estacionActual = '16 de Julio';

function setLinea(nombre){
  lineaActual = nombre;
  renderTitulo();
}
function setEstacion(nombre){
  estacionActual = nombre;
  syncList(nombre);
  renderTitulo();
}
function setStationFromList(el, nombre){
  [...document.querySelectorAll('#stationsList li')].forEach(li => li.classList.remove('active'));
  el.classList.add('active');
  estacionActual = nombre;
  document.getElementById('estacion').value = nombre;
  renderTitulo();
}
function syncList(nombre){
  [...document.querySelectorAll('#stationsList li')].forEach(li=>{
    li.classList.toggle('active', li.textContent.trim() === nombre);
  });
}
function renderTitulo(){
  document.getElementById('stationTitle').textContent = `Línea ${lineaActual} • Estación ${estacionActual}`;
}
function activar(color){
  document.querySelectorAll('.light').forEach(l=>l.classList.remove('active'));
  document.querySelector(`.light[data-state="${color}"]`).classList.add('active');
}
</script>
</body>
</html>
