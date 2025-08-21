<?php

namespace App\Controllers;

use App\Models\EstadiaModel;

class Estadia extends BaseController
{
    public function index()
        {
        $model = new EstadiaModel();
        $builder = $model;

        // Obtener filtros
        $cuatrimestre = $this->request->getGet('cuatrimestre');
        $tipo         = $this->request->getGet('tipo');
        $periodo      = $this->request->getGet('periodo');
        $buscar       = $this->request->getGet('buscar');

        // Filtros de búsqueda
        if (!empty($cuatrimestre)) {
            $builder->like('fecha_ingreso', $cuatrimestre);
        }

        if (!empty($tipo)) {
            if (strtolower($tipo) === 'oficial') {
                $builder->where('matricula_inicial', 'Matrícula Oficial');
            } elseif (strtolower($tipo) === 'extra') {
                $builder->where('matricula_inicial', 'Matrícula Extemporánea');
            }
        }

        if (!empty($periodo) && preg_match('/^\d{4}$/', $periodo)) {
            $builder->like('fecha_ingreso', $periodo);
        }

        if (!empty($buscar)) {
            $builder->groupStart()
                ->like('matricula', $buscar)
                ->orLike('nombre_completo', $buscar)
                ->orLike('carrera', $buscar)
            ->groupEnd();
        }

        $matriculasFiltradas = $builder->findAll();

        // Conteos
        $totalOficial = 0;
        $totalExtra = 0;
        foreach ($matriculasFiltradas as $row) {
            if (isset($row['matricula_inicial'])) {
                if (trim($row['matricula_inicial']) === 'Matrícula Oficial') {
                    $totalOficial++;
                } elseif (trim($row['matricula_inicial']) === 'Matrícula Extemporánea') {
                    $totalExtra++;
                }
            }
        }

        $totalGeneral = $totalOficial + $totalExtra;

        return view('inicio', [
            'matriculas'    => $matriculasFiltradas,
            'cuatrimestre'  => $cuatrimestre,
            'tipo'          => $tipo,
            'periodo'       => $periodo,
            'buscar'        => $buscar,
            'totalOficial'  => $totalOficial,
            'totalExtra'    => $totalExtra,
            'totalGeneral'  => $totalGeneral,
        ]);
    }

    public function exportarCSV()
    {
        $model = new EstadiaModel();

        // Obtener filtros desde GET
        $buscar      = $this->request->getGet('buscar');
        $corte       = $this->request->getGet('corte');
        $status      = $this->request->getGet('status');
        $generacion  = $this->request->getGet('generacion');

        // Aplicar filtros igual que en index()
        $builder = $model;

        if (!empty($buscar)) {
            $builder = $builder->groupStart()
                               ->like('matricula', $buscar)
                               ->orLike('nombre_comp', $buscar)
                               ->orLike('carrera', $buscar)
                               ->groupEnd();
        }

        if (!empty($corte)) {
            $builder = $builder->where('corte', $corte);
        }

        if (!empty($status)) {
            if ($status === 'OFICIAL') {
                $builder = $builder->where('matricula_inicial', 'OFICIAL');
            } elseif ($status === 'EXTRA') {
                $builder = $builder->where('matricula_inicial', 'EXTEMPORANEA');
            }
        }

        if (!empty($generacion)) {
            $builder = $builder->where('generacion', $generacion);
        }

        $data = $builder->findAll();

        // Preparar CSV
        header("Content-type: text/csv");
        header("Content-Disposition: attachment; filename=estudiantes_filtrados.csv");
        header("Pragma: no-cache");
        header("Expires: 0");

        $output = fopen("php://output", "w");

        // Encabezados CSV
        fputcsv($output, ['Matricula', 'Nombre Completo', 'Carrera', 'Generacion', 'Corte']);

        // Datos
        foreach ($data as $row) {
            fputcsv($output, [
                $row['matricula'] ?? '',
                $row['nombre_completo'] ?? '',
                $row['carrera'] ?? '',
                $row['generacion'] ?? '',
                $row['corte'] ?? '',
            ]);
        }

        fclose($output);
        exit;
    }
}
