<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;

class ConexionTest extends Controller
{
    public function index()
    {
        try {
            $db = Database::connect();
            echo "✅ Conexión exitosa a la base de datos.";
        } catch (\Exception $e) {
            echo "❌ Error de conexión: " . $e->getMessage();
        }
    }
}
