<?php

namespace App\Builders;

use App\Models\LogbookRegister;

class LogbookRegisterBuilder
{
    protected $data = [];

    public function setIdAluno(int $idAluno): self
    {
        $this->data['id_aluno'] = $idAluno;
        return $this;
    }

    public function setIdUC(int $idUC): self
    {
        $this->data['id_uc'] = $idUC;
        return $this;
    }

    public function setDataRegisto(string $data): self
    {
        $this->data['data_registo'] = $data;
        return $this;
    }

    public function setDescricaoAtividade(string $descricao): self
    {
        $this->data['descricao_atividade'] = $descricao;
        return $this;
    }

    public function setObjetivoResumido(string $objetivo): self
    {
        $this->data['objetivo_resumido'] = $objetivo;
        return $this;
    }

    public function setEnviadoEnvira(string $enviado): self
    {
        $this->data['enviado_envira'] = $enviado;
        return $this;
    }

    public function setDataEnvio(string $dataEnvio): self
    {
        $this->data['data_envio'] = $dataEnvio;
        return $this;
    }

    public function build(): LogbookRegister
    {
        return LogbookRegister::create($this->data);
    }
}
