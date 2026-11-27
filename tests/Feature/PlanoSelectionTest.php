<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PlanoSelectionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function aluno_escolhe_um_plano_por_vez_e_ve_o_plano_atual_em_meu_objetivo(): void
    {
        $aluno = User::factory()->create(['role' => 'aluno']);

        $this->actingAs($aluno)
            ->get('/principal')
            ->assertOk()
            ->assertSee('Escolher este plano');

        $this->post(route('meu-objetivo.plano.store'), ['plano_id' => 1])
            ->assertRedirect(route('meu-objetivo'))
            ->assertSessionHas('sucesso');

        $this->post(route('meu-objetivo.plano.store'), ['plano_id' => 3])
            ->assertRedirect(route('meu-objetivo'));

        $this->assertSame(3, $aluno->fresh()->plano_id);

        $this->get(route('meu-objetivo'))
            ->assertOk()
            ->assertSee('Seu plano atual: Sete 3')
            ->assertSee('Plano selecionado')
            ->assertSee('<h3>Sete 3</h3>', false)
            ->assertDontSee('<h3>Sete 1</h3>', false)
            ->assertDontSee('<h3>Sete 2</h3>', false);
    }

    #[Test]
    public function professor_pode_escolher_um_plano(): void
    {
        $professor = User::factory()->create(['role' => 'professor']);

        $this->actingAs($professor)
            ->post(route('meu-objetivo.plano.store'), ['plano_id' => 2])
            ->assertRedirect(route('meu-objetivo'));

        $this->assertSame(2, $professor->fresh()->plano_id);

        $this->get(route('meu-objetivo'))
            ->assertOk()
            ->assertSee('Seu plano atual: Sete 2')
            ->assertSee('<h3>Sete 2</h3>', false)
            ->assertDontSee('<h3>Sete 1</h3>', false)
            ->assertDontSee('<h3>Sete 3</h3>', false);
    }

    #[Test]
    public function meu_objetivo_indica_como_escolher_quando_usuario_ainda_nao_tem_plano(): void
    {
        $aluno = User::factory()->create(['role' => 'aluno', 'plano_id' => null]);

        $this->actingAs($aluno)
            ->get(route('meu-objetivo'))
            ->assertOk()
            ->assertSee('Você ainda não escolheu um plano.')
            ->assertSee('Escolha um plano na página principal')
            ->assertDontSee('<h3>Sete 1</h3>', false)
            ->assertDontSee('<h3>Sete 2</h3>', false)
            ->assertDontSee('<h3>Sete 3</h3>', false);
    }

    #[Test]
    public function rejeita_plano_inexistente_sem_alterar_o_plano_atual(): void
    {
        $aluno = User::factory()->create(['plano_id' => 1]);

        $this->from(route('meu-objetivo'))
            ->actingAs($aluno)
            ->post(route('meu-objetivo.plano.store'), ['plano_id' => 4])
            ->assertSessionHasErrors(['plano_id' => 'Escolha um dos planos disponíveis.']);

        $this->assertSame(1, $aluno->fresh()->plano_id);
    }

    #[Test]
    public function visitante_nao_pode_escolher_um_plano(): void
    {
        $this->post(route('meu-objetivo.plano.store'), ['plano_id' => 1])
            ->assertRedirect('/login');
    }
}
