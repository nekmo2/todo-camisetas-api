<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use Illuminate\Http\Request;
use Exception;

class CamisetaController extends Controller
{
    /*
    |----------------------------------------
    | GET /camisetas
    |----------------------------------------
    */
    public function index()
    {
        try {
            $camisetas = Camiseta::with('tallas')->get();

            return response()->json([
                'status' => 'success',
                'data' => $camisetas
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener camisetas'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | GET /camisetas/{id}
    |----------------------------------------
    */
    public function show($id)
    {
        try {
            $camiseta = Camiseta::with('tallas')->find($id);

            if (!$camiseta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Camiseta no encontrada'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'camiseta' => $camiseta,
                    'precio_final' => $camiseta->getPrecioFinal()
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener camiseta'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | POST /camisetas
    |----------------------------------------
    */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'titulo' => 'required',
                'precio' => 'required|numeric'
            ]);

            $camiseta = Camiseta::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Camiseta creada',
                'data' => $camiseta
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear camiseta'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | PUT /camisetas/{id}
    |----------------------------------------
    */
    public function update(Request $request, $id)
    {
        try {

            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Camiseta no encontrada'
                ], 404);
            }

            $camiseta->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Camiseta actualizada',
                'data' => $camiseta
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Error al actualizar camiseta'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | DELETE /camisetas/{id}
    |----------------------------------------
    */
    public function destroy($id)
    {
        try {

            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Camiseta no encontrada'
                ], 404);
            }

            $camiseta->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Camiseta eliminada (soft delete)'
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Error al eliminar camiseta'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | GET /camisetas/{id}/tallas
    |----------------------------------------
    */
    public function tallas($id)
    {
        try {

            $camiseta = Camiseta::with('tallas')->find($id);

            if (!$camiseta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Camiseta no encontrada'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $camiseta->tallas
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
    | POST /camisetas/{id}/tallas
    |----------------------------------------
    */
    public function agregarTalla(Request $request, $id)
    {
        try {

            $camiseta = Camiseta::find($id);

            if (!$camiseta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Camiseta no encontrada'
                ], 404);
            }

            $request->validate([
                'talla_id' => 'required|exists:tallas,id'
            ]);

            $camiseta->tallas()->syncWithoutDetaching([
                $request->talla_id
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Talla asociada correctamente'
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Error al asociar talla'
            ], 500);
        }
    }
}
