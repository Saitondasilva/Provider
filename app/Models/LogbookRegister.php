<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogbookRegister extends Model
{
    use HasFactory;

    protected $table = 'logbook_register';

    protected $fillable = [
        'id_aluno',
        'id_uc',
        'data_registo',
        'descricao_atividade',
        'objetivo_resumido',
        'enviado_envira',
        'data_envio',
    ];

    protected $casts = [
        'data_registo' => 'date',
        'data_envio' => 'date',
    ];
}
