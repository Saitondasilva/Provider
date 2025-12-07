<?php

namespace App\Builders;

use App\Models\Evidencia;

class EvidenciaBuilder
{
    protected $product;

    public function __construct()
    {
        $this->product = new Evidencia();
    }

    public function setIdRegisto($value)
    {
        $this->product->id_registo = $value;
        return $this;
    }

    public function setTipo($value)
    {
        $this->product->tipo = $value;
        return $this;
    }

    public function setCaminho($value)
    {
        $this->product->caminho = $value;
        return $this;
    }

    public function setObservacao($value)
    {
        $this->product->observacao = $value;
        return $this;
    }

    public function build(): Evidencia
    {
        return $this->product;
    }
}
