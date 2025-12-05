<?php

namespace App\Http\Controllers;

use App\Models\Subasta;
use App\Models\Oferta;
use Illuminate\Http\Request;

class OfertaController extends Controller
{
    public function index($subastaId)
    {
        $subasta = Subasta::find($subastaId);

        if (!$subasta) {
            return response()->json(['error' => 'Subasta no encontrada'], 404);
        }

        $ofertas = $subasta->ofertas()
            ->orderBy('monto', 'desc')
            ->get()
            ->map(function ($oferta) {
                return [
                    'id' => $oferta->id,
                    'dni' => $oferta->dni,
                    'monto' => (float) $oferta->monto,
                    'created_at' => $oferta->created_at,
                ];
            });

        return response()->json($ofertas);
    }

    public function store(Request $request, $subastaId)
    {
        $subasta = Subasta::find($subastaId);

        if (!$subasta) {
            return response()->json(['error' => 'Subasta no encontrada'], 404);
        }

        $validated = $request->validate([
            'dni' => 'required|string|max:20',
            'monto' => 'required|numeric|min:0.01',
        ]);

        $ofertaMaxima = $subasta->getOfertaMaximaAttribute();

        if ($validated['monto'] <= $ofertaMaxima) {
            return response()->json([
                'error' => 'La oferta debe ser mayor a la oferta anterior o al precio inicial',
                'oferta_minima_requerida' => (float) $ofertaMaxima + 0.01
            ], 422);
        }

        $oferta = new Oferta($validated);
        $oferta->subasta_id = $subastaId;
        $oferta->save();

        return response()->json([
            'message' => 'Oferta realizada exitosamente',
            'data' => [
                'id' => $oferta->id,
                'dni' => $oferta->dni,
                'monto' => (float) $oferta->monto,
                'created_at' => $oferta->created_at,
            ]
        ], 201);
    }

    public function listadoTotal()
    {
        $ofertas = Oferta::with('subasta')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($oferta) {
                return [
                    'id' => $oferta->id,
                    'subasta_id' => $oferta->subasta_id,
                    'subasta_nombre' => $oferta->subasta->nombre_vendedor,
                    'dni' => $oferta->dni,
                    'monto' => (float) $oferta->monto,
                    'created_at' => $oferta->created_at,
                ];
            });

        return response()->json($ofertas);
    }
}
