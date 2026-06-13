<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Coche;
use App\Models\Revision;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    //punto 2.1

    public function verRevisiones(){
        $coche = Coche::find(7);
        return $coche->revisiones;
    }

    public function verCliente(){
        $coche = Coche::find(7);
        return $coche->cliente;
    }

    public function verCoches(){
        return Coche::all();
    }

    //buscar cliente por id con lista de coche y revisiones
    public function buscarCliente($id){
        return Cliente::with([
            'coches',
            'coches.revisiones'
        ])->find($id);
    }
    
    //2.2
    public function consultaAnidada(){
        $cliente = Cliente::with([
            'coches',
            'coches.revisiones'
        ])->get();
        return '<pre>' .json_encode($cliente, JSON_PRETTY_PRINT) .'</pre>';
    }
}
