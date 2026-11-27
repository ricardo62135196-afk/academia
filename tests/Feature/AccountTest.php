<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function pagina_exibe_as_informacoes_da_conta_autenticada(): void
    {
        $primeiroUsuario = User::factory()->create([
            'name' => 'Marina Costa',
            'email' => 'marina@example.com',
            'telefone' => '47999999999',
            'data_nascimento' => '1985-06-15',
        ]);
        $segundoUsuario = User::factory()->create([
            'name' => 'Joao Souza',
            'email' => 'joao@example.com',
            'telefone' => '11988887777',
            'data_nascimento' => '1990-02-20',
        ]);

        $this->actingAs($primeiroUsuario)
            ->get('/minha-conta')
            ->assertOk()
            ->assertSee('value="Marina Costa"', false)
            ->assertSee('value="marina@example.com"', false)
            ->assertSee('value="47999999999"', false)
            ->assertSee('value="1985-06-15"', false)
            ->assertDontSee('value="Joao Souza"', false);

        $this->actingAs($segundoUsuario)
            ->get('/minha-conta')
            ->assertOk()
            ->assertSee('value="Joao Souza"', false)
            ->assertSee('value="joao@example.com"', false)
            ->assertSee('value="11988887777"', false)
            ->assertSee('value="1990-02-20"', false)
            ->assertDontSee('value="Marina Costa"', false);
    }

    #[Test]
    public function conta_de_professor_exibe_informacoes_profissionais_do_perfil_vinculado(): void
    {
        $professor = User::factory()->create([
            'name' => 'Lucas Pereira',
            'role' => 'professor',
        ]);

        Professor::query()->create([
            'user_id' => $professor->id,
            'nome' => 'Lucas Pereira',
            'profissao' => 'Personal trainer',
            'email' => $professor->email,
            'telefone' => '47999999999',
            'cpf' => '529.982.247-25',
            'modalidade' => 'Pilates',
            'especialidades' => ['Yoga', 'Respiração'],
            'biografia' => 'Instrutor com experiência em aulas e atendimento individualizado.',
            'horario_trabalho' => 'Segunda a sexta, 08:00 às 16:00',
            'foto' => 'img/professores/padrao.svg',
            'ativo' => false,
        ]);

        $this->actingAs($professor)
            ->get(route('minha-conta'))
            ->assertOk()
            ->assertSee('Informações profissionais')
            ->assertSee('Aguardando aprovação')
            ->assertSee('Personal trainer')
            ->assertSee('529.982.247-25')
            ->assertSee('Pilates')
            ->assertSee('Segunda a sexta, 08:00 às 16:00')
            ->assertSee('Yoga')
            ->assertSee('Respiração')
            ->assertSee('Instrutor com experiência em aulas e atendimento individualizado.');
    }

    #[Test]
    public function conta_de_aluno_nao_exibe_informacoes_profissionais(): void
    {
        $aluno = User::factory()->create(['role' => 'aluno']);

        $this->actingAs($aluno)
            ->get(route('minha-conta'))
            ->assertOk()
            ->assertDontSee('Informações profissionais');
    }

    #[Test]
    public function usuario_pode_salvar_data_de_nascimento(): void
    {
        $usuario = User::factory()->create(['data_nascimento' => null]);

        $this->actingAs($usuario)
            ->put(route('minha-conta.update'), ['data_nascimento' => '1995-08-21'])
            ->assertRedirect(route('minha-conta'))
            ->assertSessionHas('sucesso');

        $this->assertSame('1995-08-21', $usuario->fresh()->data_nascimento->format('Y-m-d'));
    }

    #[Test]
    public function usuario_nao_pode_salvar_data_de_nascimento_futura(): void
    {
        $usuario = User::factory()->create(['data_nascimento' => '1990-04-20']);

        $this->actingAs($usuario)
            ->put(route('minha-conta.update'), ['data_nascimento' => '2999-01-01'])
            ->assertSessionHasErrors('data_nascimento');

        $this->assertSame('1990-04-20', $usuario->fresh()->data_nascimento->format('Y-m-d'));
    }

    #[Test]
    public function visitante_e_redirecionado_ao_tentar_salvar_data_de_nascimento(): void
    {
        $this->put(route('minha-conta.update'), ['data_nascimento' => '1995-08-21'])
            ->assertRedirect('/login');
    }
}
