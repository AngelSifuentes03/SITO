<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITO - Sistema de Información</title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        
    <style>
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
        
        .service-card.green {
            background: linear-gradient(135deg, #81c784, #66bb6a);
        }
        
        .service-card.pink {
            background: linear-gradient(135deg, #f06292, #ec407a);
        }
        
        .service-card.purple {
            background: linear-gradient(135deg, #ba68c8, #ab47bc);
        }
        
        .service-card.blue {
            background: linear-gradient(135deg, #64b5f6, #42a5f5);
        }
        
        .service-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .service-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }
        
        .status-tag {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-tag.oficial {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .status-tag.extemporanea {
            background: #fff3e0;
            color: #f57c00;
            border: 1px solid #ffcc02;
        }
        
        .status-tag.cohorte {
            background: #e3f2fd;
            color: #1976d2;
            border: 1px solid #bbdefb;
        }
        
        .status-tag.no-cohorte {
            background: #fce4ec;
            color: #c2185b;
            border: 1px solid #f8bbd9;
        }
        
        .custom-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #555;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .custom-table td {
            font-size: 14px;
            color: #333;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        
        .custom-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .btn-sm-custom {
            padding: 4px 8px;
            font-size: 12px;
        }
        
        .connection-status {
            position: fixed;
            top: 70px;
            right: 20px;
            z-index: 1040;
        }
        
        @media (max-width: 768px) {
            .custom-sidebar {
                transform: translateX(-100%);
            }
            .custom-sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar custom-header">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <div class="logo-icon">🎓</div>
                <span class="logo-text">SITO</span>
            </div>
            
            <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-primary btn-sm me-3" onclick="testConnection()">
                    <i class="bi bi-database"></i> Test BD
                </button>
                <span class="user-name me-3">ANGEL EDUARDO LOPEZ SIFUENTES</span>
                <button class="btn btn-link text-muted">→</button>
            </div>
        </div>
    </nav>

    <div id="connectionAlert" class="connection-status" style="display: none;"></div>

    <div class="custom-sidebar" id="sidebar">
        <nav class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-target="default">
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
                <li class="nav-item">
                    <a class="nav-link active" href="#" data-target="reportes">
                        <span class="menu-icon">📋</span>
                        <span>Reportes</span>
                        <span class="menu-arrow">▶</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <main class="main-content">
        <div class="content-panel" id="defaultPanel">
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

        <div class="content-panel active" id="reportesPanel">
            <div class="text-center mb-4">
                <h1 class="display-5 mb-3">Panel de Estadías</h1>
                <p class="lead text-muted">Sistema de Clasificación y Etiquetado de Alumnos</p>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Periodo</label>
                            <select class="form-select" id="filtro-periodo">
                                <option value="Todos">Todos los periodos</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo de Matrícula</label>
                            <select class="form-select" id="filtro-tipo">
                                <option value="Todos">Todos</option>
                                <option value="OFICIAL">Oficial</option>
                                <option value="EXTEMPORANEA">Extemporánea</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cohorte</label>
                            <select class="form-select" id="filtro-cohorte">
                                <option value="Todos">Todos</option>
                                <option value="Cohorte">Cohorte</option>
                                <option value="No Cohorte">No Cohorte</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button class="btn btn-primary" onclick="aplicarFiltros()">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                            <button class="btn btn-secondary ms-2" onclick="limpiarFiltros()">
                                <i class="bi bi-arrow-clockwise"></i> Mostrar Todos
                            </button>
                            <button class="btn btn-info ms-2" onclick="cargarTodosLosDatos()" id="btn-cargar-todos">
                                <i class="bi bi-database"></i> Cargar Todos los Registros
                            </button>
                            <button class="btn btn-warning ms-2" onclick="limpiarCache()">
                                <i class="bi bi-trash"></i> Limpiar Cache
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Alumnos Inscritos</h5>
                        <div class="col-md-6">
                            <button class="btn btn-success btn-sm" onclick="exportarDatos('csv')">
                                <i class="bi bi-file-earmark-csv"></i> CSV
                            </button>
                            <button class="btn btn-success btn-sm ms-1" onclick="exportarDatos('excel')">
                                <i class="bi bi-file-earmark-excel"></i> Excel
                            </button>
                            <button class="btn btn-danger btn-sm ms-1" onclick="exportarDatos('pdf')">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </button>
                            <br>
                            <br>
                            <button class="btn btn-outline-success btn-sm ms-2" onclick="exportarTodosLosDatos('csv')">
                                <i class="bi bi-download"></i> CSV Completo
                            </button>
                            <button class="btn btn-outline-success btn-sm ms-1" onclick="exportarTodosLosDatos('excel')">
                                <i class="bi bi-download"></i> Excel Completo
                            </button>
                            <button class="btn btn-outline-primary btn-sm ms-1" onclick="descargarJSON()">
                                <i class="bi bi-file-earmark-code"></i> JSON
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table custom-table" id="tabla-alumnos">
                            <thead>
                                <tr>
                                    <th>Matrícula</th>
                                    <th>Nombre Completo</th>
                                    <th>Carrera</th>
                                    <th>Generación</th>
                                    <th>Corte</th>
                                    <th>Tipo</th>
                                    <th>Cohorte</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-body">
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="spinner-border" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-around text-center">
                                <div>
                                    <strong>Total Oficial:</strong>
                                    <span id="total-oficial" class="badge bg-success ms-1">0</span>
                                </div>
                                <div>
                                    <strong>Total Extemporánea:</strong>
                                    <span id="total-extra" class="badge bg-warning ms-1">0</span>
                                </div>
                                <div>
                                    <strong>Total Cohorte:</strong>
                                    <span id="total-cohorte" class="badge bg-info ms-1">0</span>
                                </div>
                                <div>
                                    <strong>Total No Cohorte:</strong>
                                    <span id="total-no-cohorte" class="badge bg-secondary ms-1">0</span>
                                </div>
                                <div>
                                    <strong>Total Absoluto:</strong>
                                    <span id="total-absoluto" class="badge bg-primary ms-1">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalReclasificar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reclasificar Alumno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formReclasificar">
                        <input type="hidden" id="reclasificar-matricula">
                        <input type="hidden" id="reclasificar-periodo">
                        
                        <div class="mb-3">
                            <label class="form-label">Alumno:</label>
                            <p id="reclasificar-info" class="text-muted"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label for="reclasificar-tipo" class="form-label">Tipo de Matrícula</label>
                            <select class="form-select" id="reclasificar-tipo" required>
                                <option value="OFICIAL">Oficial</option>
                                <option value="EXTEMPORANEA">Extemporánea</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="reclasificar-cohorte" class="form-label">Cohorte</label>
                            <select class="form-select" id="reclasificar-cohorte" required>
                                <option value="1">Cohorte</option>
                                <option value="0">No Cohorte</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="reclasificar-motivo" class="form-label">Motivo</label>
                            <textarea class="form-control" id="reclasificar-motivo" rows="3" placeholder="Describe el motivo de la reclasificación..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmarReclasificacion()">Confirmar Reclasificación</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let currentData = [];
        let currentTotales = {};
        let allDataLoaded = false;

        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar navigation
            const sidebarLinks = document.querySelectorAll('.sidebar-menu .nav-link');
            const contentPanels = document.querySelectorAll('.content-panel');
            
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-target');
                    
                    sidebarLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    contentPanels.forEach(panel => panel.classList.remove('active'));
                    const targetPanel = document.getElementById(target + 'Panel');
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }
                });
            });
            
            // Cargar datos iniciales
            cargarDatos();
            generarOpcionesPeriodo();
        });
        
        function generarOpcionesPeriodo() {
            const select = document.getElementById('filtro-periodo');
            const currentYear = new Date().getFullYear();
            
            for (let year = 2013; year <= 2025; year++) {
                const option1 = document.createElement('option');
                option1.value = `Ene-Abr ${year}`;
                option1.textContent = `Enero-Abril ${year}`;
                select.appendChild(option1);
                
                const option2 = document.createElement('option');
                option2.value = `May-Ago ${year}`;
                option2.textContent = `Mayo-Agosto ${year}`;
                select.appendChild(option2);
                
                const option3 = document.createElement('option');
                option3.value = `Sep-Dic ${year}`;
                option3.textContent = `Septiembre-Diciembre ${year}`;
                select.appendChild(option3);
            }
        }
        
        function cargarDatos(loadAll = false) {
            const formData = new FormData();
            formData.append('periodo', document.getElementById('filtro-periodo').value);
            formData.append('tipo', document.getElementById('filtro-tipo').value);
            formData.append('cohorte', document.getElementById('filtro-cohorte').value);
            formData.append('load_all', loadAll.toString());
            
            if (loadAll) {
                document.getElementById('btn-cargar-todos').innerHTML = '<i class="bi bi-hourglass-split"></i> Cargando...';
                document.getElementById('btn-cargar-todos').disabled = true;
            }
            
            fetch('<?= site_url('estadia/data') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    if (Array.isArray(data.data)) {
                        currentData = data.data;
                        currentTotales = data.totales;
                        allDataLoaded = data.load_all || false;
                        
                        renderTabla(data.data);
                        renderTotales(data.totales);
                        
                        console.log('Filters applied:', data.filters_applied);
                        console.log('Records found:', data.data.length);
                        console.log('All data loaded:', allDataLoaded);
                        
                        updateLoadAllButton();
                    } else {
                        console.error('Data is not an array:', data.data);
                        mostrarError('Error: Los datos recibidos no tienen el formato correcto');
                        renderTabla([]);
                    }
                } else {
                    mostrarError('Error al cargar datos: ' + data.message);
                    console.error('Error details:', data);
                    renderTabla([]);
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                mostrarError('Error de conexión: ' + error.message);
                renderTabla([]);
            })
            .finally(() => {
                if (loadAll) {
                    updateLoadAllButton();
                    document.getElementById('btn-cargar-todos').disabled = false;
                }
            });
        }
        
        function cargarTodosLosDatos() {
            cargarDatos(true);
        }

        function updateLoadAllButton() {
            const btn = document.getElementById('btn-cargar-todos');
            if (allDataLoaded) {
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Todos los Registros Cargados';
                btn.className = 'btn btn-success ms-2';
            } else {
                btn.innerHTML = '<i class="bi bi-database"></i> Cargar Todos los Registros';
                btn.className = 'btn btn-info ms-2';
            }
        }

        function limpiarCache() {
            if (confirm('¿Estás seguro de que quieres limpiar el cache? Esto eliminará los datos guardados temporalmente.')) {
                fetch('<?= site_url('estadia/clearCache') ?>', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarExito(data.message);
                        allDataLoaded = false;
                        updateLoadAllButton();
                    } else {
                        mostrarError('Error al limpiar cache: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarError('Error de conexión al limpiar cache');
                });
            }
        }

        function exportarTodosLosDatos(formato) {
            const filtros = new URLSearchParams({
                periodo: document.getElementById('filtro-periodo').value,
                tipo: document.getElementById('filtro-tipo').value,
                cohorte: document.getElementById('filtro-cohorte').value,
                export_all: 'true'
            });
            
            let url;
            switch(formato) {
                case 'csv':
                    url = '<?= site_url('estadia/exportCsv') ?>?' + filtros.toString();
                    break;
                case 'excel':
                    url = '<?= site_url('estadia/exportExcel') ?>?' + filtros.toString();
                    break;
                default:
                    mostrarError('Formato no válido');
                    return;
            }
            
            window.open(url, '_blank');
        }

        function descargarJSON() {
            const filtros = new URLSearchParams({
                periodo: document.getElementById('filtro-periodo').value,
                tipo: document.getElementById('filtro-tipo').value,
                cohorte: document.getElementById('filtro-cohorte').value
            });
            
            const url = '<?= site_url('estadia/downloadAllData') ?>?' + filtros.toString();
            window.open(url, '_blank');
        }

        function renderTabla(data) {
            const tbody = document.getElementById('tabla-body');
            
            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No se encontraron resultados</td></tr>';
                return;
            }
            
            tbody.innerHTML = data.map(row => `
                <tr>
                    <td>${row.matricula}</td>
                    <td>${row.nombre_completo}</td>
                    <td>${row.carrera}</td>
                    <td>${row.generacion}</td>
                    <td>${row.corte}</td>
                    <td>
                        <span class="status-tag ${row.tipo_matricula.toLowerCase()}">
                            ${row.tipo_matricula === 'OFICIAL' ? 'Oficial' : 'Extemporánea'}
                        </span>
                    </td>
                    <td>
                        <span class="status-tag ${row.cohorte ? 'cohorte' : 'no-cohorte'}">
                            ${row.cohorte ? 'Cohorte' : 'No Cohorte'}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-outline-primary btn-sm-custom" 
                                onclick="abrirModalReclasificar('${row.matricula}', '${row.cuatrimestre_label}', '${row.nombre_completo}', '${row.tipo_matricula}', ${row.cohorte})">
                            <i class="bi bi-pencil"></i> Reclasificar
                        </button>
                    </td>
                </tr>
            `).join('');
        }
        
        function renderTotales(totales) {
            document.getElementById('total-oficial').textContent = totales.oficial;
            document.getElementById('total-extra').textContent = totales.extra;
            document.getElementById('total-cohorte').textContent = totales.cohorte;
            document.getElementById('total-no-cohorte').textContent = totales.no_cohorte;
            document.getElementById('total-absoluto').textContent = totales.total;
        }
        
        function aplicarFiltros() {
            cargarDatos();
        }
        
        function limpiarFiltros() {
            document.getElementById('filtro-periodo').value = 'Todos';
            document.getElementById('filtro-tipo').value = 'Todos';
            document.getElementById('filtro-cohorte').value = 'Todos';
            cargarDatos();
        }
        
        function abrirModalReclasificar(matricula, periodo, nombre, tipoActual, cohorteActual) {
            document.getElementById('reclasificar-matricula').value = matricula;
            document.getElementById('reclasificar-periodo').value = periodo;
            document.getElementById('reclasificar-info').textContent = `${matricula} - ${nombre} (${periodo})`;
            document.getElementById('reclasificar-tipo').value = tipoActual;
            document.getElementById('reclasificar-cohorte').value = cohorteActual ? '1' : '0';
            document.getElementById('reclasificar-motivo').value = '';
            
            new bootstrap.Modal(document.getElementById('modalReclasificar')).show();
        }
        
        function confirmarReclasificacion() {
            const formData = new FormData();
            formData.append('<?= csrf_token() ?>', document.querySelector('meta[name="csrf-hash"]').content);
            formData.append('matricula', document.getElementById('reclasificar-matricula').value);
            formData.append('periodo', document.getElementById('reclasificar-periodo').value);
            formData.append('tipo', document.getElementById('reclasificar-tipo').value);
            formData.append('cohorte', document.getElementById('reclasificar-cohorte').value);
            formData.append('motivo', document.getElementById('reclasificar-motivo').value);
            
            fetch('<?= site_url('estadia/reclasificar') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalReclasificar')).hide();
                    mostrarExito('Reclasificación guardada exitosamente');
                    cargarDatos(); // Recargar datos
                } else {
                    mostrarError('Error: ' + data.message);
                }
            })
            .catch(error => {
                mostrarError('Error de conexión: ' + error.message);
            });
        }
        
        function exportarDatos(formato) {
            const filtros = new URLSearchParams({
                periodo: document.getElementById('filtro-periodo').value,
                tipo: document.getElementById('filtro-tipo').value,
                cohorte: document.getElementById('filtro-cohorte').value
            });
            
            let url;
            switch(formato) {
                case 'csv':
                    url = '<?= site_url('estadia/exportCsv') ?>?' + filtros.toString();
                    break;
                case 'excel':
                    url = '<?= site_url('estadia/exportExcel') ?>?' + filtros.toString();
                    break;
                case 'pdf':
                    url = '<?= site_url('estadia/exportPdf') ?>?' + filtros.toString();
                    break;
                default:
                    mostrarError('Formato no válido');
                    return;
            }
            
            window.open(url, '_blank');
        }
        
        function testConnection() {
            fetch('<?= site_url('estadia/test-conexion') ?>')
            .then(response => response.json())
            .then(data => {
                const alertDiv = document.getElementById('connectionAlert');
                
                if (data.success) {
                    alertDiv.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show">
                            <strong>✓ Conexión exitosa</strong><br>
                            Base de datos: ${data.database}<br>
                            Vista reporte_estadia: ${data.vista_exists ? '✓ Encontrada' : '✗ No encontrada'}<br>
                            Registros de muestra: ${data.sample_count}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                } else {
                    alertDiv.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>✗ Error de conexión</strong><br>
                            ${data.message}<br>
                            <small>${data.suggestion}</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                }
                
                alertDiv.style.display = 'block';
                setTimeout(() => {
                    alertDiv.style.display = 'none';
                }, 8000);
            })
            .catch(error => {
                mostrarError('Error al probar conexión: ' + error.message);
            });
        }
        
        function mostrarError(mensaje) {
            const alertDiv = document.getElementById('connectionAlert');
            alertDiv.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong>Error:</strong> ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            alertDiv.style.display = 'block';
            setTimeout(() => alertDiv.style.display = 'none', 5000);
        }
        
        function mostrarExito(mensaje) {
            const alertDiv = document.getElementById('connectionAlert');
            alertDiv.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>Éxito:</strong> ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            alertDiv.style.display = 'block';
            setTimeout(() => alertDiv.style.display = 'none', 3000);
        }
    </script>
</body>
</html>
