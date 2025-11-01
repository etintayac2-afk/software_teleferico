document.addEventListener('DOMContentLoaded', () => {
  const API = (typeof window !== 'undefined' && window.API) ? window.API : {
    listReportsAdmin: 'logica/list_reports_admin.php',
    listReportsNonAdmin: 'logica/list_reports_non_admin.php',
    listReports: 'logica/list_reports.php',
    saveReport: 'logica/save_report.php',
    updateReport: 'logica/update_report.php',
    deleteReport: 'logica/delete_report.php',
    getOccupancy: 'logica/get_occupancy.php',
    saveComment: 'logica/save_comment.php',
    login: 'login.php',
    logout: 'logica/logout.php'
  };

  const isAdmin  = document.body.dataset.isAdmin === '1';
  const isLogged = document.body.dataset.isLogged === '1';

  // Menús de estaciones
  document.querySelectorAll('.cable-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const list = btn.parentElement?.querySelector('.stations');
      if (!list) return;

      const expanded = list.classList.contains('hidden');
      document.querySelectorAll('.cable-btn').forEach(b => b.setAttribute('aria-expanded','false'));
      btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');

      document.querySelectorAll('.stations').forEach(s => { if (s !== list) s.classList.add('hidden'); });
      list.classList.toggle('hidden');
    });
  });

  // Cerrar menús si clic fuera
  document.addEventListener('click', (e) => {
    const isToggle = e.target.closest('.cable');
    if (!isToggle) {
      document.querySelectorAll('.stations').forEach(s => s.classList.add('hidden'));
      document.querySelectorAll('.cable-btn').forEach(b => b.setAttribute('aria-expanded','false'));
    }
  });

  // Seleccionar estación
  document.querySelectorAll('.stations li').forEach(li => {
    li.addEventListener('click', () => selectStation(li, API));
    li.addEventListener('keydown', (ev) => {
      if (ev.key === 'Enter' || ev.key === ' ') {
        ev.preventDefault();
        selectStation(li, API);
      }
    });
  });

  // Modal reportes: solo admin
  const openReportBtn  = document.getElementById('openReportBtn');
  const reportModal    = document.getElementById('reportModal');
  const closeReportBtn = document.getElementById('closeReportBtn');
  const reportForm     = document.getElementById('reportForm');

  if (isAdmin && openReportBtn && reportModal) {
    openReportBtn.addEventListener('click', () => reportModal.classList.remove('hidden'));
  }
  if (isAdmin && closeReportBtn && reportModal) {
    closeReportBtn.addEventListener('click', () => reportModal.classList.add('hidden'));
  }

  if (isAdmin && reportForm && reportModal) {
    reportForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = Object.fromEntries(new FormData(reportForm).entries());
      try {
        if (reportForm.dataset.editId) {
          const id = reportForm.dataset.editId;
          const res = await fetch(API.updateReport, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            credentials: 'same-origin',
            body: `id=${encodeURIComponent(id)}&categoria=${encodeURIComponent(data.categoria)}&descripcion=${encodeURIComponent(data.descripcion)}`
          });
          const j = await res.json();
          if (!j || !j.ok) throw new Error(j && j.error ? j.error : 'Error al actualizar');
          delete reportForm.dataset.editId;
        } else {
          const res = await fetch(API.saveReport, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(data)
          });
          const j = await res.json();
          if (!j || !j.ok) throw new Error(j && j.error ? j.error : 'Error al guardar');
        }
        reportModal.classList.add('hidden');
        reportForm.reset();
        await loadReports(API, isAdmin);
      } catch (err) {
        alert(err.message || 'Error');
      }
    });
  }

  // Comentarios -> guarda como reporte "Otro"
  const commentForm = document.getElementById('commentForm');
  if (commentForm && isLogged && !isAdmin) {
    commentForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const text = document.getElementById('commentText').value.trim();
      if (!text) return;
      try {
        const res = await fetch(API.saveComment, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: `comentario=${encodeURIComponent(text)}`
        });
        const raw = await res.text();
        let j = null; try { j = JSON.parse(raw); } catch {}
        if (!res.ok || !j || !j.ok) {
          const msg = (j && j.error) ? j.error : (raw || `HTTP ${res.status}`);
          throw new Error(msg);
        }
        commentForm.reset();
        await loadComments(API);
      } catch (err) {
        alert(err.message || 'No se pudo guardar el comentario');
        console.error('save_comment error:', err);
      }
    });
  }

  // Carga inicial SIEMPRE (logueado o no)
  loadReports(API, isAdmin);
  loadComments(API);
});

// -------- funciones --------

