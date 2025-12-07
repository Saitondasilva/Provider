<?php

namespace App\Http\Controllers;

use App\Models\Evidencia;
use Illuminate\Http\Request;
use App\Builders\EvidenciaBuilder;
use App\Builders\EvidenciaDirector;

class EvidenciaController extends Controller
{
    public function index()
    {
        return response()->json(Evidencia::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_registo' => 'required|integer',
            'tipo' => 'required|string',
            'caminho' => 'required|string',
            'observacao' => 'required|string',
        ]);

        // Builder + Director GoF
        $builder = new EvidenciaBuilder();
        $director = new EvidenciaDirector();

        $evidencia = $director->buildFromRequest($builder, $request);

        // Salva o produto final
        $evidencia->save();

        return response()->json($evidencia, 201);
    }

    public function show($id)
    {
        return response()->json(Evidencia::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $ev = Evidencia::findOrFail($id);
        $ev->update($request->all());
        return response()->json($ev);
    }

    public function destroy($id)
    {
        $ev = Evidencia::findOrFail($id);
        $ev->delete();
        return response()->json(null, 204);
    }
}

