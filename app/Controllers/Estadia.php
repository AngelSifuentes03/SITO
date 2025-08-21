<?php

namespace App\Controllers;

use App\Models\EstadiaModel;
use App\Models\EstadiaOverrideModel;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class Estadia extends Controller
{
    protected $estadiaModel;
    protected $overrideModel;

    public function __construct()
    {
        $this->estadiaModel = new EstadiaModel();
        $this->overrideModel = new EstadiaOverrideModel();
    }

    public function index()
    {
        return view('estadia/inicio');
    }

    public function data()
    {
        try {
            $filters = [
                'periodo' => $this->request->getPost('periodo'),
                'tipo' => $this->request->getPost('tipo'),
                'cohorte' => $this->request->getPost('cohorte')
            ];

            $limit = 500; // Limit to 500 records per request
            $offset = (int)($this->request->getPost('page') ?? 0) * $limit;

            $data = $this->estadiaModel->getData($filters, $limit, $offset);
            $totales = $this->estadiaModel->getTotales($filters);
            $totalRecords = $this->estadiaModel->getCount($filters);

            return $this->response->setJSON([
                'success' => true,
                'data' => $data,
                'totales' => $totales,
                'pagination' => [
                    'total_records' => $totalRecords,
                    'current_page' => (int)($this->request->getPost('page') ?? 0),
                    'per_page' => $limit,
                    'total_pages' => ceil($totalRecords / $limit)
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al cargar datos: ' . $e->getMessage()
            ]);
        }
    }

    public function reclasificar()
    {
        try {
            $matricula = $this->request->getPost('matricula');
            $periodo = $this->request->getPost('periodo');
            $tipo = $this->request->getPost('tipo');
            $cohorte = $this->request->getPost('cohorte');
            $motivo = $this->request->getPost('motivo');

            $this->overrideModel->upsertOverride($matricula, $periodo, $tipo, $cohorte, $motivo);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Reclasificación guardada exitosamente'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al reclasificar: ' . $e->getMessage()
            ]);
        }
    }

    public function exportCsv()
    {
        try {
            $filters = [
                'periodo' => $this->request->getGet('periodo'),
                'tipo' => $this->request->getGet('tipo'),
                'cohorte' => $this->request->getGet('cohorte')
            ];

            $filename = 'estadias_' . date('Y-m-d_H-i-s') . '.csv';
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            header('Pragma: public');
            
            // Open output stream directly
            $output = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($output, "\xEF\xBB\xBF");
            
            // Write headers
            fputcsv($output, ['Matrícula', 'Nombre Completo', 'Carrera', 'Generación', 'Corte', 'Tipo Matrícula', 'Cohorte']);
            
            // Get data in batches to avoid memory issues
            $batchSize = 500;
            $maxRecords = 1000; // Export up to 1000 records
            $offset = 0;
            $totalProcessed = 0;
            
            do {
                $batchData = $this->estadiaModel->getData($filters, $batchSize, $offset);
                
                foreach ($batchData as $row) {
                    if ($totalProcessed >= $maxRecords) break 2;
                    
                    fputcsv($output, [
                        $row['matricula'],
                        $row['nombre_completo'],
                        $row['carrera'],
                        $row['generacion'],
                        $row['corte'],
                        $row['tipo_matricula'],
                        $row['cohorte'] ? 'Cohorte' : 'No Cohorte'
                    ]);
                    
                    $totalProcessed++;
                }
                
                $offset += $batchSize;
                
            } while (count($batchData) === $batchSize && $totalProcessed < $maxRecords);
            
            // Add totals section
            fputcsv($output, []); // Empty row
            fputcsv($output, ['TOTALES']);
            
            $totales = $this->estadiaModel->getTotales($filters);
            fputcsv($output, ['Total Oficial', $totales['oficial']]);
            fputcsv($output, ['Total Extemporánea', $totales['extra']]);
            fputcsv($output, ['Total Cohorte', $totales['cohorte']]);
            fputcsv($output, ['Total No Cohorte', $totales['no_cohorte']]);
            fputcsv($output, ['Total Absoluto', min($totales['total'], $maxRecords)]);
            
            fclose($output);
            
            exit();
                
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al exportar CSV: ' . $e->getMessage()
            ]);
        }
    }

    public function exportExcel()
    {
        try {
            $filters = [
                'periodo' => $this->request->getGet('periodo'),
                'tipo' => $this->request->getGet('tipo'),
                'cohorte' => $this->request->getGet('cohorte')
            ];

            $data = $this->estadiaModel->getData($filters, 1000); // Reduced from 2000 to 1000
            $totales = $this->estadiaModel->getTotales($filters);

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Título
            $sheet->setCellValue('A1', 'Reporte de Estadías');
            $sheet->mergeCells('A1:G1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
            
            // Encabezados
            $headers = ['Matrícula', 'Nombre Completo', 'Carrera', 'Generación', 'Corte', 'Tipo Matrícula', 'Cohorte'];
            $sheet->fromArray($headers, null, 'A3');
            $sheet->getStyle('A3:G3')->getFont()->setBold(true);
            
            // Datos
            $row = 4;
            foreach ($data as $item) {
                $sheet->fromArray([
                    $item['matricula'],
                    $item['nombre_completo'],
                    $item['carrera'],
                    $item['generacion'],
                    $item['corte'],
                    $item['tipo_matricula'],
                    $item['cohorte'] ? 'Cohorte' : 'No Cohorte'
                ], null, 'A' . $row);
                $row++;
            }
            
            // Totales
            $row += 2;
            $sheet->setCellValue('A' . $row, 'TOTALES');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            $sheet->setCellValue('A' . $row, 'Total Oficial: ' . $totales['oficial']);
            $row++;
            $sheet->setCellValue('A' . $row, 'Total Extemporánea: ' . $totales['extra']);
            $row++;
            $sheet->setCellValue('A' . $row, 'Total Cohorte: ' . $totales['cohorte']);
            $row++;
            $sheet->setCellValue('A' . $row, 'Total No Cohorte: ' . $totales['no_cohorte']);
            $row++;
            $sheet->setCellValue('A' . $row, 'Total Absoluto: ' . min($totales['total'], 1000));
            
            // Autoajustar columnas
            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            $filename = 'estadias_' . date('Y-m-d_H-i-s') . '.xlsx';
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            header('Pragma: public');
            
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            
            exit();
                
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al exportar Excel: ' . $e->getMessage()
            ]);
        }
    }

    public function exportPdf()
    {
        try {
            $filters = [
                'periodo' => $this->request->getGet('periodo'),
                'tipo' => $this->request->getGet('tipo'),
                'cohorte' => $this->request->getGet('cohorte')
            ];

            $data = $this->estadiaModel->getData($filters, 300); // Reduced from 1000 to 300
            $totales = $this->estadiaModel->getTotales($filters);

            $html = view('estadia/pdf_template', [
                'data' => $data,
                'totales' => $totales,
                'filters' => $filters
            ]);

            $options = new Options();
            $options->set('defaultFont', 'Arial');
            $options->set('isRemoteEnabled', true);
            $options->set('chroot', sys_get_temp_dir());
            
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            
            $filename = 'estadias_' . date('Y-m-d_H-i-s') . '.pdf';
            
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            header('Pragma: public');
            
            echo $dompdf->output();
            
            exit();
                
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al exportar PDF: ' . $e->getMessage()
            ]);
        }
    }

    public function testConexion()
    {
        try {
            $db = \Config\Database::connect();
            
            // Test básico de conexión
            $query = $db->query("SELECT 1 as test");
            $result = $query->getRow();
            
            if (!$result) {
                throw new \Exception('No se pudo ejecutar consulta de prueba');
            }
            
            // Test de la vista reporte_estadia
            $vistaExists = false;
            $columns = [];
            $sampleData = [];
            
            try {
                $query = $db->query("SELECT TOP 5 * FROM reporte_estadia");
                $sampleData = $query->getResultArray();
                $vistaExists = true;
                
                if (!empty($sampleData)) {
                    $columns = array_keys($sampleData[0]);
                }
            } catch (\Exception $e) {
                $vistaExists = false;
            }
            
            return $this->response->setJSON([
                'success' => true,
                'connection' => 'OK',
                'database' => $db->getDatabase(),
                'vista_exists' => $vistaExists,
                'columns' => $columns,
                'sample_count' => count($sampleData),
                'sample_data' => array_slice($sampleData, 0, 3), // Solo 3 filas para no saturar
                'message' => 'Conexión exitosa a SQL Server'
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'connection' => 'ERROR',
                'message' => $e->getMessage(),
                'suggestion' => 'Verifica las credenciales en .env y que el driver SQLSRV esté habilitado'
            ]);
        }
    }
}