async function selectStation(li, API){
  const stationId = li.getAttribute('data-station-id');
  const stationName = li.textContent.trim();
  if (!stationId) return;

  document.querySelectorAll('.stations').forEach(s => s.classList.add('hidden'));
  document.querySelectorAll('.stations li').forEach(x => x.classList.remove('selected'));
  li.classList.add('selected');

  await showStationPanel(stationName, stationId, API);
}

async function showStationPanel(stationName, stationId, API) {
  const panel = document.getElementById('stationPanel');
  const title = document.getElementById('stationTitle');
  if (!panel || !title) return;

  panel.classList.remove('hidden');
  title.textContent = stationName || 'Estación';
  // Guardar estación actual en el panel para otras acciones
  panel.dataset.stationId = stationId;

  // Mostrar y configurar el botón 'Abrir en Google Maps' inmediatamente usando el nombre
  try {
    const openMapsBtn = document.getElementById('openMapsBtn');
    if (openMapsBtn) {
      const q = encodeURIComponent((stationName || `Estación ${stationId}`));
      openMapsBtn.href = `https://www.google.com/maps/search/?api=1&query=${q}`;
      openMapsBtn.classList.remove('hidden');
    }
  } catch (e) {
    // no crítico
  }

  try {
    const res = await fetch(`${API.getOccupancy}?station_id=${encodeURIComponent(stationId)}`);
    const json = await res.json();

    panel.querySelectorAll('.light').forEach(l => l.classList.remove('active'));

    if (!json || json.ok !== true) return;
    const pct = Number(json.porcentaje);
    if (!isFinite(pct)) return;

    let selector = '.light[data-state="verde"]';
    if (pct >= 85) selector = '.light[data-state="rojo"]';
    else if (pct >= 50) selector = '.light[data-state="amarillo"]';

    const light = panel.querySelector(selector);
    if (light) light.classList.add('active');
  } catch (e) {
    console.error('Error al obtener ocupación', e);
  }

  // Cargar mapa de la estación inmediatamente al seleccionar
  try {
    const mres = await fetch(`logica/get_station_location.php?station_id=${encodeURIComponent(stationId)}`, { credentials: 'same-origin' });
    if (mres.ok) {
      const mjson = await mres.json();
      console.log('get_station_location response:', mjson);
      const mapContainer = document.getElementById('stationMapContainer');
      if (mapContainer) {
        mapContainer.classList.remove('hidden');
        mapContainer.innerHTML = '<p>Cargando mapa...</p>'; // placeholder visible
        // reutilizamos renderStationMap: espera (mjson, container)
        renderStationMap(mjson, mapContainer);
      }

      // Configurar botón grande de apertura en Google Maps (fallback)
      const openMapsBtn = document.getElementById('openMapsBtn');
      if (openMapsBtn) {
        let mapsUrl = '';
        if (typeof mjson.lat === 'number' && typeof mjson.lng === 'number') {
          mapsUrl = `https://www.google.com/maps/search/?api=1&query=${mjson.lat},${mjson.lng}`;
        } else if (mjson.q) {
          mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mjson.q + '')}`;
        }
        if (mapsUrl) {
          openMapsBtn.href = mapsUrl;
          openMapsBtn.classList.remove('hidden');
        } else {
          openMapsBtn.classList.add('hidden');
        }
      }
    }
  } catch (err) {
    console.warn('No se pudo cargar mapa de la estación', err);
    const mapContainer = document.getElementById('stationMapContainer');
    if (mapContainer) {
      mapContainer.classList.remove('hidden');
      mapContainer.innerHTML = '<p class="err">No se pudo cargar el mapa de la estación.</p>';
    }
  }
}

// Manejo del botón de rutas alternas
document.addEventListener('DOMContentLoaded', () => {
  const routesBtn = document.getElementById('alternateRoutesBtn');
  const routesBox = document.getElementById('alternateRoutes');
  if (!routesBtn || !routesBox) return;
  // attach once
  if (!routesBtn.dataset.listenerAttached) {
    routesBtn.addEventListener('click', handleAlternateRoutesClick);
    routesBtn.dataset.listenerAttached = '1';
  }
});

async function handleAlternateRoutesClick() {
  const routesBtn = document.getElementById('alternateRoutesBtn');
  const routesBox = document.getElementById('alternateRoutes');
  const panel = document.getElementById('stationPanel');
  const stationId = panel?.dataset?.stationId;
  if (!routesBtn || !routesBox) return;

  if (!stationId) {
    alert('Selecciona primero una estación.');
    return;
  }

  // Toggle: si el contenedor está abierto, ciérralo
  if (!routesBox.classList.contains('hidden')) {
    routesBox.classList.add('hidden');
    routesBtn.textContent = 'Ver rutas alternas';
    return;
  }

  routesBox.classList.remove('hidden');
  routesBox.innerHTML = '<p>Cargando rutas alternas…</p>';

  try {
    const res = await fetch(`logica/get_alternate_routes.php?station_id=${encodeURIComponent(stationId)}`, { credentials: 'same-origin' });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();
    if (!data || !Array.isArray(data.routes)) throw new Error('Respuesta inválida');

    if (data.routes.length === 0) {
      routesBox.innerHTML = '<p>No se encontraron rutas alternas para esta estación.</p>';
    } else {
      const ul = document.createElement('ul');
      ul.className = 'routes-list';
      data.routes.forEach(r => {
        const li = document.createElement('li');
        li.className = 'route-item';
        li.innerHTML = `<strong>${escapeHtml(r.title)}</strong><div class="route-meta">Duración: ${escapeHtml(r.duration)}</div>`;
        if (Array.isArray(r.steps) && r.steps.length) {
          const steps = document.createElement('ol');
          steps.className = 'route-steps';
          r.steps.forEach(s => {
            const sLi = document.createElement('li');
            sLi.textContent = s;
            steps.appendChild(sLi);
          });
          li.appendChild(steps);
        }
        ul.appendChild(li);
      });
      routesBox.innerHTML = '';
      routesBox.appendChild(ul);
    }
    routesBtn.textContent = 'Ocultar rutas';

    // El mapa se carga al seleccionar la estación (showStationPanel), no aquí.
  } catch (err) {
    console.error('Error al obtener rutas alternas', err);
    routesBox.innerHTML = '<p class="err">No se pudieron cargar las rutas alternas.</p>';
  }
}

function renderStationMap(mjson, container) {
  // El contenedor para el mapa tendrá id mapContainer
  let mapContainer = container.querySelector('#mapContainer');
  if (!mapContainer) {
    mapContainer = document.createElement('div');
    mapContainer.id = 'mapContainer';
    mapContainer.className = 'station-map';
    container.appendChild(mapContainer);
  }

  if (!mjson || !mjson.ok) {
    mapContainer.innerHTML = '<p class="err">No hay datos de ubicación para esta estación.</p>';
    return;
  }

  // Prefiera coordenadas si vienen
  let src = '';
  // Construir URL del embed de Google Maps exclusivamente con la información de ESTACIÓN
  if (typeof mjson.lat === 'number' && typeof mjson.lng === 'number') {
    // Mostrar marcador en lat,lng
    src = `https://www.google.com/maps?q=${mjson.lat},${mjson.lng}&hl=es&z=16&output=embed`;
  } else if (mjson.q) {
    // Usar el nombre de la estación como query para que Maps intente localizarla
    const q = encodeURIComponent(mjson.q + '');
    src = `https://www.google.com/maps?q=${q}&hl=es&z=14&output=embed`;
  }

  if (!src) {
    mapContainer.innerHTML = '<p class="err">No hay datos de ubicación para mostrar el mapa.</p>';
    return;
  }

  // Crear o actualizar iframe
  // Añadir título con el nombre de la estación (si viene)
  let titleEl = mapContainer.querySelector('.station-map-title');
  if (!titleEl) {
    titleEl = document.createElement('div');
    titleEl.className = 'station-map-title';
    titleEl.style.fontWeight = '800';
    titleEl.style.marginBottom = '6px';
    mapContainer.insertBefore(titleEl, mapContainer.firstChild);
  }
  titleEl.textContent = mjson.name ? `Ubicación: ${mjson.name}` : 'Ubicación de la estación';

  // Crear/actualizar enlace para abrir en Google Maps (fallback si el iframe no carga)
  let linkEl = mapContainer.querySelector('.open-maps-link');
  // construir URL pública de Google Maps (no embed)
  let mapsUrl = '';
  if (typeof mjson.lat === 'number' && typeof mjson.lng === 'number') {
    mapsUrl = `https://www.google.com/maps/search/?api=1&query=${mjson.lat},${mjson.lng}`;
  } else if (mjson.q) {
    mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mjson.q + '')}`;
  }
  if (mapsUrl) {
    if (!linkEl) {
      linkEl = document.createElement('a');
      linkEl.className = 'open-maps-link';
      linkEl.target = '_blank';
      linkEl.rel = 'noopener noreferrer';
      titleEl.appendChild(linkEl);
    }
    linkEl.href = mapsUrl;
    linkEl.textContent = 'Abrir en Google Maps';
  }

  let iframe = mapContainer.querySelector('iframe');
  if (!iframe) {
    iframe = document.createElement('iframe');
    iframe.width = '100%';
    iframe.height = '280';
    iframe.style.border = '0';
    iframe.loading = 'lazy';
    mapContainer.appendChild(iframe);
  }
  // Asegurarse de usar sólo la información de la estación (no de rutas)
  iframe.src = src;
  // Si el iframe falla (bloqueo por navegador, políticas), mostramos mensaje y dejamos el enlace visible
  iframe.onerror = () => {
    let fail = mapContainer.querySelector('.map-load-fail');
    if (!fail) {
      fail = document.createElement('div');
      fail.className = 'map-load-fail';
      fail.style.marginTop = '8px';
      fail.style.color = '#b00000';
      mapContainer.appendChild(fail);
    }
    fail.innerHTML = 'No se pudo cargar el mapa embebido. Puedes abrir la ubicación en Google Maps con el enlace arriba.';
  };
}

async function loadReports(API, isAdmin) {
  const list = document.getElementById('reportsList');
  if (!list) return;

  const reportModal = document.getElementById('reportModal');
  const reportForm  = document.getElementById('reportForm');

  try {
    // SIEMPRE mostramos solo los reportes del admin en esta sección
    const res = await fetch(API.listReportsAdmin, { credentials: 'same-origin' });
    const json = await res.json();

    list.innerHTML = '';
    if (!Array.isArray(json) || json.length === 0) {
      list.innerHTML = '<p>No hay reportes del administrador.</p>';
      return;
    }

    json.forEach(r => {
      const div = document.createElement('div');
      div.className = 'report-item';

      let actions = '';
      if (isAdmin) {
        actions = `<span class="report-actions">
          <button class="btn btn-solid btn-edit" data-id="${r.reporte_id}">Editar</button>
          <button class="btn btn-solid btn-delete" data-id="${r.reporte_id}">Eliminar</button>
        </span>`;
      }

      div.innerHTML = `
        <div class="report-meta">
          <span><strong>${escapeHtml(r.nombre)}</strong> · ${escapeHtml(r.categoria)} · ${escapeHtml(r.creado_en)}</span>
          ${actions}
        </div>
        <div class="report-desc">${escapeHtml(r.descripcion)}</div>
      `;
      list.appendChild(div);
    });

    if (isAdmin) {
      list.querySelectorAll('.btn-delete').forEach(b => b.addEventListener('click', async () => {
        if (!confirm('Eliminar este reporte?')) return;
        const id = b.getAttribute('data-id');
        const res = await fetch(API.deleteReport, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          credentials: 'same-origin',
          body: `id=${encodeURIComponent(id)}`
        });
        const j = await res.json();
        if (j && j.ok) loadReports(API, isAdmin);
        else alert((j && j.error) || 'Error al eliminar');
      }));

      list.querySelectorAll('.btn-edit').forEach(b => b.addEventListener('click', () => {
        if (!reportModal || !reportForm) return;
        const card = b.closest('.report-item');
        reportModal.classList.remove('hidden');
        reportForm.categoria.value = (card?.querySelector('.report-meta')?.textContent?.includes('Mantenimiento')) ? 'Mantenimiento' : 'Otro';
        reportForm.descripcion.value = card?.querySelector('.report-desc')?.textContent || '';
        reportForm.dataset.editId = b.getAttribute('data-id');
      }));
    }
  } catch (e) {
    console.error('loadReports error:', e);
    const list = document.getElementById('reportsList');
    if (list) list.innerHTML = '<p class="err">No se pudieron cargar los reportes.</p>';
  }
}

async function loadComments(API) {
  const list = document.getElementById('commentsList');
  if (!list) return;

  try {
    // Comentarios = reportes de usuarios no-admin, SIEMPRE visibles
    const res = await fetch(API.listReportsNonAdmin, { credentials: 'same-origin' });
    const txt = await res.text();
    let data; try { data = JSON.parse(txt); } catch { data = []; }

    list.innerHTML = '';
    if (!Array.isArray(data) || data.length === 0) {
      list.innerHTML = '<p>No hay comentarios todavía.</p>';
      return;
    }

    data.forEach(r => {
      const card = document.createElement('div');
      card.className = 'report-item'; // mismo look que reportes
      card.innerHTML = `
        <div class="report-meta">
          <span><strong>${escapeHtml(r.nombre || 'usuario')}</strong> · ${escapeHtml(r.categoria || 'Otro')} · ${escapeHtml(r.creado_en || '')}</span>
        </div>
        <div class="report-desc">${escapeHtml(r.descripcion || '')}</div>
      `;
      list.appendChild(card);
    });
  } catch (e) {
    console.warn('No se pudieron cargar comentarios', e);
    list.innerHTML = '<p class="err">No se pudieron cargar los comentarios.</p>';
  }
}

function escapeHtml(s){
  return String(s).replace(/[&<>"']/g, m =>
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m]
  );
}
