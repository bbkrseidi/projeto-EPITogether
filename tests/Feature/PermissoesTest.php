<?php

namespace Tests\Feature;

use App\Models\{Ligacao, Medicacao, Toma, Utilizador};
use App\Support\Acesso;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissoesTest extends TestCase
{
    use RefreshDatabase;

    private function ligar(Utilizador $a, Utilizador $m, string $tipo, string $estado = 'ativa', bool $cp = false, bool $ca = false): Ligacao
    {
        return Ligacao::create([
            'adolescente_id' => $a->id, 'membro_id' => $m->id, 'estado' => $estado,
            'tipo_acesso' => $tipo, 'consentimento_pais' => $cp, 'consentimento_adolescente' => $ca,
        ]);
    }

    private function dadosCrise(): array
    {
        return ['data_hora' => now()->subHour()->toDateTimeString(), 'duracao_segundos' => 90, 'tipo_movimento' => 'tónico-clónico'];
    }

    public function test_escola_sem_consentimento_nao_regista_crise(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $e, 'escola');
        $this->actingAs($e)->postJson(route('crises.store', $a), $this->dadosCrise())->assertForbidden();
    }

    public function test_escola_com_consentimento_dos_pais_regista_crise_aos_15(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $e, 'escola', 'ativa', true);
        $this->actingAs($e)->postJson(route('crises.store', $a), $this->dadosCrise())->assertCreated();
    }

    public function test_escola_aos_16_sem_consentimento_do_jovem_e_negada(): void
    {
        $a = Utilizador::factory()->adolescente(16)->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $e, 'escola', 'ativa', true, false);
        $this->actingAs($e)->postJson(route('crises.store', $a), $this->dadosCrise())->assertForbidden();
    }

    public function test_escola_nao_consulta_historico_de_crises(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $e, 'escola', 'ativa', true);
        $this->actingAs($e)->getJson(route('crises.index', $a))->assertForbidden();
    }

    public function test_saude_consulta_mas_nao_regista_crise(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $s = Utilizador::factory()->saude()->create();
        $this->ligar($a, $s, 'saude');
        $this->actingAs($s)->getJson(route('crises.index', $a))->assertOk();
        $this->actingAs($s)->postJson(route('crises.store', $a), $this->dadosCrise())->assertForbidden();
    }

    public function test_utilizador_fora_do_circulo_nao_ve_calendario(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $x = Utilizador::factory()->pais()->create();
        $this->actingAs($x)->getJson(route('calendario.index', $a))->assertForbidden();
    }

    public function test_pais_registam_crise_do_filho_e_vem_no_historico(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $p = Utilizador::factory()->pais()->create();
        $this->ligar($a, $p, 'familia', 'ativa', true);
        $this->actingAs($p)->postJson(route('crises.store', $a), $this->dadosCrise())->assertCreated();
        $this->actingAs($p)->getJson(route('crises.index', $a))->assertOk()->assertJsonCount(1);
    }

    public function test_jovem_de_15_anos_nao_aprova_sozinho_o_pedido_da_escola(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $e = Utilizador::factory()->educacao()->create();
        $l = $this->ligar($a, $e, 'escola', 'pendente');
        $this->actingAs($a)->patchJson(route('ligacoes.update', $l), ['decisao' => 'aprovar'])->assertForbidden();
        $this->assertSame('pendente', $l->fresh()->estado);
    }

    public function test_jovem_de_15_anos_nao_desliga_o_acesso_dos_pais(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $p = Utilizador::factory()->pais()->create();
        $l = $this->ligar($a, $p, 'familia', 'ativa', true);
        $this->actingAs($a)->patchJson(route('ligacoes.update', $l), ['decisao' => 'revogar'])->assertForbidden();
        $this->assertSame('ativa', $l->fresh()->estado);
    }

    public function test_pais_aprovam_o_pedido_da_escola(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $p = Utilizador::factory()->pais()->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $p, 'familia', 'ativa', true);
        $l = $this->ligar($a, $e, 'escola', 'pendente');
        $this->actingAs($p)->patchJson(route('ligacoes.update', $l), ['decisao' => 'aprovar'])->assertOk();
        $this->assertSame('ativa', $l->fresh()->estado);
        $this->actingAs($e)->postJson(route('crises.store', $a), $this->dadosCrise())->assertCreated();
    }

    public function test_aos_16_os_pais_sao_recusados_e_o_jovem_aprova(): void
    {
        $a = Utilizador::factory()->adolescente(16)->create();
        $p = Utilizador::factory()->pais()->create();
        $e = Utilizador::factory()->educacao()->create();
        $this->ligar($a, $p, 'familia', 'ativa', true);
        $l = $this->ligar($a, $e, 'escola', 'pendente');
        $this->actingAs($p)->patchJson(route('ligacoes.update', $l), ['decisao' => 'aprovar'])->assertForbidden();
        $this->actingAs($a)->patchJson(route('ligacoes.update', $l), ['decisao' => 'aprovar'])->assertOk();
    }

    public function test_a_regra_muda_quando_o_jovem_faz_16_anos(): void
    {
        $a = Utilizador::factory()->create([
            'tipo' => 'adolescente',
            'data_nascimento' => now()->subYears(16)->addDays(2)->toDateString(),
        ]);
        $this->assertSame('pais', Acesso::titular($a));
        $this->travel(3)->days();
        $this->assertSame('adolescente', Acesso::titular($a->fresh()));
    }

    public function test_toma_ja_confirmada_nao_pode_ser_confirmada_de_novo(): void
    {
        $a = Utilizador::factory()->adolescente(15)->create();
        $p = Utilizador::factory()->pais()->create();
        $this->ligar($a, $p, 'familia', 'ativa', true);
        $m = Medicacao::create(['adolescente_id' => $a->id, 'criado_por' => $p->id, 'nome' => 'Teste', 'data_inicio' => now()->toDateString()]);
        $t = Toma::create(['medicacao_id' => $m->id, 'prevista_para' => now(), 'estado' => 'tomada', 'confirmada_por' => $p->id, 'confirmada_em' => now()]);
        $this->actingAs($p)->postJson(route('tomas.confirmar', $t), ['resultado' => 'tomada'])->assertStatus(409);
    }
}
