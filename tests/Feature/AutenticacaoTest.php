<?php

namespace Tests\Feature;

use App\Models\Ligacao;
use App\Models\Utilizador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    private function dadosRegisto(array $extra = []): array
    {
        return array_merge([
            'nome' => 'Rita Teste',
            'email' => 'rita@example.com',
            'password' => 'palavra-passe-1',
            'password_confirmation' => 'palavra-passe-1',
            'tipo' => 'pais',
        ], $extra);
    }

    public function test_ecras_de_login_e_registo_abrem(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('registo'))->assertOk();
    }

    public function test_visitante_e_redirecionado_para_o_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_adolescente_regista_se_com_data_de_nascimento(): void
    {
        $r = $this->post(route('registo.store'), $this->dadosRegisto([
            'tipo' => 'adolescente',
            'data_nascimento' => now()->subYears(14)->toDateString(),
        ]));

        $r->assertRedirect(route('inicio'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('utilizadores', ['email' => 'rita@example.com', 'tipo' => 'adolescente']);
    }

    public function test_adolescente_sem_data_de_nascimento_e_recusado(): void
    {
        $r = $this->post(route('registo.store'), $this->dadosRegisto(['tipo' => 'adolescente']));

        $r->assertSessionHasErrors('data_nascimento');
        $this->assertGuest();
        $this->assertDatabaseMissing('utilizadores', ['email' => 'rita@example.com']);
    }

    public function test_os_outros_perfis_registam_se_e_pedem_acesso_ao_jovem(): void
    {
        $esperado = ['pais' => 'familia', 'saude' => 'saude', 'educacao' => 'escola'];

        foreach ($esperado as $tipo => $acesso) {
            $jovem = Utilizador::factory()->adolescente(15)->create();
            $email = "{$tipo}@example.com";

            $this->post(route('registo.store'), $this->dadosRegisto([
                'tipo' => $tipo,
                'email' => $email,
                'email_jovem' => $jovem->email,
            ]))->assertRedirect(route('inicio'));

            $novo = Utilizador::where('email', $email)->firstOrFail();
            $this->assertDatabaseHas('ligacoes', [
                'adolescente_id' => $jovem->id,
                'membro_id' => $novo->id,
                'estado' => 'pendente',
                'tipo_acesso' => $acesso,
            ]);

            auth()->logout();
        }
    }

    public function test_registo_nao_revela_se_o_jovem_existe(): void
    {
        $this->post(route('registo.store'), $this->dadosRegisto([
            'tipo' => 'educacao',
            'email_jovem' => 'nao-existe@example.com',
        ]))->assertRedirect(route('inicio'))->assertSessionHasNoErrors();

        $this->assertSame(0, Ligacao::count());
    }

    public function test_email_repetido_e_recusado(): void
    {
        Utilizador::factory()->create(['email' => 'rita@example.com']);

        $this->post(route('registo.store'), $this->dadosRegisto())->assertSessionHasErrors('email');
    }

    public function test_palavra_passe_curta_ou_sem_confirmacao_e_recusada(): void
    {
        $this->post(route('registo.store'), $this->dadosRegisto([
            'password' => 'curta', 'password_confirmation' => 'curta',
        ]))->assertSessionHasErrors('password');

        $this->post(route('registo.store'), $this->dadosRegisto([
            'password_confirmation' => 'diferente-123',
        ]))->assertSessionHasErrors('password');
    }

    public function test_login_valido_autentica(): void
    {
        $u = Utilizador::factory()->pais()->create(['email' => 'pais@example.com']);

        $this->post(route('login.post'), ['email' => 'pais@example.com', 'password' => 'password'])
            ->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($u);
    }

    public function test_login_com_palavra_passe_errada_falha(): void
    {
        Utilizador::factory()->pais()->create(['email' => 'pais@example.com']);

        $this->post(route('login.post'), ['email' => 'pais@example.com', 'password' => 'errada'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_termina_a_sessao(): void
    {
        $u = Utilizador::factory()->pais()->create();

        $this->actingAs($u)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_pagina_inicial_abre_para_utilizador_autenticado(): void
    {
        $u = Utilizador::factory()->adolescente(15)->create();

        $this->actingAs($u)->get(route('inicio'))->assertOk()->assertSee($u->nome);
    }
}
