<?php

namespace App\Builders;

use App\Models\UnidadeCur;

class UnidadeCurBuilder
{
    protected $data = [];

    public function setNome(string $nome): self
    {
        $this->data['nome'] = $nome;
        return $this;
    }

    public function setCodigo(string $codigo): self
    {
        $this->data['codigo'] = $codigo;
        return $this;
    }

    public function setDescricao(?string $descricao): self
    {
        $this->data['descricao'] = $descricao;
        return $this;
    }

    public function build(): UnidadeCur
    {
        return UnidadeCur::create($this->data);
    }
}
