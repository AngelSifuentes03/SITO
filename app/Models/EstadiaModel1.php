<?php namespace App\Models;

use CodeIgniter\Model;

class EstadiaModel extends Model
{
    protected $table = 'reporte_estadia';
    protected $returnType = 'array';

    protected $allowedFields = [
        'matricula', 'nombre_completo', 'cve_alumno', 'fecha_ingreso', 'matricula_inicial', 'corte',
        'status', 'cve_ciudad', 'cve_plan', 'duracion_anios', 'no_cuatrimestres',
        'generacion', 'Expr1', 'apellido_paterno', 'apellido_materno', 'mail',
        'movil', 'curp', 'sexo', 'fecha_nacimiento', 'status_academico',
        'periodo_inicio', 'cve_carrera', 'carrera', 'abreviatura', 'nivel',
        'nombre_subes'
    ];
}
