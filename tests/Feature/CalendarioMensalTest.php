<?php

namespace Tests\Feature;

use App\Models\Escala;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarioMensalTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_calendario_renderiza_com_sucesso(): void
    {
        $this->actingAs($this->user)
            ->get('/calendario')
            ->assertStatus(200);
    }

    public function test_dia_detalhe_retorna_somente_escalas_trabalhando(): void
    {
        // Escala 1: ciclo 2, inicio 01/03 → dia 01 = trabalho, dia 02 = folga
        Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);
        // Escala 2: ciclo 2, inicio 02/03 → dia 01 = folga, dia 02 = trabalho
        Escala::factory()->create(['data_inicio' => '2026-03-02', 'ciclo_dias' => 2]);

        $response = $this->actingAs($this->user)
            ->post('/calendario/dia', ['data' => '2026-03-01']);

        $response->assertOk()
            ->assertJsonCount(1, 'escalas')
            ->assertJsonStructure(['dataFormatada', 'escalas' => [['id', 'nome', 'cor']]]);
    }

    public function test_mover_plantao_cria_overrides(): void
    {
        $escala = Escala::factory()->create([
            'data_inicio' => '2026-03-01',
            'ciclo_dias' => 2,
        ]);

        // Dia 01 = trabalho. Mover pra dia 02.
        $this->actingAs($this->user)
            ->postJson('/calendario/mover', [
                'movimentos' => [
                    ['escala_id' => $escala->id, 'data_original' => '2026-03-01', 'data_nova' => '2026-03-02'],
                ],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        // Dia 01 era trabalho pelo ciclo → override folga
        $this->assertDatabaseHas('plantao_overrides', [
            'escala_id' => $escala->id,
            'data' => '2026-03-01 00:00:00',
            'is_trabalho' => 0,
        ]);

        // Dia 02 era folga pelo ciclo → override trabalho
        $this->assertDatabaseHas('plantao_overrides', [
            'escala_id' => $escala->id,
            'data' => '2026-03-02 00:00:00',
            'is_trabalho' => 1,
        ]);
    }

    public function test_mover_plantao_mesma_data_nao_cria_override(): void
    {
        $escala = Escala::factory()->create([
            'data_inicio' => '2026-03-01',
            'ciclo_dias' => 2,
        ]);

        $this->actingAs($this->user)
            ->postJson('/calendario/mover', [
                'movimentos' => [
                    ['escala_id' => $escala->id, 'data_original' => '2026-03-01', 'data_nova' => '2026-03-01'],
                ],
            ])
            ->assertOk();

        $this->assertDatabaseCount('plantao_overrides', 0);
    }

    public function test_mover_plantao_para_dia_que_ciclo_ja_diz_trabalho_limpa_override(): void
    {
        $escala = Escala::factory()->create([
            'data_inicio' => '2026-03-01',
            'ciclo_dias' => 2,
        ]);

        // Dia 01 = trabalho, dia 03 = trabalho (pelo ciclo). Mover dia 01 para dia 03.
        // Dia 01 → override folga (ciclo dizia trabalho)
        // Dia 03 → ciclo já diz trabalho, sem override necessário
        $this->actingAs($this->user)
            ->postJson('/calendario/mover', [
                'movimentos' => [
                    ['escala_id' => $escala->id, 'data_original' => '2026-03-01', 'data_nova' => '2026-03-03'],
                ],
            ])
            ->assertOk();

        $this->assertDatabaseHas('plantao_overrides', [
            'escala_id' => $escala->id,
            'data' => '2026-03-01 00:00:00',
            'is_trabalho' => 0,
        ]);

        // Dia 03 não precisa de override
        $this->assertDatabaseMissing('plantao_overrides', [
            'escala_id' => $escala->id,
            'data' => '2026-03-03 00:00:00',
        ]);
    }

    public function test_mover_multiplas_escalas_batch(): void
    {
        $escala1 = Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);
        $escala2 = Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);

        $this->actingAs($this->user)
            ->postJson('/calendario/mover', [
                'movimentos' => [
                    ['escala_id' => $escala1->id, 'data_original' => '2026-03-01', 'data_nova' => '2026-03-02'],
                    ['escala_id' => $escala2->id, 'data_original' => '2026-03-01', 'data_nova' => '2026-03-04'],
                ],
            ])
            ->assertOk();

        $this->assertDatabaseCount('plantao_overrides', 4);
    }

    public function test_checar_conflitos_detecta_conflito(): void
    {
        // Escala 1 e 2 com mesmo ciclo e inicio → trabalham nos mesmos dias
        $escala1 = Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);
        $escala2 = Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);

        // Mover escala1 do dia 01 pro dia 03 (dia 03 = trabalho da escala2)
        $response = $this->actingAs($this->user)
            ->postJson('/calendario/checar-conflitos', [
                'movimentos' => [
                    ['escala_id' => $escala1->id, 'data_nova' => '2026-03-03'],
                ],
            ]);

        $response->assertOk();
        $conflitos = $response->json('conflitos');
        $this->assertCount(1, $conflitos);
        $this->assertCount(1, $conflitos[0]['conflita_com']);
    }

    public function test_checar_conflitos_sem_conflito_retorna_vazio(): void
    {
        $escala1 = Escala::factory()->create(['data_inicio' => '2026-03-01', 'ciclo_dias' => 2]);
        Escala::factory()->create(['data_inicio' => '2026-03-02', 'ciclo_dias' => 2]);

        // Mover escala1 do dia 01 pro dia 02 (escala2 trabalha dia 02 mas escala2 inicio 02/03 → folga dia 04)
        $response = $this->actingAs($this->user)
            ->postJson('/calendario/checar-conflitos', [
                'movimentos' => [
                    ['escala_id' => $escala1->id, 'data_nova' => '2026-03-04'],
                ],
            ]);

        $response->assertOk()
            ->assertJson(['conflitos' => []]);
    }

    public function test_navegacao_de_mes_funciona(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/calendario?ano=2026&mes=4');

        $response->assertStatus(200);

        // translatedFormat pode retornar "abril" (pt_BR) ou "April" (en)
        $response->assertSeeText('2026');
    }

    public function test_estatisticas_rota_nao_existe(): void
    {
        $this->actingAs($this->user)
            ->get('/estatisticas')
            ->assertStatus(404);
    }

    public function test_rotas_protegidas_requerem_auth(): void
    {
        $this->get('/calendario')->assertRedirect('/login');
        $this->post('/calendario/dia', ['data' => '2026-03-01'])->assertRedirect('/login');
        $this->postJson('/calendario/mover', ['movimentos' => []])->assertUnauthorized();
    }
}
