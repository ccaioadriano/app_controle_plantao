<?php

namespace App\Services;

class ConflitoService
{
    /**
     * Conta total de plantões por escala e total de conflitos no mês.
     *
     * @param  array  $diasCalendario  Saída de PlantaoService::calcularMes()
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
                    'nome' => $escala->nome,
                    'cor' => $escala->cor,
                    'plantoes' => ($porEscala[$escala->id]['plantoes'] ?? 0) + 1,
                ];
            }
        }

        return [
            'por_escala' => array_values($porEscala),
            'total_conflitos' => $totalConflitos,
        ];
    }
}
