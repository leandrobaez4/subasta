<?php

namespace App\Http\Controllers;

use App\Models\Subasta;
use Illuminate\Http\Request;

class SubastaController extends Controller
{
    public function index()
    {
        $subastas = Subasta::with('ofertas')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($subasta) {
                return [
                    'id' => $subasta->id,
                    'nombre_vendedor' => $subasta->nombre_vendedor,
                    'descripcion' => $subasta->descripcion,
                    'precio_inicial' => (float) $subasta->precio_inicial,
                    'fecha_realizacion' => $subasta->fecha_realizacion,
                    'oferta_maxima' => (float) $subasta->getOfertaMaximaAttribute(),
                    'cantidad_ofertas' => $subasta->ofertas->count(),
                    'ganador' => $subasta->getGanadorAttribute(),
                    'created_at' => $subasta->created_at,
                ];
            });

        return response()->json($subastas);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_vendedor' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio_inicial' => 'required|numeric|min:0.01',
            'fecha_realizacion' => 'required|date_format:Y-m-d\TH:i',
        ]);

        $subasta = Subasta::create($validated);

        return response()->json([
            'message' => 'Subasta creada exitosamente',
            'data' => [
                'id' => $subasta->id,
                'nombre_vendedor' => $subasta->nombre_vendedor,
                'descripcion' => $subasta->descripcion,
                'precio_inicial' => (float) $subasta->precio_inicial,
                'fecha_realizacion' => $subasta->fecha_realizacion,
                'created_at' => $subasta->created_at,
            ]
        ], 201);
    }

    public function show($id)
    {
        $subasta = Subasta::with('ofertas')->find($id);

        if (!$subasta) {
            return response()->json(['error' => 'Subasta no encontrada'], 404);
        }

        return response()->json([
            'id' => $subasta->id,
            'nombre_vendedor' => $subasta->nombre_vendedor,
            'descripcion' => $subasta->descripcion,
            'precio_inicial' => (float) $subasta->precio_inicial,
            'fecha_realizacion' => $subasta->fecha_realizacion,
            'oferta_maxima' => (float) $subasta->getOfertaMaximaAttribute(),
            'cantidad_ofertas' => $subasta->ofertas->count(),
            'ganador' => $subasta->getGanadorAttribute(),
            'created_at' => $subasta->created_at,
        ]);
    }
}
