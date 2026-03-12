<?php

namespace App\Livewire;

use App\Services\ConflitoService;
use App\Services\EscalaService;
use App\Services\PlantaoService;
use Carbon\Carbon;
use Livewire\Component;

class Estatisticas extends Component
{
    public int $ano;
    public int $mes;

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
    }

    public function proximoMes(): void
    {
        $data = Carbon::create($this->ano, $this->mes, 1)->addMonth();
        $this->ano = $data->year;
        $this->mes = $data->month;
    }

    public function render()
    {
        $escalas = app(EscalaService::class)->listarAtivas();
        $diasCalendario = app(PlantaoService::class)->calcularMes($escalas, $this->ano, $this->mes);
        $estatisticas = app(ConflitoService::class)->estatisticas($diasCalendario);

        return view('livewire.estatisticas', [
            'estatisticas' => $estatisticas,
            'nomeMes'      => Carbon::create($this->ano, $this->mes, 1)->translatedFormat('F Y'),
        ]);
    }
}
