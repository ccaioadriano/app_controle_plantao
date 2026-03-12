<?php

namespace App\Services;

class ConflitoService
{
    /**
     * Extrai apenas os dias com conflito de um calendário calculado.
     *
     * @param array $diasCalendario Saída de PlantaoService::calcularMes()
     * @return array Dias que possuem conflito
     */
    public function filtrarConflitos(array $diasCalendario): array
    {
        return array_values(array_filter(
            $diasCalendario,
            fn(array $dia) => $dia['tem_conflito']
        ));
    }

    /**
     * Conta total de plantões por escala e total de conflitos no mês.
     *
     * @param array $diasCalendario Saída de PlantaoService::calcularMes()
     */
    public function estatisticas(array $diasCalendario): array
    {
        $porEscala = [];
        $totalConflitos = 0;

        foreach ($diasCalendario as $dia) {
            if ($dia['tem_conflito']) {
                $totalConflitos++;
            }

            foreach ($dia['plantoes'] as $escala) {
                $porEscala[$escala->id] = [
                    'nome'      => $escala->nome,
                    'cor'       => $escala->cor,
                    'plantoes'  => ($porEscala[$escala->id]['plantoes'] ?? 0) + 1,
                ];
            }
        }

        return [
            'por_escala'      => array_values($porEscala),
            'total_conflitos' => $totalConflitos,
        ];
    }
}
