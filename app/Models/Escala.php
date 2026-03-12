<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escala extends Model
{
    protected $fillable = [
        'nome',
        'tipo_escala',
        'ciclo_dias',
        'data_inicio',
        'cor',
        'ativo',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'ativo' => 'boolean',
        'ciclo_dias' => 'integer',
    ];
}
