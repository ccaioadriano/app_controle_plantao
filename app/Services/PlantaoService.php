<?php

namespace App\Services;

use App\Models\Escala;
use App\Models\PlantaoTroca;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PlantaoService
{
    /**
     * @param  Collection<int, PlantaoTroca>|null  $trocas  Trocas pré-carregadas para evitar N+1
     */
    public function isDiaTrabalho(Escala $escala, Carbon $data, ?Collection $trocas = null): bool
    {
        $alvo = $data->copy()->startOfDay();

        if ($trocas === null) {
            $trocas = $escala->trocas;
        }

        $foiTrocadoDaqui = $trocas->contains(
            fn (PlantaoTroca $troca) => $troca->escala_id === $escala->id
                && $troca->data_original->startOfDay()->eq($alvo)
        );

        if ($foiTrocadoDaqui) {
            return false;
        }

        $foiTrocadoParaCa = $trocas->contains(
            fn (PlantaoTroca $troca) => $troca->escala_id === $escala->id
                && $troca->data_nova->startOfDay()->eq($alvo)
        );

        if ($foiTrocadoParaCa) {
            return true;
        }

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

        $trocasPorEscala = $this->carregarTrocasDoMes($escalas, $inicio, $fim);

        $dias = [];
        $atual = $inicio->copy();

        while ($atual->lte($fim)) {
            $plantoesDoDia = $escalas->filter(
                fn (Escala $escala) => $this->isDiaTrabalho(
                    $escala,
                    $atual,
                    $trocasPorEscala->get($escala->id, collect())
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
     * Carrega todas as trocas relevantes para o mês, agrupadas por escala_id.
     *
     * @return Collection<int, Collection<int, PlantaoTroca>>
     */
    private function carregarTrocasDoMes(Collection $escalas, Carbon $inicio, Carbon $fim): Collection
    {
        $escalaIds = $escalas->pluck('id');

        return PlantaoTroca::query()
            ->whereIn('escala_id', $escalaIds)
            ->where(function ($query) use ($inicio, $fim) {
                $query->whereBetween('data_original', [$inicio, $fim])
                    ->orWhereBetween('data_nova', [$inicio, $fim]);
            })
            ->get()
            ->groupBy('escala_id');
    }
}
