<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantaoOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'escala_id',
        'data',
        'is_trabalho',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'date',
            'is_trabalho' => 'boolean',
        ];
    }

    public function escala(): BelongsTo
    {
        return $this->belongsTo(Escala::class);
    }
}
