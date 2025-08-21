<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Libraries\OverrideStore;

class EstadiaOverrideModel extends Model
{
    protected $table = 'estadia_overrides';
    protected $primaryKey = 'id';
    protected $allowedFields = ['matricula', 'periodo_label', 'tipo_override', 'cohorte_override', 'motivo', 'usuario'];
    protected $useTimestamps = true;
    protected $store;

    public function __construct()
    {
        parent::__construct();
        $this->store = new OverrideStore();
    }

    public function usingDb()
    {
        try {
            $this->db->query("SELECT 1 FROM {$this->table} WHERE 1=0");
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function upsertOverride($matricula, $periodo, $tipo, $cohorte, $motivo, $usuario = 'admin')
    {
        if ($this->usingDb()) {
            return $this->upsertInDb($matricula, $periodo, $tipo, $cohorte, $motivo, $usuario);
        } else {
            return $this->store->upsertOverride($matricula, $periodo, $tipo, $cohorte, $motivo, $usuario);
        }
    }

    public function getAllOverrides()
    {
        if ($this->usingDb()) {
            return $this->getAllFromDb();
        } else {
            return $this->store->getAllOverrides();
        }
    }

    protected function upsertInDb($matricula, $periodo, $tipo, $cohorte, $motivo, $usuario)
    {
        $existing = $this->where('matricula', $matricula)
                        ->where('periodo_label', $periodo)
                        ->first();

        $data = [
            'matricula' => $matricula,
            'periodo_label' => $periodo,
            'tipo_override' => $tipo,
            'cohorte_override' => $cohorte,
            'motivo' => $motivo,
            'usuario' => $usuario
        ];

        if ($existing) {
            return $this->update($existing['id'], $data);
        } else {
            return $this->insert($data);
        }
    }

    protected function getAllFromDb()
    {
        $results = $this->findAll();
        $overrides = [];
        
        foreach ($results as $row) {
            $key = $row['matricula'] . '|' . $row['periodo_label'];
            $overrides[$key] = $row;
        }
        
        return $overrides;
    }
}
