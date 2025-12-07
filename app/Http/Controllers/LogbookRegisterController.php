<?php

namespace App\Http\Controllers;

use App\Models\LogbookRegister;
use Illuminate\Http\Request;

class LogbookRegisterController extends Controller
{
    // Listar todos os registos
    public function index()
    {
        $registos = LogbookRegister::all();
        return response()->json($registos);
    }

    // Criar um novo registo
    public function store(Request $request)
    {
        $request->validate([
            'id_aluno' => 'required|integer',
            'id_uc' => 'required|integer',
            'data_registo' => 'required|date',
            'descricao_atividade' => 'required|string',
            'objetivo_resumido' => 'required|string',
            'enviado_envira' => 'required|string',
            'data_envio' => 'required|date',
        ]);

        $registo = LogbookRegister::create($request->all());
        return response()->json($registo, 201);
    }

    // Mostrar um registo específico
    public function show($id)
    {
        $registo = LogbookRegister::findOrFail($id);
        return response()->json($registo);
    }

    // Atualizar um registo
    public function update(Request $request, $id)
    {
        $registo = LogbookRegister::findOrFail($id);

        $request->validate([
            'id_aluno' => 'sometimes|required|integer',
            'id_uc' => 'sometimes|required|integer',
            'data_registo' => 'sometimes|required|date',
            'descricao_atividade' => 'sometimes|required|string',
            'objetivo_resumido' => 'sometimes|required|string',
            'enviado_envira' => 'sometimes|required|string',
            'data_envio' => 'sometimes|required|date',
        ]);

        $registo->update($request->all());
        return response()->json($registo);
    }

    // Apagar um registo
    public function destroy($id)
    {
        $registo = LogbookRegister::findOrFail($id);
        $registo->delete();
        return response()->json(null, 204);
    }
}
