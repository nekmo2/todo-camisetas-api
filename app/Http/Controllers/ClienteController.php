<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Exception;

class ClienteController extends Controller
{
    /*
    |----------------------------------------
    | GET /clientes
    |----------------------------------------
    */
    public function index()
    {
        try {
            $clientes = Cliente::all();

            return response()->json([
                'status' => 'success',
                'data' => $clientes
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener clientes'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | GET /clientes/{id}
    |----------------------------------------
    */
    public function show($id)
    {
        try {
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $cliente
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener cliente'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | POST /clientes
    |----------------------------------------
    */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre_comercial' => 'required',
                'rut' => 'required|unique:clientes',
                'direccion' => 'required',
                'categoria' => 'required',
                'contacto_nombre' => 'required',
                'contacto_email' => 'required|email'
            ]);

            $cliente = Cliente::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Cliente creado',
                'data' => $cliente
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear cliente'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | PUT /clientes/{id}
    |----------------------------------------
    */
    public function update(Request $request, $id)
    {
        try {
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado'
                ], 404);
            }

            $cliente->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Cliente actualizado',
                'data' => $cliente
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al actualizar cliente'
            ], 500);
        }
    }

    /*
    |----------------------------------------
    | DELETE /clientes/{id}
    |----------------------------------------
    */
    public function destroy($id)
    {
        try {
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado'
                ], 404);
            }

            $cliente->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Cliente eliminado (soft delete)'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al eliminar cliente'
            ], 500);
        }
    }
}
