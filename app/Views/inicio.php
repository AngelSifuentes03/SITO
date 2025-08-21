<?php
// Años 2025 -> 2013
$years = range(2025, 2013);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>SITO - Sistema de Información</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token-name" content="<?= esc(csrf_token()) ?>">
  <meta name="csrf-token-value" content="<?= esc(csrf_hash()) ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

  <style>
    /* Custom CSS to maintain the exact same design */
    :root {
      --primary-color: #4a90e2;
      --sidebar-width: 280px;
      --header-height: 60px;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f5f5;
      padding-top: var(--header-height);
    }
    /* Custom Header */
    .custom-header {
      background: white;
      height: var(--header-height);
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1030;
    }
    .logo-icon {
      width: 40px;
      height: 40px;
      background: var(--primary-color);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }
    .logo-text {
      font-size: 24px;
      font-weight: bold;
      color: #333;
      margin-left: 10px;
    }
    .user-name {
      color: #666;
      font-size: 14px;
    }
    /* Custom Sidebar */
    .custom-sidebar {
      width: var(--sidebar-width);
      background: white;
      box-shadow: 2px 0 4px rgba(0,0,0,0.1);
      height: calc(100vh - var(--header-height));
      position: fixed;
      top: var(--header-height);
      left: 0;
      z-index: 1020;
      transition: transform 0.3s ease;
    }
    .sidebar-menu .nav-link {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: #555;
      text-decoration: none;
      border-left: 3px solid transparent;
      transition: all 0.3s;
    }
    .sidebar-menu .nav-link:hover {
      background-color: #f8f9fa;
      border-left-color: var(--primary-color);
      color: #555;
    }
    .sidebar-menu .nav-link.active {
      background-color: #e3f2fd;
      border-left-color: var(--primary-color);
      color: #555;
    }
    .menu-icon {
      font-size: 18px;
      margin-right: 12px;
      width: 24px;
    }
    .menu-arrow {
      font-size: 12px;
      color: #999;
      transition: transform 0.3s;
      margin-left: auto;
    }
    .sidebar-menu .nav-link:hover .menu-arrow {
      transform: rotate(90deg);
    }

    /* Main Content */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 30px;
      min-height: calc(100vh - var(--header-height));
    }
    .content-panel {
      display: none;
      background: white;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .content-panel.active {
      display: block;
    }

    /* Service Cards - Maintaining exact design */
    .service-card {
      text-align: center;
      padding: 40px 20px;
      border-radius: 20px;
      color: white;
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
      border: none;
      margin-bottom: 30px;
    }
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .service-card.green { background: linear-gradient(135deg, #81c784, #66bb6a); }
    .service-card.pink { background: linear-gradient(135deg, #f06292, #ec407a); }
    .service-card.purple { background: linear-gradient(135deg, #ba68c8, #ab47bc); }
    .service-card.blue { background: linear-gradient(135deg, #64b5f6, #42a5f5); }
    .service-icon { font-size: 48px; margin-bottom: 20px; }
    .service-card h3 { font-size: 20px; font-weight: 600; margin: 0; }

    /* Custom Button */
    .btn-reportes {
      background: linear-gradient(135deg, var(--primary-color), #357abd);
      color: white;
      border: none;
      padding: 12px 30px;
      border-radius: 25px;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
    }
    .btn-reportes:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
      color: white;
    }

    /* Filter Tabs (si las necesitas) */
    .filter-tabs .nav-link {
      color: #666;
      border: none;
      border-bottom: 2px solid transparent;
      border-radius: 0;
      padding: 12px 20px;
    }
    .filter-tabs .nav-link.active {
      color: var(--primary-color);
      border-bottom-color: var(--primary-color);
      background: none;
      font-weight: 600;
    }
    .filter-tabs .nav-link:hover {
      color: var(--primary-color);
      border-color: transparent;
    }

    /* Custom Form Controls */
    .custom-form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }

    /* Status Tags - Maintaining exact design */
    .status-tag {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .status-tag.oficial { background: #e8f5e8; color: #2e7d32; border: 1px solid #c8e6c9; }
    .status-tag.extra { background: #fff3e0; color: #f57c00; border: 1px solid #ffcc02; }

    /* Custom Table */
    .custom-table th {
      background: #f8f9fa;
      font-weight: 600;
      color: #555;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 1px solid #e0e0e0;
    }
    .custom-table td {
      font-size: 14px;
      color: #333;
      border-bottom: 1px solid #e0e0e0;
    }
    .custom-table tbody tr:hover { background: #f8f9fa; }

    /* Animations */
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .custom-sidebar { transform: translateX(-100%); }
      .custom-sidebar.show { transform: translateX(0); }
      .main-content { margin-left: 0; padding: 20px; }
    }

    /* Ajustes para el panel de Reportes (Estadías) */
    .filters .form-select, .filters .form-control { min-width: 180px; }
    .summary { font-weight: 600; }
  </style>
</head>
<body>
  <nav class="navbar custom-header">
    <div class="container-fluid">
      <div class="d-flex align-items-center">
        <div class="logo-icon">🎓</div>
        <span class="logo-text">SITO</span>
      </div>

      <button class="navbar-toggler d-md-none" type="button" id="sidebarToggle" aria-label="Mostrar menú">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="d-flex align-items-center">
        <span class="user-name me-3">ANGEL EDUARDO LOPEZ SIFUENTES</span>
        <button class="btn btn-link text-muted" aria-label="Salir">→</button>
      </div>
    </div>
  </nav>
  <div class="custom-sidebar" id="sidebar">
    <nav class="sidebar-menu">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link active" href="#" data-target="default">
            <span class="menu-icon">🏠</span>
            <span>Inicio</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" data-target="alumnos">
            <span class="menu-icon">👥</span>
            <span>Alumnos</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" data-target="becas">
            <span class="menu-icon">💰</span>
            <span>Becas</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" data-target="buzon">
            <span class="menu-icon">📧</span>
            <span>Buzón</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" data-target="estadias">
            <span class="menu-icon">📊</span>
            <span>Estadías</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
        <li class="nav-item" id="reportesMenuItem">
          <a class="nav-link" href="#" data-target="reportes">
            <span class="menu-icon">📋</span>
            <span>Reportes</span>
            <span class="menu-arrow">▶</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>

  <main class="main-content">
    <div class="content-panel active" id="defaultPanel">
      <div class="text-center mb-5">
        <h1 class="display-5 mb-3">Servicios de forma directa</h1>
        <p class="lead text-muted">Generales</p>
      </div>

      <div class="row g-4 mb-5">
        <div class="col-lg-6 col-xl-3">
          <div class="service-card green">
            <div class="service-icon">🏫</div>
            <h3>Reinscripción</h3>
          </div>
        </div>
        <div class="col-lg-6 col-xl-3">
          <div class="service-card pink">
            <div class="service-icon">📝</div>
            <h3>Intercuatrimestrales</h3>
          </div>
        </div>
        <div class="col-lg-6 col-xl-3">
          <div class="service-card purple">
            <div class="service-icon">💵</div>
            <h3>Pagos</h3>
          </div>
        </div>
        <div class="col-lg-6 col-xl-3">
          <div class="service-card blue">
            <div class="service-icon">🎓</div>
            <h3>Becas</h3>
          </div>
        </div>
      </div>
    </div>

    <div class="content-panel" id="alumnosPanel">
      <div class="text-center">
        <h1 class="display-5 mb-3">Panel de Alumnos</h1>
        <p class="lead text-muted">Contenido del módulo de Alumnos</p>
      </div>
    </div>

    <div class="content-panel" id="becasPanel">
      <div class="text-center">
        <h1 class="display-5 mb-3">Panel de Becas</h1>
        <p class="lead text-muted">Contenido del módulo de Becas</p>
      </div>
    </div>

    <div class="content-panel" id="buzonPanel">
      <div class="text-center">
        <h1 class="display-5 mb-3">Panel de Buzón</h1>
        <p class="lead text-muted">Contenido del módulo de Buzón</p>
      </div>
    </div>

    <div class="content-panel" id="estadiasPanel">
      <div class="text-center">
        <h1 class="display-5 mb-3">Panel de Estadías</h1>
        <p class="lead text-muted">Contenido del módulo de Estadías</p>
      </div>

    </div>


    <div class="content-panel" id="reportesPanel">
      <h2 class="mb-4">Panel de estadías</h2>

       <!--Filtros--> 
      <div class="row g-3 align-items-end filters">
        <div class="col-12 col-md-3">
          <label class="form-label">Cuatrimestre</label>
          <select id="f-cuatrimestre" class="form-select custom-form-control">
            <option value="">Todos</option>
            <option value="Ene-Abr">Ene-Abr</option>
            <option value="May-Ago">May-Ago</option>
            <option value="Sep-Dic">Sep-Dic</option>
          </select>
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label">Tipo de matrícula</label>
          <select id="f-tipo" class="form-select custom-form-control">
            <option value="">Todos</option>
            <option value="Oficial">Oficial</option>
            <option value="Extra">Extra</option>
          </select>
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label">Periodo</label>
          <select id="f-periodo" class="form-select custom-form-control">
            <option value="">Todos</option>
            <?php foreach ($years as $y): ?>
              <option value="<?= $y ?>"><?= $y ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label">Búsqueda</label>
          <input id="f-search" type="text" class="form-control custom-form-control" placeholder="Buscar por nombre, matrícula o carrera">
        </div>

        <div class="col-12 d-flex gap-2 justify-content-end mt-2">
          <button id="btn-reset" class="btn btn-outline-secondary">Mostrar todos</button>
          <button id="btn-export" class="btn btn-dark">Exportar a CSV</button>
        </div>
      </div>

      <!--Tabla --> 
      <div class="table-responsive mt-4">
        <table class="table table-bordered table-hover align-middle custom-table">
          <thead class="table-light">
            <tr>
              <th>Matrícula</th>
              <th>Nombre completo</th>
              <th>Carrera</th>
              <th>Generación</th>
              <th>Corte</th>
              <th>Matrícula inicial</th>
            </tr>
          </thead>
          <tbody id="tabla-body">
            <tr><td colspan="6" class="text-center text-muted">Cargando...</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Totales --> 
      <div class="row mt-2 gy-2">
        <div class="col-12 col-md summary">
          Total Oficial = <span id="t-oficial">0</span>
        </div>
        <div class="col-12 col-md summary">
          Total Extra = <span id="t-extra">0</span>
        </div>
        <div class="col-12 col-md summary">
          Total Absoluto = <span id="t-total">0</span>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Sidebar show/hide on mobile
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
      document.getElementById('sidebar')?.classList.toggle('show');
    });

    // Sidebar navigation logic
    function showPanelByKey(key) {
      const panels = document.querySelectorAll('.content-panel');
      panels.forEach(p => p.classList.remove('active'));
      const target = document.getElementById(key + 'Panel');
      if (target) {
        target.classList.add('active');
        // Cerrar sidebar en móvil al navegar
        document.getElementById('sidebar')?.classList.remove('show');
      }
    }

    document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const key = link.getAttribute('data-target');

        // activar item activo
        document.querySelectorAll('.sidebar-menu .nav-link').forEach(l => l.classList.remove('active'));
        link.classList.add('active');

        showPanelByKey(key);

        // Si abre Reportes, opcionalmente refrescamos datos
        if (key === 'reportes') {
          fetchData();
        }
      });
    });

    // Efecto click en cards
    document.querySelectorAll('.service-card').forEach(card => {
      card.addEventListener('click', function() {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => { this.style.transform = ''; }, 150);
      });
    });

    // =================== LÓGICA AJAX (módulo Estadías en Reportes) ===================
    const endpoints = {
      data: "<?= site_url('estadia/data') ?>",
      export: "<?= site_url('estadia/export') ?>",
    };

    function getCsrf() {
      const name = document.querySelector('meta[name="csrf-token-name"]').getAttribute('content');
      const value = document.querySelector('meta[name="csrf-token-value"]').getAttribute('content');
      return { name, value };
    }

    function setCsrf(name, value) {
      document.querySelector('meta[name="csrf-token-name"]').setAttribute('content', name);
      document.querySelector('meta[name="csrf-token-value"]').setAttribute('content', value);
    }

    function getFiltersFormData() {
      const fd = new FormData();
      fd.append('cuatrimestre', document.getElementById('f-cuatrimestre')?.value || '');
      fd.append('tipo', document.getElementById('f-tipo')?.value || '');
      fd.append('periodo', document.getElementById('f-periodo')?.value || '');
      fd.append('search', document.getElementById('f-search')?.value || '');
      const { name, value } = getCsrf();
      fd.append(name, value);
      return fd;
    }

    async function fetchData() {
      const tbody = document.getElementById('tabla-body');
      if (!tbody) return;
      tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Cargando...</td></tr>';

      try {
        const res = await fetch(endpoints.data, {
          method: 'POST',
          body: getFiltersFormData(),
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json();
        if (!json.ok) throw new Error(json.error || 'Error desconocido');

        if (json.csrf?.name && json.csrf?.value) {
          setCsrf(json.csrf.name, json.csrf.value);
        }

        const rows = json.rows || [];
        if (rows.length === 0) {
          tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Sin resultados</td></tr>';
        } else {
          tbody.innerHTML = rows.map(r => `
            <tr>
              <td>${r.matricula ?? ''}</td>
              <td>${r.nombre_completo ?? ''}</td>
              <td>${r.carrera ?? ''}</td>
              <td>${r.generacion ?? ''}</td>
              <td>${r.corte ?? ''}</td>
              <td>${r.matricula_inicial ?? ''}</td>
            </tr>
          `).join('');
        }

        document.getElementById('t-oficial').textContent = json.totals?.oficial ?? 0;
        document.getElementById('t-extra').textContent   = json.totals?.extra ?? 0;
        document.getElementById('t-total').textContent   = json.totals?.total ?? 0;
      } catch (err) {
        console.error(err);
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Ocurrió un error al cargar los datos.</td></tr>';
      }
    }

    function debounce(fn, wait = 350) {
      let t;
      return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); };
    }

    async function exportCsv() {
      try {
        const res = await fetch(endpoints.export, {
          method: 'POST',
          body: getFiltersFormData(),
        });
        if (!res.ok) throw new Error('Error al exportar CSV');
        const blob = await res.blob();
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'estadias.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
      } catch (e) {
        alert('No se pudo exportar el CSV.');
      }
    }

    // Listeners de filtros y botones
    document.addEventListener('DOMContentLoaded', () => {
      // Cargar datos una vez (aunque estés en Inicio, así queda listo)
      fetchData();

      document.getElementById('f-cuatrimestre')?.addEventListener('change', fetchData);
      document.getElementById('f-tipo')?.addEventListener('change', fetchData);
      document.getElementById('f-periodo')?.addEventListener('change', fetchData);
      document.getElementById('f-search')?.addEventListener('input', debounce(fetchData, 400));

      document.getElementById('btn-reset')?.addEventListener('click', () => {
        const c = document.getElementById('f-cuatrimestre');
        const t = document.getElementById('f-tipo');
        const p = document.getElementById('f-periodo');
        const s = document.getElementById('f-search');
        if (c) c.value = '';
        if (t) t.value = '';
        if (p) p.value = '';
        if (s) s.value = '';
        fetchData();
      });

      document.getElementById('btn-export')?.addEventListener('click', exportCsv);
    });
  </script>
</body>
</html>