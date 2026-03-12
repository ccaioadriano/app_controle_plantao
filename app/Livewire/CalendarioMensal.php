<?php

namespace App\Livewire;

use App\Services\ConflitoService;
use App\Services\EscalaService;
use App\Services\PlantaoService;
use Carbon\Carbon;
use Livewire\Component;

class CalendarioMensal extends Component
{
    public int $ano;
    public int $mes;

    public ?array $diaSelecionado = null;

    public function mount(): void
    {
        $this->ano = (int) now()->format('Y');
        $this->mes = (int) now()->format('m');
    }

    public function mesAnterior(): void
    {
        $data = Carbon::create($this->ano, $this->mes, 1)->subMonth();
        $this->ano = $data->year;
        $this->mes = $data->month;
        $this->diaSelecionado = null;
    }

    public function proximoMes(): void
    {
        $data = Carbon::create($this->ano, $this->mes, 1)->addMonth();
        $this->ano = $data->year;
        $this->mes = $data->month;
        $this->diaSelecionado = null;
    }

    public function selecionarDia(string $dataStr): void
    {
        $diasCalendario = $this->getDiasCalendario();

        foreach ($diasCalendario as $dia) {
            if ($dia['data']->toDateString() === $dataStr) {
                $this->diaSelecionado = [
                    'data'         => $dia['data']->toDateString(),
                    'dataFormatada' => $dia['data']->translatedFormat('d \d\e F'),
                    'plantoes'     => $dia['plantoes']->map(fn($e) => [
                        'nome' => $e->nome,
                        'cor'  => $e->cor,
                    ])->toArray(),
                    'tem_conflito' => $dia['tem_conflito'],
                ];
                break;
            }
        }
    }

    public function fecharModal(): void
    {
        $this->diaSelecionado = null;
    }

    private function getDiasCalendario(): array
    {
        $escalas = app(EscalaService::class)->listarAtivas();
        return app(PlantaoService::class)->calcularMes($escalas, $this->ano, $this->mes);
    }

    public function render()
    {
        $escalas = app(EscalaService::class)->listarAtivas();
        $diasCalendario = app(PlantaoService::class)->calcularMes($escalas, $this->ano, $this->mes);
        $estatisticas = app(ConflitoService::class)->estatisticas($diasCalendario);

        $inicioDaSemana = Carbon::create($this->ano, $this->mes, 1)->dayOfWeek;

        return view('livewire.calendario-mensal', [
            'diasCalendario'  => $diasCalendario,
            'estatisticas'    => $estatisticas,
            'inicioDaSemana'  => $inicioDaSemana,
            'nomeMes'         => Carbon::create($this->ano, $this->mes, 1)->translatedFormat('F Y'),
        ]);
    }
}
