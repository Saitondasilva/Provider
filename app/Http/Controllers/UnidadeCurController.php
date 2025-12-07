<?php

namespace App\Http\Controllers;

use App\Models\UnidadeCur;
use Illuminate\Http\Request;

class UnidadeCurController extends Controller
{
    // Listar todas as unidades curriculares
    public function VerUC()
    {
        $unidades = UnidadeCur::all();
        return response()->json($unidades);
    }

    // Criar uma nova unidade curricular
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'codigo' => 'required|string|max:50|unique:unidade_cur,codigo',
            'descricao' => 'nullable|string',
        ]);

        $unidade = UnidadeCur::create($request->all());
        return response()->json($unidade, 201);
    }

    // Mostrar uma unidade curricular específica
    public function show($id)
    {
        $unidade = UnidadeCur::findOrFail($id);
        return response()->json($unidade);
    }

    // Atualizar uma unidade curricular
    public function update(Request $request, $id)
    {
        $unidade = UnidadeCur::findOrFail($id);

        $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'codigo' => 'sometimes|required|string|max:50|unique:unidade_cur,codigo,' . $id,
            'descricao' => 'nullable|string',
        ]);

        $unidade->update($request->all());
        return response()->json($unidade);
    }

    // Apagar uma unidade curricular
    public function destroy($id)
    {
        $unidade = UnidadeCur::findOrFail($id);
        $unidade->delete();
        return response()->json(null, 204);
    }
}
