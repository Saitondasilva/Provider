<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadeCur extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'unidade_cur';

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'nome',
        'codigo',
        'descricao',
    ];
}
