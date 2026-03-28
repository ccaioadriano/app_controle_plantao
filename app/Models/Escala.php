<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Escala extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo_escala',
        'ciclo_dias',
        'data_inicio',
        'cor',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'ativo' => 'boolean',
            'ciclo_dias' => 'integer',
        ];
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(PlantaoOverride::class);
    }
}
