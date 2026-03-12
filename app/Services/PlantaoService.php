<?php

namespace App\Services;

use App\Models\Escala;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PlantaoService
{
    public function isDiaTrabalho(Escala $escala, Carbon $data): bool
    {
        $inicio = Carbon::parse($escala->data_inicio)->startOfDay();
        $alvo = $data->copy()->startOfDay();

        if ($alvo->lt($inicio)) {
            return false;
        }

        $diasPassados = $inicio->diffInDays($alvo);

        return $diasPassados % $escala->ciclo_dias === 0;
    }

    /**
     * Retorna todos os dias do mês com suas escalas de plantão.
     *
     * @param Collection<Escala> $escalas
     * @return array<int, array{data: Carbon, plantoes: Escala[], tem_conflito: bool}>
     */
    public function calcularMes(Collection $escalas, int $ano, int $mes): array
    {
        $inicio = Carbon::create($ano, $mes, 1)->startOfDay();
        $fim = $inicio->copy()->endOfMonth();

        $dias = [];
        $atual = $inicio->copy();

        while ($atual->lte($fim)) {
            $plantoesDoDia = $escalas->filter(
                fn(Escala $escala) => $this->isDiaTrabalho($escala, $atual)
            )->values();

            $dias[] = [
                'data'        => $atual->copy(),
                'plantoes'    => $plantoesDoDia,
                'tem_conflito' => $plantoesDoDia->count() > 1,
            ];

            $atual->addDay();
        }

        return $dias;
    }
}
