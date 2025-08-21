<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\EstadiaOverrideModel;

class EstadiaModel extends Model
{
    protected $table = 'reporte_estadia';
    protected $allowedFields = ['*'];
    protected $overrideModel;

    public function __construct()
    {
        parent::__construct();
        $this->overrideModel = new EstadiaOverrideModel();
    }

    public function getData($filters = [], $limit = 1000, $offset = 0)
    {
        if (env('app.demo', false)) {
            return $this->getDemoData($filters);
        }

        $builder = $this->db->table($this->table);
        $builder->limit($limit, $offset);
        
        $query = $builder->get(false); // false = unbuffered query
        $data = $query->getResultArray();
        $query->freeResult(); // Free memory immediately
        
        if (empty($data)) {
            return [];
        }
        
        $processedData = $this->processRawData($data);
        
        // Apply filters
        $filteredData = $this->applyFilters($processedData, $filters);
        
        // Apply overrides
        return $this->applyOverrides($filteredData, $filters);
    }

    public function getCount($filters = [])
    {
        if (env('app.demo', false)) {
            return count($this->getDemoData($filters));
        }

        $builder = $this->db->table($this->table);
        return $builder->countAllResults();
    }

    public function getTotales($filters = [])
    {
        $data = $this->getData($filters, 1000); 
        
        $oficial = 0;
        $extra = 0;
        $cohorte = 0;
        $noCohorte = 0;
        
        foreach ($data as $row) {
            if ($row['tipo_matricula'] === 'OFICIAL') {
                $oficial++;
            } else {
                $extra++;
            }
            
            if ($row['cohorte']) {
                $cohorte++;
            } else {
                $noCohorte++;
            }
        }
        
        return [
            'oficial' => $oficial,
            'extra' => $extra,
            'cohorte' => $cohorte,
            'no_cohorte' => $noCohorte,
            'total' => count($data)
        ];
    }

    protected function processRawData($rawData)
    {
        $processed = [];
        
        foreach ($rawData as $row) {
            $processedRow = [];
            
            // Map actual column names to expected names
            $processedRow['matricula'] = $this->getColumnValue($row, ['matricula', 'Matricula', 'MATRICULA']) ?? '';
            $processedRow['nombre_completo'] = $this->getColumnValue($row, ['nombre_completo', 'nombre_comp', 'NombreCompleto', 'NOMBRE_COMPLETO']) ?? '';
            $processedRow['carrera'] = $this->getColumnValue($row, ['carrera', 'Carrera', 'CARRERA']) ?? '';
            
            $processedRow['periodo'] = $this->getColumnValue($row, ['periodo', 'Periodo', 'PERIODO', 'nombre_periodo_inicio']) ?? '';
            
            $processedRow['generacion'] = $this->getColumnValue($row, ['generacion', 'Generacion', 'GENERACION']) ?? '';
            
            $processedRow['status'] = $this->getColumnValue($row, ['status', 'Status', 'STATUS', 'estado', 'Estado', 'ESTADO']) ?? 'Activo';
            
            $processedRow['corte'] = $this->getColumnValue($row, ['corte', 'Corte', 'CORTE']) ?? '';

            // Calculate cuatrimestre_label from fecha_ingreso
            $fechaIngreso = $this->getColumnValue($row, ['fecha_ingreso', 'FechaIngreso', 'FECHA_INGRESO']);
            if ($fechaIngreso) {
                $date = date_create($fechaIngreso);
                if ($date) {
                    $month = (int)date_format($date, 'n');
                    $year = date_format($date, 'Y');
                    
                    if ($month >= 1 && $month <= 4) {
                        $processedRow['cuatrimestre_label'] = "Ene-Abr $year";
                    } elseif ($month >= 5 && $month <= 8) {
                        $processedRow['cuatrimestre_label'] = "May-Ago $year";
                    } else {
                        $processedRow['cuatrimestre_label'] = "Sep-Dic $year";
                    }
                }
            } else {
                $processedRow['cuatrimestre_label'] = 'Sin fecha';
            }
            
            if (empty($processedRow['periodo'])) {
                $processedRow['periodo'] = $processedRow['cuatrimestre_label'];
            }
            
            // Calculate tipo_matricula from matricula_inicial
            $matriculaInicial = $this->getColumnValue($row, ['matricula_inicial', 'MatriculaInicial', 'MATRICULA_INICIAL', 'status']);
            if ($matriculaInicial && stripos($matriculaInicial, 'OFICIAL') !== false) {
                $processedRow['tipo_matricula'] = 'OFICIAL';
            } elseif ($matriculaInicial && stripos($matriculaInicial, 'EXTEMPORANEA') !== false) {
                $processedRow['tipo_matricula'] = 'EXTEMPORANEA';
            } else {
                $processedRow['tipo_matricula'] = 'OFICIAL'; // Default
            }
            
            // Get cohorte from database or calculate
            $cohorteValue = $this->getColumnValue($row, ['cohorte', 'es_cohorte', 'Cohorte', 'COHORTE']);
            if ($cohorteValue !== null) {
                $processedRow['cohorte'] = (bool)($cohorteValue == 1 || strtolower($cohorteValue) == 'true' || strtolower($cohorteValue) == 'cohorte');
            } else {
                $processedRow['cohorte'] = true; // Default
            }
            
            $processed[] = $processedRow;
        }
        
        return $processed;
    }

