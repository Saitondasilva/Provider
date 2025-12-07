<?php

namespace App\Builders;

use Illuminate\Http\Request;
use App\Builders\EvidenciaBuilder;

class EvidenciaDirector
{
    public function buildFromRequest(EvidenciaBuilder $builder, Request $request)
    {
        return $builder
            ->setIdRegisto($request->id_registo)
            ->setTipo($request->tipo)
            ->setCaminho($request->caminho)
            ->setObservacao($request->observacao)
            ->build();
    }
}
