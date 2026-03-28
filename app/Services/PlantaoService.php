<?php

namespace App\Services;

use App\Models\Escala;
use App\Models\PlantaoOverride;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PlantaoService
{
    /**
     * Verifica se é dia de trabalho considerando overrides.
     *
     * @param  Collection<int, PlantaoOverride>|null  $overrides  Overrides pré-carregados para evitar N+1
     */
    public function isDiaTrabalho(Escala $escala, Carbon $data, ?Collection $overrides = null): bool
    {
        $alvo = $data->copy()->startOfDay();

        if ($overrides === null) {
            $overrides = $escala->overrides;
        }

        $override = $overrides->first(
            fn (PlantaoOverride $o) => $o->escala_id === $escala->id
                && $o->data->startOfDay()->eq($alvo)
        );

        if ($override !== null) {
            return $override->is_trabalho;
        }

        return $this->isDiaTrabalhoPorCiclo($escala, $data);
    }

    /**
     * Cálculo puro do ciclo, sem considerar overrides.
     */
    public function isDiaTrabalhoPorCiclo(Escala $escala, Carbon $data): bool
    {
        $alvo = $data->copy()->startOfDay();
        $inicio = Carbon::parse($escala->data_inicio)->startOfDay();

        if ($alvo->lt($inicio)) {
            return false;
        }

        $diasPassados = $inicio->diffInDays($alvo);

        return $diasPassados % $escala->ciclo_dias === 0;
    }

    /**
     * Retorna todos os dias do mês com suas escalas de plantão.
     *
     * @param  Collection<int, Escala>  $escalas
     * @return array<int, array{data: Carbon, plantoes: Collection<int, Escala>, tem_conflito: bool}>
     */
    public function calcularMes(Collection $escalas, int $ano, int $mes): array
    {
        $inicio = Carbon::create($ano, $mes, 1)->startOfDay();
        $fim = $inicio->copy()->endOfMonth();

        $overridesPorEscala = $this->carregarOverridesDoMes($escalas, $inicio, $fim);

        $dias = [];
        $atual = $inicio->copy();

        while ($atual->lte($fim)) {
            $plantoesDoDia = $escalas->filter(
                fn (Escala $escala) => $this->isDiaTrabalho(
                    $escala,
                    $atual,
                    $overridesPorEscala->get($escala->id, collect())
                )
            )->values();

            $dias[] = [
                'data' => $atual->copy(),
                'plantoes' => $plantoesDoDia,
                'tem_conflito' => $plantoesDoDia->count() > 1,
            ];

            $atual->addDay();
        }

        return $dias;
    }

    /**
     * Carrega todos os overrides relevantes para o mês, agrupados por escala_id.
     *
     * @return Collection<int, Collection<int, PlantaoOverride>>
     */
    private function carregarOverridesDoMes(Collection $escalas, Carbon $inicio, Carbon $fim): Collection
    {
        $escalaIds = $escalas->pluck('id');

        return PlantaoOverride::query()
            ->whereIn('escala_id', $escalaIds)
            ->whereBetween('data', [$inicio, $fim])
            ->get()
            ->groupBy('escala_id');
    }
}
