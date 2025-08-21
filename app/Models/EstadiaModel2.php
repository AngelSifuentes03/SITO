<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

class EstadiaModel extends Model
{
    protected $table            = 'reporte_estadia'; // Vista en SQL Server
    protected $primaryKey       = 'id'; // Si tu vista no tiene id, no se usará para escritura
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'matricula',
        'nombre_completo',
        'carrera',
        'generacion',
        'corte',
        'matricula_inicial', // requerido
        'fecha_ingreso',
    ];
    protected $useTimestamps    = false;

    public function getData(array $filters): array
    {
        $rows = $this->fetchRows($filters);
        $totals = $this->fetchTotals($filters);

        return [
            'rows'   => $rows,
            'totals' => $totals,
        ];
    }

    protected function builderWithFilters(array $filters): BaseBuilder
    {
        $db = $this->db;
        $builder = $db->table($this->table);

        // Selección de columnas
        $builder->select('matricula, nombre_completo, carrera, generacion, corte, matricula_inicial, fecha_ingreso');

        // Filtro por cuatrimestre (Ene-Abr, May-Ago, Sep-Dic) extraído de fecha_ingreso
        $cuatrimestre = $filters['cuatrimestre'] ?? '';
        if ($cuatrimestre === 'Ene-Abr') {
            $builder->where('DATEPART(month, fecha_ingreso) BETWEEN 1 AND 4', null, false);
        } elseif ($cuatrimestre === 'May-Ago') {
            $builder->where('DATEPART(month, fecha_ingreso) BETWEEN 5 AND 8', null, false);
        } elseif ($cuatrimestre === 'Sep-Dic') {
            $builder->where('DATEPART(month, fecha_ingreso) BETWEEN 9 AND 12', null, false);
        }

        // Filtro por tipo de matrícula (buscando en matricula_inicial)
        $tipo = strtoupper((string) ($filters['tipo'] ?? ''));
        if ($tipo === 'OFICIAL') {
            $builder->like('matricula_inicial', 'OFICIAL', 'both');
        } elseif ($tipo === 'EXTRA') {
            $builder->like('matricula_inicial', 'EXTEMPORANEA', 'both');
        }

        // Filtro por periodo (año de fecha_ingreso)
        $periodo = $filters['periodo'] ?? '';
        if ($periodo !== '' && ctype_digit($periodo)) {
            $builder->where('YEAR(fecha_ingreso)', (int) $periodo);
        }

        // Búsqueda general: matrícula, nombre o carrera
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('matricula', $search, 'both')
                ->orLike('nombre_completo', $search, 'both')
                ->orLike('carrera', $search, 'both')
            ->groupEnd();
        }

        // Orden por nombre
        $builder->orderBy('nombre_completo', 'ASC');

        return $builder;
    }

    protected function fetchRows(array $filters): array
    {
        $builder = $this->builderWithFilters($filters);
        return $builder->get()->getResultArray();
    }

    protected function fetchTotals(array $filters): array
    {
        $builder = $this->builderWithFilters($filters);

        // Reemplazamos la selección por agregados
        $builder->select("
            SUM(CASE WHEN matricula_inicial LIKE '%OFICIAL%' THEN 1 ELSE 0 END) AS total_oficial,
            SUM(CASE WHEN matricula_inicial LIKE '%EXTEMPORANEA%' THEN 1 ELSE 0 END) AS total_extra,
            COUNT(*) AS total_absoluto
        ", false);

        // Importante: limpiar cualquier ordenamiento previo para evitar problemas con agregados
        $builder->resetQuery(); // resetea select/order, volvemos a aplicar filtros
        $builder = $this->builderWithFilters($filters);
        $builder->select("
            SUM(CASE WHEN matricula_inicial LIKE '%OFICIAL%' THEN 1 ELSE 0 END) AS total_oficial,
            SUM(CASE WHEN matricula_inicial LIKE '%EXTEMPORANEA%' THEN 1 ELSE 0 END) AS total_extra,
            COUNT(*) AS total_absoluto
        ", false);

        $row = $builder->get()->getRowArray() ?? [
            'total_oficial'  => 0,
            'total_extra'    => 0,
            'total_absoluto' => 0,
        ];

        return [
            'oficial' => (int) ($row['total_oficial'] ?? 0),
            'extra'   => (int) ($row['total_extra'] ?? 0),
            'total'   => (int) ($row['total_absoluto'] ?? 0),
        ];
    }
}