<?php

namespace App\Controllers;

use App\Models\AlumnoModel;

class Alumnos extends BaseController
{
    public function index()
    {
        $model = new AlumnoModel();
        $datos['alumnos'] = $model->findAll();

        return view('alumnos_view', $datos);
    }
}