    protected function getColumnValue($row, $possibleNames)
    {
        foreach ($possibleNames as $name) {
            if (isset($row[$name])) {
                return $row[$name];
            }
        }
        return null;
    }

    protected function applyFilters($data, $filters)
    {
        if (empty($filters)) {
            return $data;
        }
        
        return array_filter($data, function($row) use ($filters) {
            // Filter by periodo
            if (!empty($filters['periodo']) && $filters['periodo'] !== 'Todos') {
                if ($row['cuatrimestre_label'] !== $filters['periodo']) {
                    return false;
                }
            }
            
            // Filter by tipo (will be applied after overrides)
            // Filter by cohorte (will be applied after overrides)
            
            return true;
        });
    }

    protected function applyOverrides($data, $filters = [])
    {
        $overrides = $this->overrideModel->getAllOverrides();
        
        foreach ($data as &$row) {
            // Apply override if exists
            $key = $row['matricula'] . '|' . $row['cuatrimestre_label'];
            if (isset($overrides[$key])) {
                $override = $overrides[$key];
                if ($override['tipo_override']) {
                    $row['tipo_matricula'] = $override['tipo_override'];
                }
                if (isset($override['cohorte_override'])) {
                    $row['cohorte'] = (bool)$override['cohorte_override'];
                }
            }
        }
        
        // Apply post-override filters
        return $this->applyPostFilters($data, $filters);
    }

    protected function applyPostFilters($data, $filters)
    {
        if (!empty($filters['tipo']) && $filters['tipo'] !== 'Todos') {
            $data = array_filter($data, function($row) use ($filters) {
                return $row['tipo_matricula'] === $filters['tipo'];
            });
        }
        
        if (!empty($filters['cohorte']) && $filters['cohorte'] !== 'Todos') {
            $isCohorte = $filters['cohorte'] === 'Cohorte';
            $data = array_filter($data, function($row) use ($isCohorte) {
                return $row['cohorte'] === $isCohorte;
            });
        }
        
        return array_values($data);
    }

    protected function getDemoData($filters)
    {
        $demoData = [
            ['matricula' => '171431', 'nombre_completo' => 'JAIR EDUARDO DAVILA LOPEZ', 'carrera' => 'Ingeniería en Software', 'periodo' => 'Ene-Abr 2025', 'generacion' => '2017', 'status' => 'Activo', 'corte' => 'No Corte', 'cuatrimestre_label' => 'Ene-Abr 2025', 'tipo_matricula' => 'OFICIAL', 'cohorte' => true],
            ['matricula' => '250123', 'nombre_completo' => 'JUAN PABLO DAVILA MORALES', 'carrera' => 'Ingeniería en Redes', 'periodo' => 'Ene-Abr 2025', 'generacion' => '2025', 'status' => 'Activo', 'corte' => 'No Corte', 'cuatrimestre_label' => 'Ene-Abr 2025', 'tipo_matricula' => 'OFICIAL', 'cohorte' => true],
            ['matricula' => '161472', 'nombre_completo' => 'OSCAR ERASMO ZAVALA CASTRO', 'carrera' => 'Ingeniería Industrial', 'periodo' => 'May-Ago 2025', 'generacion' => '2016', 'status' => 'Inactivo', 'corte' => 'No Corte', 'cuatrimestre_label' => 'May-Ago 2025', 'tipo_matricula' => 'EXTEMPORANEA', 'cohorte' => false],
            ['matricula' => '131333', 'nombre_completo' => 'FERNANDO GONZALEZ FLORES', 'carrera' => 'Administración', 'periodo' => 'May-Ago 2025', 'generacion' => '2016', 'status' => 'Activo', 'corte' => 'No Corte', 'cuatrimestre_label' => 'May-Ago 2025', 'tipo_matricula' => 'OFICIAL', 'cohorte' => false],
            ['matricula' => '170550', 'nombre_completo' => 'ALEJANDRA VERONICA SOCORRO SANCHEZ', 'carrera' => 'Contaduría', 'periodo' => 'Sep-Dic 2024', 'generacion' => '2017', 'status' => 'Activo', 'corte' => 'No Corte', 'cuatrimestre_label' => 'Sep-Dic 2024', 'tipo_matricula' => 'EXTEMPORANEA', 'cohorte' => true]
        ];
        
        return $this->applyPostFilters($demoData, $filters);
    }
}
