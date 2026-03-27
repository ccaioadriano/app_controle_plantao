<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantaoTroca extends Model
{
    protected $fillable = [
        'escala_id',
        'data_original',
        'data_nova',
    ];

    protected function casts(): array
    {
        return [
            'data_original' => 'date',
            'data_nova' => 'date',
        ];
    }

    public function escala(): BelongsTo
    {
        return $this->belongsTo(Escala::class);
    }
}
