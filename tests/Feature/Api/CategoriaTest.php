<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Modules\Categorias\Domain\Entities\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa a listagem de todas as categorias
     */
    public function test_pode_listar_todas_categorias(): void
    {
        // Arrange: Criar categorias de teste
        Categoria::factory()->count(3)->create();

        // Act: Fazer requisição GET
        $response = $this->getJson('/api/categorias');

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nome', 'cor', 'created_at', 'updated_at'],
                ],
            ]);
    }

    /**
     * Testa a criação de uma nova categoria com UUID
     */
    public function test_pode_criar_categoria_com_uuid(): void
    {
        // Arrange: Preparar dados
        $dados = [
            'nome' => 'Trabalho',
            'cor' => '#FF5733',
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/categorias', $dados);

        // Assert: Verificar resposta
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'nome', 'cor', 'created_at', 'updated_at'],
            ])
            ->assertJson([
                'data' => [
                    'nome' => 'Trabalho',
                    'cor' => '#FF5733',
                ],
            ]);

        // Verificar se o ID é um UUID válido
        $id = $response->json('data.id');
        $this->assertTrue($this->isValidUuid($id));

        // Verificar se foi salvo no banco
        $this->assertDatabaseHas('categorias', [
            'nome' => 'Trabalho',
            'cor' => '#FF5733',
        ]);
    }

    /**
     * Testa erro de validação ao criar categoria sem nome
     */
    public function test_erro_ao_criar_categoria_sem_nome(): void
    {
        // Arrange: Dados inválidos (sem nome)
        $dados = [
            'cor' => '#FF5733',
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/categorias', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nome']);
    }

    /**
     * Testa erro de validação ao criar categoria com cor inválida
     */
    public function test_erro_ao_criar_categoria_com_cor_invalida(): void
    {
        // Arrange: Dados inválidos (cor sem #)
        $dados = [
            'nome' => 'Trabalho',
            'cor' => 'FF5733', // Sem #
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/categorias', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cor']);
    }

    /**
     * Testa erro ao criar categoria com nome duplicado
     */
    public function test_erro_ao_criar_categoria_com_nome_duplicado(): void
    {
        // Arrange: Criar categoria existente
        Categoria::factory()->create(['nome' => 'Trabalho']);

        $dados = [
            'nome' => 'Trabalho', // Nome duplicado
            'cor' => '#FF5733',
        ];

        // Act: Fazer requisição POST
        $response = $this->postJson('/api/categorias', $dados);

        // Assert: Verificar erro de validação
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nome']);
    }

    /**
     * Testa a exibição de uma categoria específica
     */
    public function test_pode_exibir_categoria_especifica(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create([
            'nome' => 'Pessoal',
            'cor' => '#10B981',
        ]);

        // Act: Fazer requisição GET
        $response = $this->getJson("/api/categorias/{$categoria->id}");

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $categoria->id,
                    'nome' => 'Pessoal',
                    'cor' => '#10B981',
                ],
            ]);
    }

    /**
     * Testa erro ao buscar categoria inexistente
     */
    public function test_erro_ao_buscar_categoria_inexistente(): void
    {
        // Arrange: UUID que não existe
        $uuidInexistente = '550e8400-e29b-41d4-a716-446655440000';

        // Act: Fazer requisição GET
        $response = $this->getJson("/api/categorias/{$uuidInexistente}");

        // Assert: Verificar erro 404
        $response->assertStatus(404)
            ->assertJson(['message' => 'Categoria não encontrada.']);
    }

    /**
     * Testa a atualização de uma categoria
     */
    public function test_pode_atualizar_categoria(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create([
            'nome' => 'Trabalho',
            'cor' => '#FF5733',
        ]);

        $dadosAtualizados = [
            'nome' => 'Trabalho Atualizado',
            'cor' => '#00FF00',
        ];

        // Act: Fazer requisição PUT
        $response = $this->putJson("/api/categorias/{$categoria->id}", $dadosAtualizados);

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $categoria->id,
                    'nome' => 'Trabalho Atualizado',
                    'cor' => '#00FF00',
                ],
            ]);

        // Verificar se foi atualizado no banco
        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'nome' => 'Trabalho Atualizado',
            'cor' => '#00FF00',
        ]);
    }

    /**
     * Testa a remoção de uma categoria
     */
    public function test_pode_remover_categoria(): void
    {
        // Arrange: Criar categoria
        $categoria = Categoria::factory()->create();

        // Act: Fazer requisição DELETE
        $response = $this->deleteJson("/api/categorias/{$categoria->id}");

        // Assert: Verificar resposta
        $response->assertStatus(200)
            ->assertJson(['message' => 'Categoria removida com sucesso.']);

        // Verificar se foi removida do banco
        $this->assertDatabaseMissing('categorias', [
            'id' => $categoria->id,
        ]);
    }

    /**
     * Testa erro ao remover categoria inexistente
     */
    public function test_erro_ao_remover_categoria_inexistente(): void
    {
        // Arrange: UUID que não existe
        $uuidInexistente = '550e8400-e29b-41d4-a716-446655440000';

        // Act: Fazer requisição DELETE
        $response = $this->deleteJson("/api/categorias/{$uuidInexistente}");

        // Assert: Verificar erro 404
        $response->assertStatus(404)
            ->assertJson(['message' => 'Categoria não encontrada.']);
    }

    /**
     * Helper para validar UUID
     */
    private function isValidUuid(string $uuid): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $uuid) === 1;
    }
}
