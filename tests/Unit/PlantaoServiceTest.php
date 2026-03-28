<?php

namespace Tests\Unit;

use App\Models\Escala;
use App\Models\PlantaoOverride;
use App\Services\PlantaoService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantaoServiceTest extends TestCase
{
    use RefreshDatabase;

    private PlantaoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PlantaoService;
    }

    public function test_ciclo_12_36_alterna_trabalho_e_folga(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_36',
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-01')));
        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-02')));
        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-03')));
        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-04')));
    }

    public function test_ciclo_12_60_trabalha_a_cada_3_dias(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_60',
            'ciclo_dias' => 3,
            'data_inicio' => '2026-03-01',
        ]);

        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-01')));
        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-02')));
        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-03')));
        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-04')));
    }

    public function test_data_antes_do_inicio_retorna_folga(): void
    {
        $escala = Escala::factory()->create([
            'data_inicio' => '2026-03-15',
            'ciclo_dias' => 2,
        ]);

        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-10')));
    }

    public function test_override_adicao_forca_dia_de_trabalho(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_36',
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        // Dia 02 seria folga pelo ciclo
        $this->assertFalse($this->service->isDiaTrabalhoPorCiclo($escala, Carbon::parse('2026-03-02')));

        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-02',
            'is_trabalho' => true,
        ]);

        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-02')));
    }

    public function test_override_remocao_forca_folga(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_36',
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        // Dia 01 seria trabalho pelo ciclo
        $this->assertTrue($this->service->isDiaTrabalhoPorCiclo($escala, Carbon::parse('2026-03-01')));

        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-01',
            'is_trabalho' => false,
        ]);

        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-01')));
    }

    public function test_override_tem_precedencia_sobre_ciclo(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_36',
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        // Dia 01 = trabalho pelo ciclo, mas override diz folga
        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-01',
            'is_trabalho' => false,
        ]);

        // Dia 02 = folga pelo ciclo, mas override diz trabalho
        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-02',
            'is_trabalho' => true,
        ]);

        $this->assertFalse($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-01')));
        $this->assertTrue($this->service->isDiaTrabalho($escala, Carbon::parse('2026-03-02')));
    }

    public function test_is_dia_trabalho_por_ciclo_ignora_overrides(): void
    {
        $escala = Escala::factory()->create([
            'tipo_escala' => '12_36',
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-01',
            'is_trabalho' => false,
        ]);

        // O método de ciclo puro deve ignorar o override
        $this->assertTrue($this->service->isDiaTrabalhoPorCiclo($escala, Carbon::parse('2026-03-01')));
    }

    public function test_calcular_mes_retorna_todos_os_dias(): void
    {
        $escalas = collect();

        $dias = $this->service->calcularMes($escalas, 2026, 3);

        $this->assertCount(31, $dias); // Março tem 31 dias
    }

    public function test_calcular_mes_marca_conflitos(): void
    {
        $escala1 = Escala::factory()->create([
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);
        $escala2 = Escala::factory()->create([
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        $escalas = collect([$escala1, $escala2]);
        $dias = $this->service->calcularMes($escalas, 2026, 3);

        // Dia 01 ambas trabalham = conflito
        $this->assertTrue($dias[0]['tem_conflito']);
        $this->assertCount(2, $dias[0]['plantoes']);
    }

    public function test_calcular_mes_respeita_overrides(): void
    {
        $escala = Escala::factory()->create([
            'ciclo_dias' => 2,
            'data_inicio' => '2026-03-01',
        ]);

        // Dia 01 seria trabalho, mas override diz folga
        PlantaoOverride::factory()->create([
            'escala_id' => $escala->id,
            'data' => '2026-03-01',
            'is_trabalho' => false,
        ]);

        $dias = $this->service->calcularMes(collect([$escala]), 2026, 3);

        $this->assertCount(0, $dias[0]['plantoes']);
    }
}
