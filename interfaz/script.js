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
    login: 'logica/login.php',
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
