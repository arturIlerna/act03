<?php

namespace App\Http\Controllers;

use App\Models\Dueno;
use Illuminate\Http\Request;

class DuenoController extends Controller
{
    // funcion para poder almacenar
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string'
        ]);

        $dueno = Dueno::create($request->all());
        return response()->json($dueno, 201);
    }
    
    // funcion para ver la lista
    public function index()
    {
        return response()->json(Dueno::all(), 200);
    }

    public function destroy($id)
    {
        $dueno = Dueno::find($id); // buscamos al dueño enviado por la url con el id

        if (!$dueno){
            // mostramos error 404 si no existe
            return response()->json(['error' => 'Dueño no encontrado'], 404);
        }

        $dueno->delete(); // al elimina al dueño se eliminan los animales en cascada
        
        return response()->json(['message' => 'Dueño y sus animales se han eliminado correctamente'], 200);

    }
}