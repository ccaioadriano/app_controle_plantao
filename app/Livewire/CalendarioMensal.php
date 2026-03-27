<?php

namespace App\Livewire;

use App\Models\PlantaoTroca;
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

    // Troca de plantão
    public bool $mostrarModalTroca = false;

    public ?int $trocaEscalaId = null;

    public ?string $trocaEscalaNome = null;

    public ?string $trocaDataOriginal = null;

    public ?string $trocaDataNova = null;

    // Alerta de conflito
    public bool $mostrarAlertaConflito = false;

    public array $conflitosDetectados = [];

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
                    'data' => $dia['data']->toDateString(),
                    'dataFormatada' => $dia['data']->translatedFormat('d \d\e F'),
                    'plantoes' => $dia['plantoes']->map(fn ($e) => [
                        'id' => $e->id,
                        'nome' => $e->nome,
                        'cor' => $e->cor,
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

    public function iniciarTroca(int $escalaId, string $escalaNome, string $dataOriginal): void
    {
        $this->trocaEscalaId = $escalaId;
        $this->trocaEscalaNome = $escalaNome;
        $this->trocaDataOriginal = $dataOriginal;
        $this->trocaDataNova = null;
        $this->mostrarModalTroca = true;
        $this->diaSelecionado = null;
    }

    public function confirmarTroca(): void
    {
        $this->validate([
            'trocaDataNova' => 'required|date',
        ]);

        if ($this->trocaDataNova === $this->trocaDataOriginal) {
            $this->addError('trocaDataNova', 'A nova data deve ser diferente da original.');

            return;
        }

        $escalas = app(EscalaService::class)->listarAtivas();
        $plantaoService = app(PlantaoService::class);
        $dataNova = Carbon::parse($this->trocaDataNova);

        $conflitos = $escalas
            ->filter(fn ($escala) => $escala->id !== $this->trocaEscalaId
                && $plantaoService->isDiaTrabalho($escala, $dataNova))
            ->map(fn ($escala) => [
                'nome' => $escala->nome,
                'cor' => $escala->cor,
            ])
            ->values()
            ->toArray();

        if (count($conflitos) > 0) {
            $this->conflitosDetectados = $conflitos;
            $this->mostrarAlertaConflito = true;

            return;
        }

        $this->salvarTroca();
    }

    public function salvarTroca(): void
    {
        PlantaoTroca::query()->updateOrCreate(
            [
                'escala_id' => $this->trocaEscalaId,
                'data_original' => $this->trocaDataOriginal,
            ],
            [
                'data_nova' => $this->trocaDataNova,
            ]
        );

        $this->resetarTroca();
    }

    public function cancelarTroca(): void
    {
        $this->resetarTroca();
    }

    public function voltarParaTroca(): void
    {
        $this->mostrarAlertaConflito = false;
        $this->conflitosDetectados = [];
    }

    private function resetarTroca(): void
    {
        $this->mostrarModalTroca = false;
        $this->mostrarAlertaConflito = false;
        $this->trocaEscalaId = null;
        $this->trocaEscalaNome = null;
        $this->trocaDataOriginal = null;
        $this->trocaDataNova = null;
        $this->conflitosDetectados = [];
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
            'diasCalendario' => $diasCalendario,
            'estatisticas' => $estatisticas,
            'inicioDaSemana' => $inicioDaSemana,
            'nomeMes' => Carbon::create($this->ano, $this->mes, 1)->translatedFormat('F Y'),
        ]);
    }
}
