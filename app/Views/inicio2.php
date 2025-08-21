<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITO - Sistema de Información</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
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

        /* Filter Tabs */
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

        .status-tag.oficial {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .status-tag.extra {
            background: #fff3e0;
            color: #f57c00;
            border: 1px solid #ffcc02;
        }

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

        .custom-table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Animations */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive adjustments */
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
    <!-- Header using Bootstrap Navbar -->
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
                <span class="user-name me-3">ANGEL EDUARDO LOPEZ SIFUENTES</span>
                <button class="btn btn-link text-muted">→</button>
            </div>
        </div>
    </nav>

    <!-- Sidebar using Bootstrap -->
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
                <li class="nav-item" id="reportesMenuItem" style="display: none;">
                    <a class="nav-link" href="#" data-target="reportes">
                        <span class="menu-icon">📋</span>
                        <span>Reportes</span>
                        <span class="menu-arrow">▶</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Default Panel -->
        <div class="content-panel active" id="defaultPanel">
            <div class="text-center mb-5">
                <h1 class="display-5 mb-3">Servicios de forma directa</h1>
                <p class="lead text-muted">Generales</p>
            </div>
            
            <!-- Services Grid using Bootstrap Grid -->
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

            <div class="text-center">
                <button class="btn btn-reportes" id="btnReportes">Reportes</button>
            </div>
        </div>

        <form method="get" action="<?= base_url('estadia') ?>">
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="mb-3">Filtros</h4>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Buscar</label>
                        <input type="text" name="buscar" class="form-control custom-form-control"
                            placeholder="Nombre, matrícula o carrera" value="<?= esc($buscar ?? '') ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Cuatrimestre</label>
                        <select name="corte" class="form-select custom-form-control">
                            <option value="">Todos</option>
                            <option value="ENE-ABR" <?= ($corte ?? '') == 'ENE-ABR' ? 'selected' : '' ?>>ENE-ABR</option>
                            <option value="MAY-AGO" <?= ($corte ?? '') == 'MAY-AGO' ? 'selected' : '' ?>>MAY-AGO</option>
                            <option value="SEP-DIC" <?= ($corte ?? '') == 'SEP-DIC' ? 'selected' : '' ?>>SEP-DIC</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Oficial / Extra</label>
                        <select name="status" class="form-select custom-form-control">
                            <option value="">Todos</option>
                            <option value="OFICIAL" <?= ($status ?? '') == 'OFICIAL' ? 'selected' : '' ?>>OFICIAL</option>
                            <option value="EXTRA" <?= ($status ?? '') == 'EXTRA' ? 'selected' : '' ?>>EXTRA</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Período</label>
                        <select name="generacion" class="form-select custom-form-control">
                            <option value="">Todos</option>
                            <?php for ($anio = 2025; $anio >= 2013; $anio--): ?>
                                <option value="<?= $anio ?>" <?= ($generacion ?? '') == $anio ? 'selected' : '' ?>>
                                    <?= $anio ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
                    <a href="<?= base_url('estadia') ?>" class="btn btn-secondary">Limpiar</a>
                    <button type="button" onclick="downloadCSV()" class="btn btn-success">Exportar a CSV</button>
                </div>

                <?php if (isset($total)): ?>
                    <p class="mt-3"><strong>Total de resultados:</strong> <?= $total ?></p>
                <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- TABLA DE RESULTADOS -->
    <?php if (!empty($matriculas)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre completo</th>
                        <th>Carrera</th>
                        <th>Generación</th>
                        <th>Corte</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matriculas as $row): ?>
                        <tr>
                            <td><?= esc($row['matricula']) ?></td>
                            <td><?= esc($row['nombre_completo']) ?></td>
                            <td><?= esc($row['carrera']) ?></td>
                            <td><?= esc($row['generacion']) ?></td>
                            <td><?= esc($row['corte']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No se encontraron resultados con los filtros aplicados.</div>
    <?php endif; ?>

    <?php if (isset($totalGeneral)): ?>
            <div class="mt-4">
                <div class="alert alert-primary text-center">
                    <strong>Inicial:</strong> <?= esc($totalOficial) ?> &nbsp;
                    <strong>Extra:</strong> <?= esc($totalExtra) ?> &nbsp;
                    <strong>Absoluto:</strong> <?= esc($totalGeneral) ?>
                </div>
            </div>
        <?php endif; ?>

    <script>
            function downloadCSV() {
                const params = new URLSearchParams(window.location.search);
                window.location.href = "<?= base_url('estadia/exportarCSV') ?>?" + params.toString();
            }
    </script>

        <!-- Other Panels -->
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
            
            <?php if (isset($matriculas) && count($matriculas) > 0): ?>
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Matrícula</th>
                                <th>Nombre completo</th>
                                <th>Carrera</th>
                                <th>Generación</th>
                                <th>Corte</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matriculas as $row): ?>
                                <tr>
                                    <td><?= esc($row['matricula']) ?></td>
                                    <td><?= esc($row['nombre_comp']) ?></td>
                                    <td><?= esc($row['carrera']) ?></td>
                                    <td><?= esc($row['generacion']) ?></td>
                                    <td><?= esc($row['corte']) ?></td>
                                    <td><?= esc($row['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-2">
                    <button class="btn btn-success" onclick="downloadCSV()">Exportar a CSV</button>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-4">No se encontraron resultados con los filtros aplicados.</div>
            <?php endif; ?>
        </div>

        <script>
            function downloadCSV() {
                window.location.href = "<?= base_url('estadia/exportarCSV') ?>";
            }
        </script>

        <script>
            function limpiarFiltrosYBuscar() {
                const form = document.querySelector('form');
                if (!form) return;

                // Limpiar campos de texto y selects
                form.querySelectorAll('input[name], select[name]').forEach(el => {
                    el.value = '';
                });

                form.submit(); // Enviar formulario
            }
        </script>


    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const sidebarLinks = document.querySelectorAll('.sidebar-menu .nav-link');
            const contentPanels = document.querySelectorAll('.content-panel');
            const btnReportes = document.getElementById('btnReportes');
            const reportesMenuItem = document.getElementById('reportesMenuItem');
            const tabLinks = document.querySelectorAll('.filter-tabs .nav-link');

            // Sidebar navigation
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-target');
                    
                    // Remove active class from all links
                    sidebarLinks.forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all content panels
                    contentPanels.forEach(panel => panel.classList.remove('active'));
                    
                    // Show target panel
                    const targetPanel = document.getElementById(target + 'Panel');
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }
                });
            });

            // Reportes button functionality
            btnReportes.addEventListener('click', function() {
                // Show reportes menu item
                reportesMenuItem.style.display = 'block';
                
                // Activate reportes panel
                sidebarLinks.forEach(link => link.classList.remove('active'));
                reportesMenuItem.querySelector('.nav-link').classList.add('active');
                
                contentPanels.forEach(panel => panel.classList.remove('active'));
                document.getElementById('reportesPanel').classList.add('active');
                
                // Add animation effect
                reportesMenuItem.style.animation = 'slideInLeft 0.5s ease-out';
            });

            // Tab functionality
            tabLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all tabs
                    tabLinks.forEach(tab => tab.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                });
            });

            // Table filtering functionality
            const filterInputs = document.querySelectorAll('.custom-form-control');
            filterInputs.forEach(input => {
                input.addEventListener('change', filterTable);
                input.addEventListener('keyup', function() {
                    if (this.type === 'text') {
                        filterTable();
                    }
                });
            });

            function filterTable() {
                const searchTerm = document.querySelector('input.custom-form-control').value.toLowerCase();
                const selects = document.querySelectorAll('select.custom-form-control');
                const cuatrimestreFilter = selects[0].value;
                const tipoFilter = selects[1].value;
                const periodoFilter = selects[2].value;
                
                const tableRows = document.querySelectorAll('.custom-table tbody tr');
                
                tableRows.forEach(row => {
                    const matricula = row.cells[0].textContent.toLowerCase();
                    const nombre = row.cells[1].textContent.toLowerCase();
                    const generacion = row.cells[2].textContent;
                    const tipo = row.cells[3].textContent.toLowerCase();
                    
                    let showRow = true;
                    
                    // Search filter
                    if (searchTerm && !matricula.includes(searchTerm) && !nombre.includes(searchTerm)) {
                        showRow = false;
                    }
                    
                    // Tipo filter
                    if (tipoFilter !== 'Todos' && !tipo.includes(tipoFilter.toLowerCase())) {
                        showRow = false;
                    }
                    
                    // Periodo filter
                    if (periodoFilter !== 'Todos' && generacion !== periodoFilter) {
                        showRow = false;
                    }
                    
                    row.style.display = showRow ? '' : 'none';
                });
                
                updateTableSummary();
            }

            function updateTableSummary() {
                const visibleRows = document.querySelectorAll('.custom-table tbody tr:not([style*="display: none"])');
                let oficialCount = 0;
                let extraCount = 0;
                
                visibleRows.forEach(row => {
                    const tipo = row.cells[3].textContent.toLowerCase();
                    if (tipo.includes('oficial')) {
                        oficialCount++;
                    } else if (tipo.includes('extra')) {
                        extraCount++;
                    }
                });
                
                const totalCount = oficialCount + extraCount;
                
                // Update summary display
                const summaryDiv = document.querySelector('.card-body .d-flex:last-child');
                summaryDiv.innerHTML = `
                    <span class="text-muted">Oficial: <strong class="text-dark">${oficialCount}</strong></span>
                    <span class="text-muted">Extra: <strong class="text-dark">${extraCount}</strong></span>
                    <span class="text-muted">Absoluta: <strong class="text-dark">${totalCount}</strong></span>
                `;
            }

            // Service card click handlers
            const serviceCards = document.querySelectorAll('.service-card');
            serviceCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
        });

        //BOTON PROGRAMACION
        function downloadCSV() {
        let csv = "Matrícula,Nombre,Generación,Tipo\n";
        const rows = document.querySelectorAll("#tabla tbody tr");

        rows.forEach(row => {
            if (row.style.display !== "none") { // Solo las visibles (filtradas)
            const cols = row.querySelectorAll("td");
            const line = Array.from(cols).map(td => `"${td.textContent.trim()}"`).join(",");
            csv += line + "\n";
            }
        });

        const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.download = "alumnos_filtrados.csv";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        }

    </script>
</body>
</html>
