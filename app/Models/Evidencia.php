<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidencia extends Model
{
    protected $table = 'evidencia';

    protected $fillable = [
        'id_registo',
        'tipo',
        'caminho',
        'observacao'
    ];
}
