<?php

namespace App\Http\Controllers;

use App\Models\Talla;
use Illuminate\Http\Request;
use Exception;

class TallaController extends Controller
{
    /*
    |----------------------------------------
    | GET /tallas
    |----------------------------------------
    */
    public function index()
    {
        try {
            return response()->json([
                'status' => 'success',
                'data' => Talla::all()
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener tallas'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | GET /tallas/{id}
    |----------------------------------------
    */
    public function show($id)
    {
        try {
            $talla = Talla::find($id);

            if (!$talla) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Talla no encontrada'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $talla
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener talla'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | POST /tallas
    |----------------------------------------
    */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|unique:tallas'
            ]);

            $talla = Talla::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Talla creada',
                'data' => $talla
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear talla'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | PUT /tallas/{id}
    |----------------------------------------
    */
    public function update(Request $request, $id)
    {
        try {
            $talla = Talla::find($id);

            if (!$talla) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Talla no encontrada'
                ], 404);
            }

            $talla->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Talla actualizada',
                'data' => $talla
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al actualizar talla'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | DELETE /tallas/{id}
    |----------------------------------------
    */
    public function destroy($id)
    {
        try {
            $talla = Talla::find($id);

            if (!$talla) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Talla no encontrada'
                ], 404);
            }

            $talla->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Talla eliminada'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al eliminar talla'
            ], 500);
        }
    }
}
