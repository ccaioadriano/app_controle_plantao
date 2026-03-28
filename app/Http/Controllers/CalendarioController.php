<?php

namespace App\Http\Controllers;

use App\Models\Escala;
use App\Models\PlantaoOverride;
use App\Services\ConflitoService;
use App\Services\EscalaService;
use App\Services\PlantaoService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    public function __construct(
        private EscalaService $escalaService,
        private PlantaoService $plantaoService,
        private ConflitoService $conflitoService,
    ) {}

    public function index(Request $request): View
    {
        $ano = (int) $request->get('ano', now()->year);
        $mes = (int) $request->get('mes', now()->month);

        $escalas = $this->escalaService->listarAtivas();
        $diasCalendario = $this->plantaoService->calcularMes($escalas, $ano, $mes);
        $estatisticas = $this->conflitoService->estatisticas($diasCalendario);

        $mesAtual = Carbon::create($ano, $mes, 1);
        $anterior = $mesAtual->copy()->subMonth();
        $proximo = $mesAtual->copy()->addMonth();

        return view('calendario.index', [
            'diasCalendario' => $diasCalendario,
            'estatisticas' => $estatisticas,
            'inicioDaSemana' => $mesAtual->dayOfWeek,
            'nomeMes' => $mesAtual->translatedFormat('F Y'),
            'ano' => $ano,
            'mes' => $mes,
            'anteriorAno' => $anterior->year,
            'anteriorMes' => $anterior->month,
            'proximoAno' => $proximo->year,
            'proximoMes' => $proximo->month,
        ]);
    }

    public function diaDetalhe(Request $request): JsonResponse
    {
        $request->validate(['data' => 'required|date']);

        $data = Carbon::parse($request->data);
        $escalas = $this->escalaService->listarAtivas();

        $trabalhando = $escalas
            ->filter(fn (Escala $escala) => $this->plantaoService->isDiaTrabalho($escala, $data))
            ->map(fn (Escala $escala) => [
                'id' => $escala->id,
                'nome' => $escala->nome,
                'cor' => $escala->cor,
            ])
            ->values()
            ->toArray();

        return response()->json([
            'dataFormatada' => $data->translatedFormat('d \d\e F'),
            'escalas' => $trabalhando,
        ]);
    }

    public function checarConflitos(Request $request): JsonResponse
    {
        $request->validate([
            'movimentos' => 'required|array|min:1',
            'movimentos.*.escala_id' => 'required|integer|exists:escalas,id',
            'movimentos.*.data_nova' => 'required|date',
        ]);

        $escalas = $this->escalaService->listarAtivas();
        $conflitos = [];

        foreach ($request->movimentos as $mov) {
            $dataNova = Carbon::parse($mov['data_nova']);
            $escalaMovida = Escala::findOrFail($mov['escala_id']);

            $outrasTrabalhandoNoDia = $escalas
                ->filter(fn (Escala $e) => $e->id !== $escalaMovida->id
                    && $this->plantaoService->isDiaTrabalho($e, $dataNova))
                ->map(fn (Escala $e) => ['nome' => $e->nome, 'cor' => $e->cor])
                ->values()
                ->toArray();

            if (count($outrasTrabalhandoNoDia) > 0) {
                $conflitos[] = [
                    'escala_movida' => $escalaMovida->nome,
                    'data_nova' => $dataNova->format('d/m/Y'),
                    'conflita_com' => $outrasTrabalhandoNoDia,
                ];
            }
        }

        return response()->json(['conflitos' => $conflitos]);
    }

    public function moverPlantao(Request $request): JsonResponse
    {
        $request->validate([
            'movimentos' => 'required|array|min:1',
            'movimentos.*.escala_id' => 'required|integer|exists:escalas,id',
            'movimentos.*.data_original' => 'required|date',
            'movimentos.*.data_nova' => 'required|date',
        ]);

        foreach ($request->movimentos as $mov) {
            $escala = Escala::findOrFail($mov['escala_id']);
            $dataOriginal = Carbon::parse($mov['data_original']);
            $dataNova = Carbon::parse($mov['data_nova']);

            if ($dataOriginal->eq($dataNova)) {
                continue;
            }

            // Data original: forçar folga
            $this->setOverride($escala, $dataOriginal, false);

            // Data nova: forçar trabalho
            $this->setOverride($escala, $dataNova, true);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Cria ou remove override conforme necessário.
     * Se o estado desejado é igual ao que o ciclo já diz, remove o override (limpa).
     * Se é diferente, cria/atualiza o override.
     */
    private function setOverride(Escala $escala, Carbon $data, bool $isTrabalho): void
    {
        $cicloDiz = $this->plantaoService->isDiaTrabalhoPorCiclo($escala, $data);

        if ($isTrabalho === $cicloDiz) {
            PlantaoOverride::query()
                ->where('escala_id', $escala->id)
                ->where('data', $data->toDateString())
                ->delete();
        } else {
            PlantaoOverride::query()->updateOrCreate(
                ['escala_id' => $escala->id, 'data' => $data->toDateString()],
                ['is_trabalho' => $isTrabalho]
            );
        }
    }
}
