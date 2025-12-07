<?php

namespace App\Builders;

use App\Models\Aluno;

class AlunoBuilder
{
    private $nome;
    private $email;
    private $numero_aluno;

    public function setNome(string $nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setNaluno(int $numero_aluno): self
    {
        $this->numero_aluno = $numero_aluno;
        return $this;
    }

    public function build(): Aluno
    {
        return Aluno::create([
            'nome' => $this->nome,
            'email' => $this->email,
            'numero_aluno' => $this->numero_aluno,
        ]);
    }
}
