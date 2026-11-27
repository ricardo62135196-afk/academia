<?php

namespace Tests\Feature;

use App\Models\Aula;
use App\Models\Professor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AulasTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function professor_aprovado_pode_criar_aula_que_fica_disponivel_para_alunos(): void
    {
        $professor = $this->professorAprovado();

        $this->actingAs($professor)
            ->get(route('aulas.index'))
            ->assertOk()
            ->assertSee('Aulas')
            ->assertSee('Criar aula');

        $this->get(route('aulas.create'))
            ->assertOk()
            ->assertSee('Publicar aula');

        $this->post(route('aulas.store'), $this->dadosValidos())
            ->assertRedirect(route('aulas.index'))
            ->assertSessionHas('sucesso');

        $aula = Aula::query()->where('titulo', 'Pilates para iniciantes')->firstOrFail();

        $this->assertSame($professor->professor->id, $aula->professor_id);

        $this->actingAs(User::factory()->create(['role' => 'aluno']))
            ->get(route('aulas.index'))
            ->assertOk()
            ->assertSee('Pilates para iniciantes')
            ->assertSee('Inscrever-se');
    }

    #[Test]
    public function professor_sem_perfil_aprovado_nao_pode_criar_aulas(): void
    {
        $professor = $this->professorAprovado(false);

        $this->actingAs($professor)
            ->get(route('aulas.create'))
            ->assertForbidden();

        $this->post(route('aulas.store'), $this->dadosValidos())
            ->assertForbidden();
    }

    #[Test]
    public function aluno_pode_inscrever_se_uma_vez_na_aula(): void
    {
        $professor = $this->professorAprovado();
        $aula = $this->criarAula($professor);
        $aluno = User::factory()->create(['role' => 'aluno']);

        $this->actingAs($aluno)
            ->post(route('aulas.enroll', $aula))
            ->assertRedirect(route('aulas.index'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('aula_inscricoes', [
            'aula_id' => $aula->id,
            'user_id' => $aluno->id,
        ]);

        $this->from(route('aulas.index'))
            ->post(route('aulas.enroll', $aula))
            ->assertSessionHasErrors(['aula' => 'Você já está inscrito nesta aula.']);

        $this->assertDatabaseCount('aula_inscricoes', 1);
        $this->get(route('aulas.index'))
            ->assertOk()
            ->assertSee('Inscrito');
    }

    #[Test]
    public function impede_inscricao_quando_as_vagas_estao_preenchidas(): void
    {
        $professor = $this->professorAprovado();
        $aula = $this->criarAula($professor, ['vagas' => 1]);
        $primeiroAluno = User::factory()->create(['role' => 'aluno']);
        $segundoAluno = User::factory()->create(['role' => 'aluno']);
        $aula->alunos()->attach($primeiroAluno->id);

        $this->actingAs($segundoAluno)
            ->from(route('aulas.index'))
            ->post(route('aulas.enroll', $aula))
            ->assertSessionHasErrors(['aula' => 'As vagas desta aula já foram preenchidas.']);

        $this->assertDatabaseCount('aula_inscricoes', 1);
    }

    #[Test]
    public function somente_alunos_podem_se_inscrever_em_aulas(): void
    {
        $professor = $this->professorAprovado();
        $aula = $this->criarAula($professor);
        $outroProfessor = $this->professorAprovado(false, 'professor2@example.com');

        $this->actingAs($outroProfessor)
            ->post(route('aulas.enroll', $aula))
            ->assertForbidden();

        $this->assertDatabaseCount('aula_inscricoes', 0);
    }

    #[Test]
    public function rejeita_dados_invalidos_ao_criar_aula(): void
    {
        $professor = $this->professorAprovado();

        $this->actingAs($professor)
            ->from(route('aulas.create'))
            ->post(route('aulas.store'), $this->dadosValidos([
                'modalidade' => 'Dança',
                'inicio_em' => now()->subDay()->format('Y-m-d\TH:i'),
            ]))
            ->assertSessionHasErrors(['modalidade', 'inicio_em']);

        $this->assertDatabaseCount('aulas', 0);
    }

    private function professorAprovado(bool $ativo = true, string $email = 'professor@example.com'): User
    {
        $usuario = User::factory()->create([
            'email' => $email,
            'role' => 'professor',
        ]);

        Professor::query()->create([
            'user_id' => $usuario->id,
            'nome' => 'Professor Teste',
            'profissao' => 'Instrutor',
            'email' => $usuario->email,
            'cpf' => $email === 'professor@example.com' ? '529.982.247-25' : '111.444.777-35',
            'modalidade' => 'Pilates',
            'especialidades' => ['Condicionamento'],
            'biografia' => 'Professor com experiência em aulas e treinamento individual.',
            'horario_trabalho' => 'Segunda a sexta, 08:00 às 16:00',
            'foto' => 'img/professores/padrao.svg',
            'ativo' => $ativo,
        ]);

        return $usuario;
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function criarAula(User $professor, array $extra = []): Aula
    {
        return $professor->professor->aulas()->create($this->dadosValidos($extra));
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function dadosValidos(array $extra = []): array
    {
        return array_merge([
            'titulo' => 'Pilates para iniciantes',
            'modalidade' => 'Pilates',
            'descricao' => 'Aula introdutória com exercícios de mobilidade e respiração.',
            'inicio_em' => now()->addDay()->format('Y-m-d\TH:i'),
            'duracao_minutos' => 60,
            'vagas' => 10,
        ], $extra);
    }
}
