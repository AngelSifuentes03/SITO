<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estadías</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .filters { margin-bottom: 15px; padding: 10px; background: #f5f5f5; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .totales { margin-top: 20px; }
        .status-oficial { background: #e8f5e8; color: #2e7d32; padding: 2px 6px; border-radius: 4px; }
        .status-extra { background: #fff3e0; color: #f57c00; padding: 2px 6px; border-radius: 4px; }
        .status-cohorte { background: #e3f2fd; color: #1976d2; padding: 2px 6px; border-radius: 4px; }
        .status-no-cohorte { background: #fce4ec; color: #c2185b; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Estadías</h1>
        <p>Sistema de Clasificación y Etiquetado de Alumnos</p>
        <p>Generado el: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <div class="filters">
        <strong>Filtros aplicados:</strong>
        Periodo: <?= $filters['periodo'] ?? 'Todos' ?> | 
        Tipo: <?= $filters['tipo'] ?? 'Todos' ?> | 
        Cohorte: <?= $filters['cohorte'] ?? 'Todos' ?>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Matrícula</th>
                <th>Nombre Completo</th>
                <th>Carrera</th>
                <th>Generación</th>
                <th>Corte</th>
                <th>Tipo</th>
                <th>Cohorte</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= esc($row['matricula']) ?></td>
                <td><?= esc($row['nombre_completo']) ?></td>
                <td><?= esc($row['carrera']) ?></td>
                <td><?= esc($row['generacion']) ?></td>
                <td><?= esc($row['corte']) ?></td>
                <td>
                    <span class="status-<?= $row['tipo_matricula'] === 'OFICIAL' ? 'oficial' : 'extra' ?>">
                        <?= $row['tipo_matricula'] === 'OFICIAL' ? 'Oficial' : 'Extemporánea' ?>
                    </span>
                </td>
                <td>
                    <span class="status-<?= $row['cohorte'] ? 'cohorte' : 'no-cohorte' ?>">
                        <?= $row['cohorte'] ? 'Cohorte' : 'No Cohorte' ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="totales">
        <h3>Resumen de Totales</h3>
        <p><strong>Total Oficial:</strong> <?= $totales['oficial'] ?></p>
        <p><strong>Total Extemporánea:</strong> <?= $totales['extra'] ?></p>
        <p><strong>Total Cohorte:</strong> <?= $totales['cohorte'] ?></p>
        <p><strong>Total No Cohorte:</strong> <?= $totales['no_cohorte'] ?></p>
        <p><strong>Total Absoluto:</strong> <?= $totales['total'] ?></p>
    </div>
</body>
</html>
