<?php

namespace App\Services;

use App\Models\Escala;
use Illuminate\Support\Collection;

class EscalaService
{
    private const CICLOS = [
        '12_36' => 2,
        '12_60' => 3,
    ];

    public function listarAtivas(): Collection
    {
        return Escala::where('ativo', true)->orderBy('nome')->get();
    }

    public function criar(array $dados): Escala
    {
        $dados['ciclo_dias'] = $this->resolveCiclo($dados['tipo_escala'], $dados['ciclo_dias'] ?? null);

        return Escala::create($dados);
    }

    public function atualizar(Escala $escala, array $dados): Escala
    {
        $dados['ciclo_dias'] = $this->resolveCiclo($dados['tipo_escala'], $dados['ciclo_dias'] ?? null);

        $escala->update($dados);

        return $escala->fresh();
    }

    public function deletar(Escala $escala): void
    {
        $escala->delete();
    }

    private function resolveCiclo(string $tipo, ?int $cicloDias): int
    {
        if ($tipo === 'customizado') {
            if (!$cicloDias || $cicloDias < 2) {
                throw new \InvalidArgumentException('Ciclo customizado requer ciclo_dias >= 2.');
            }
            return $cicloDias;
        }

        return self::CICLOS[$tipo];
    }
}
