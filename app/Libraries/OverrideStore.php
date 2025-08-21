<?php

namespace App\Libraries;

class OverrideStore
{
    protected $filePath;

    public function __construct()
    {
        $this->filePath = WRITEPATH . 'estadias_overrides.json';
        $this->ensureFileExists();
    }

    protected function ensureFileExists()
    {
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    public function upsertOverride($matricula, $periodo, $tipo, $cohorte, $motivo, $usuario = 'admin')
    {
        $overrides = $this->getAllOverrides();
        $key = $matricula . '|' . $periodo;
        
        $overrides[$key] = [
            'matricula' => $matricula,
            'periodo_label' => $periodo,
            'tipo_override' => $tipo,
            'cohorte_override' => (int)$cohorte,
            'motivo' => $motivo,
            'usuario' => $usuario,
            'updated_at' => date('c')
        ];
        
        return file_put_contents($this->filePath, json_encode($overrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function getAllOverrides()
    {
        $content = file_get_contents($this->filePath);
        return json_decode($content, true) ?: [];
    }

    public function getOverride($matricula, $periodo)
    {
        $overrides = $this->getAllOverrides();
        $key = $matricula . '|' . $periodo;
        return $overrides[$key] ?? null;
    }

    public function deleteOverride($matricula, $periodo)
    {
        $overrides = $this->getAllOverrides();
        $key = $matricula . '|' . $periodo;
        
        if (isset($overrides[$key])) {
            unset($overrides[$key]);
            return file_put_contents($this->filePath, json_encode($overrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        
        return false;
    }
}
