<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Builders\AlunoBuilder;
use App\Models\Aluno;

class AlunoController extends Controller
{
    // Cadastrar aluno usando o Builder
    public function cadastrar(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'email' => 'required|email|unique:aluno,email',
            'numero_aluno' => 'required|integer|min:1',
        ]);

        $alunoBuilder = (new AlunoBuilder())
            ->setNome($request->nome)
            ->setEmail($request->email)
            ->setNaluno($request->numero_aluno);

        $aluno = $alunoBuilder->build();

        return response()->json([
            'mensagem' => 'Aluno cadastrado com sucesso!',
            'aluno' => $aluno
        ], 201);
    }

    // Ver todos os alunos
    public function verTodos()
    {
        $alunos = Aluno::all();
        return response()->json($alunos);
    }
}
