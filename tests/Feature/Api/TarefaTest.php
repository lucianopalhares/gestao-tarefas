<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Modules\Tarefas\Domain\Entities\Tarefa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarefaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa a listagem de todas as tarefas
     */
    public function test_pode_listar_todas_tarefas(): void
    {
        // Arrange: Criar categoria e tarefas
        $categoria = Categoria::factory()->create();
        Tarefa::factory()->count(3)->create(['categoria_id' => $categoria->id]);

        // Act: Fazer requisição GET
        $response = $this->getJson('/api/tarefas');

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'titulo',
                        'descricao',
                        'categoria',
                        'categoria_id',
                        'prioridade',
                        'status',
                        'data_vencimento',
                        'data_conclusao',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);
    }

    /**
     * Testa a criação de uma nova tarefa com UUID
     */
    public function test_pode_criar_tarefa_com_uuid(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $dados = [
            'titulo' => 'Reunião importante',
            'descricao' => 'Reunião com a equipe',
            'categoria_id' => $categoria->id,
            'prioridade' => 'alta',
            'status' => 'pendente',
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar resposta
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'titulo', 'categoria', 'prioridade', 'status'],
            ])
            ->assertJson([
                'data' => [
                    'titulo' => 'Reunião importante',
                    'prioridade' => 'alta',
                    'status' => 'pendente',
                ],
            ]);

        // Verificar se o ID é um UUID válido
        $id = $response->json('data.id');
        $this->assertTrue($this->isValidUuid($id));

        // Verificar se foi salvo no banco
        $this->assertDatabaseHas('tarefas', [
            'titulo' => 'Reunião importante',
            'categoria_id' => $categoria->id,
        ]);
    }

    /**
     * Testa erro de validação ao criar tarefa sem título
     */
    public function test_erro_ao_criar_tarefa_sem_titulo(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $dados = [
            'categoria_id' => $categoria->id,
            'prioridade' => 'alta',
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['titulo']);
    }

    /**
     * Testa erro ao criar tarefa com prioridade inválida
     */
    public function test_erro_ao_criar_tarefa_com_prioridade_invalida(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $dados = [
            'titulo' => 'Tarefa teste',
            'categoria_id' => $categoria->id,
            'prioridade' => 'super_urgente', // Inválido
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['prioridade']);
    }

    /**
     * Testa erro ao criar tarefa com status inválido
     */
    public function test_erro_ao_criar_tarefa_com_status_invalido(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $dados = [
            'titulo' => 'Tarefa teste',
            'categoria_id' => $categoria->id,
            'prioridade' => 'alta',
            'status' => 'arquivada', // Inválido
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    /**
     * Testa erro ao criar tarefa com categoria inexistente
     */
    public function test_erro_ao_criar_tarefa_com_categoria_inexistente(): void
    {
        // Arrange: UUID de categoria que não existe
        $uuidInexistente = '550e8400-e29b-41d4-a716-446655440000';

        $dados = [
            'titulo' => 'Tarefa teste',
            'categoria_id' => $uuidInexistente,
            'prioridade' => 'alta',
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['categoria_id']);
    }

    /**
     * Testa a exibição de uma tarefa específica com categoria
     */
    public function test_pode_exibir_tarefa_com_categoria(): void
    {
        // Arrange: Criar categoria e tarefa
        $categoria = Categoria::factory()->create(['nome' => 'Trabalho']);
        $tarefa = Tarefa::factory()->create([
            'titulo' => 'Reunião importante',
            'categoria_id' => $categoria->id,
        ]);

        // Act: Fazer requisição GET
        $response = $this->getJson("/api/tarefas/{$tarefa->id}");

        // Assert: Verificar resposta com relacionamento
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $tarefa->id,
                    'titulo' => 'Reunião importante',
                    'categoria' => [
                        'id' => $categoria->id,
                        'nome' => 'Trabalho',
                    ],
                ],
            ]);
    }

    /**
     * Testa erro ao buscar tarefa inexistente
     */
    public function test_erro_ao_buscar_tarefa_inexistente(): void
    {
        // Arrange: UUID que não existe
        $uuidInexistente = '550e8400-e29b-41d4-a716-446655440000';

        // Act: Fazer requisição GET
        $response = $this->getJson("/api/tarefas/{$uuidInexistente}");

        // Assert: Verificar erro 404
        $response->assertStatus(404)
            ->assertJson(['message' => 'Tarefa não encontrada.']);
    }

    /**
     * Testa a atualização de uma tarefa
     */
    public function test_pode_atualizar_tarefa(): void
    {
        // Arrange: Criar categoria e tarefa
        $categoria = Categoria::factory()->create();
        $tarefa = Tarefa::factory()->create([
            'titulo' => 'Tarefa original',
            'categoria_id' => $categoria->id,
            'status' => 'pendente',
        ]);

        $dadosAtualizados = [
            'titulo' => 'Tarefa atualizada',
            'status' => 'em_andamento',
        ];

        // Act: Fazer requisição PUT
        $response = $this->putJson("/api/tarefas/{$tarefa->id}", $dadosAtualizados);

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $tarefa->id,
                    'titulo' => 'Tarefa atualizada',
                    'status' => 'em_andamento',
                ],
            ]);

        // Verificar se foi atualizado no banco
        $this->assertDatabaseHas('tarefas', [
            'id' => $tarefa->id,
            'titulo' => 'Tarefa atualizada',
            'status' => 'em_andamento',
        ]);
    }

    /**
     * Testa a remoção de uma tarefa
     */
    public function test_pode_remover_tarefa(): void
    {
        // Arrange: Criar categoria e tarefa
        $categoria = Categoria::factory()->create();
        $tarefa = Tarefa::factory()->create(['categoria_id' => $categoria->id]);

        // Act: Fazer requisição DELETE
        $response = $this->deleteJson("/api/tarefas/{$tarefa->id}");

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson(['message' => 'Tarefa removida com sucesso.']);

        // Verificar se foi removida do banco
        $this->assertDatabaseMissing('tarefas', [
            'id' => $tarefa->id,
        ]);
    }

    /**
     * Testa marcar tarefa como concluída (PATCH)
     */
    public function test_pode_marcar_tarefa_como_concluida(): void
    {
        // Arrange: Criar categoria e tarefa pendente
        $categoria = Categoria::factory()->create();
        $tarefa = Tarefa::factory()->create([
            'categoria_id' => $categoria->id,
            'status' => 'pendente',
            'data_conclusao' => null,
        ]);

        // Act: Fazer requisição PATCH para concluir
        $response = $this->patchJson("/api/tarefas/{$tarefa->id}/concluir");

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $tarefa->id,
                    'status' => 'concluida',
                ],
            ]);

        // Verificar se foi atualizado no banco
        $tarefa->refresh();
        $this->assertEquals('concluida', $tarefa->status);
        $this->assertNotNull($tarefa->data_conclusao);
    }

    /**
     * Testa erro ao marcar tarefa inexistente como concluída
     */
    public function test_erro_ao_marcar_tarefa_inexistente_como_concluida(): void
    {
        // Arrange: UUID que não existe
        $uuidInexistente = '550e8400-e29b-41d4-a716-446655440000';

        // Act: Fazer requisição PATCH
        $response = $this->patchJson("/api/tarefas/{$uuidInexistente}/concluir");

        // Assert: Verificar erro 404
        $response->assertStatus(404)
            ->assertJson(['message' => 'Tarefa não encontrada.']);
    }

    /**
     * Testa que tarefas são criadas com status padrão 'pendente'
     */
    public function test_tarefa_criada_com_status_padrao_pendente(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $dados = [
            'titulo' => 'Nova tarefa',
            'categoria_id' => $categoria->id,
            'prioridade' => 'media',
            'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
            // Não informar status
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/tarefas', $dados);

        // Assert: Verificar que o status padrão é 'pendente'
        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'status' => 'pendente',
                ],
            ]);
    }

    /**
     * Testa validação de todas as prioridades válidas
     */
    public function test_aceita_todas_prioridades_validas(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $prioridades = ['urgente', 'alta', 'media', 'baixa'];

        foreach ($prioridades as $prioridade) {
            $dados = [
                'titulo' => "Tarefa com prioridade {$prioridade}",
                'categoria_id' => $categoria->id,
                'prioridade' => $prioridade,
                'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
            ];

            // Act: Fazer requisição POST
            $response = $this->postJson('/api/tarefas', $dados);

            // Assert: Verificar sucesso
            $response->assertStatus(201)
                ->assertJson([
                    'data' => [
                        'prioridade' => $prioridade,
                    ],
                ]);
        }
    }

    /**
     * Testa validação de todos os status válidos
     */
    public function test_aceita_todos_status_validos(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        $statusList = ['pendente', 'em_andamento', 'concluida', 'cancelada'];

        foreach ($statusList as $status) {
            $dados = [
                'titulo' => "Tarefa com status {$status}",
                'categoria_id' => $categoria->id,
                'prioridade' => 'media',
                'status' => $status,
                'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
            ];

            // Act: Fazer requisição POST
            $response = $this->postJson('/api/tarefas', $dados);

            // Assert: Verificar sucesso
            $response->assertStatus(201)
                ->assertJson([
                    'data' => [
                        'status' => $status,
                    ],
                ]);
        }
    }

    /**
     * Helper para validar UUID
     */
    private function isValidUuid(string $uuid): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $uuid) === 1;
    }
}
