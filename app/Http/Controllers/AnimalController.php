<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AnimalController extends Controller
{
    // listar animakles
    public function index()
    {
        return response()->json(Animal::all(), 200);
    }
    // nuevo registro
    public function store(Request $request)
    {
        // gestionar errores, validar datos
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255', // no puede estar vacio
            'tipo' => 'required|in:perro,gato,hámster,conejo', // desplegable
            'peso' => 'required|numeric', 
            'enfermedad' => 'required|string',
            'dueno_id' => 'required|exists:duenos,id_persona' // tiene que haber dueño
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Datos inválidos', 'detalles' => $validator->errors()], 400);
        }

        try {
            $animal = Animal::create($request->all());
            return response()->json($animal, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al guardar en la base de datos'], 500);
        }
    }

    // mostrar un animal en especifico
    public function show($id)
    {
        $animal = Animal::find($id);
        if (!$animal) {
            return response()->json(['error' => 'Animal no encontrado'], 404);
        }
        return response()->json($animal, 200);
    }

    // actulizar info registro
    public function update(Request $request, $id)
    {
        $animal = Animal::find($id);
        if (!$animal) {
            return response()->json(['error' => 'Animal no encontrado'], 404);
        }

        $animal->update($request->all());
        return response()->json($animal, 200);
    }

    // eliminar info de un registro
    public function destroy($id)
    {
        $animal = Animal::find($id);
        if (!$animal) {
            return response()->json(['error' => 'Animal no encontrado'], 404);
        }

        $animal->delete();
        return response()->json(['message' => 'Animal dado de alta (eliminado) correctamente'], 200);
    }
}