<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Modules\Tarefas\Domain\Entities\Tarefa;
use Illuminate\Database\Seeder;

class TarefaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar todas as categorias criadas
        $categorias = Categoria::all();

        if ($categorias->isEmpty()) {
            $this->command->warn('Nenhuma categoria encontrada. Execute o CategoriaSeeder primeiro.');

            return;
        }

        // Criar tarefas de exemplo para cada categoria
        $tarefas = [
            // Trabalho
            [
                'titulo' => 'Reunião de planejamento trimestral',
                'descricao' => 'Reunião com a equipe para definir metas do próximo trimestre',
                'categoria_nome' => 'Trabalho',
                'prioridade' => 'alta',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Revisar código do projeto XYZ',
                'descricao' => 'Code review das funcionalidades implementadas na sprint atual',
                'categoria_nome' => 'Trabalho',
                'prioridade' => 'urgente',
                'status' => 'em_andamento',
                'data_vencimento' => now()->addDay()->format('Y-m-d H:i:s'),
            ],
            // Pessoal
            [
                'titulo' => 'Organizar documentos pessoais',
                'descricao' => 'Separar e arquivar documentos importantes',
                'categoria_nome' => 'Pessoal',
                'prioridade' => 'media',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(7)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Ligar para a família',
                'descricao' => null,
                'categoria_nome' => 'Pessoal',
                'prioridade' => 'baixa',
                'status' => 'concluida',
                'data_vencimento' => now()->subDays(2)->format('Y-m-d H:i:s'),
                'data_conclusao' => now()->subDay()->format('Y-m-d H:i:s'),
            ],
            // Estudos
            [
                'titulo' => 'Estudar Laravel 11 - Novidades',
                'descricao' => 'Revisar documentação das novas features do Laravel 11',
                'categoria_nome' => 'Estudos',
                'prioridade' => 'alta',
                'status' => 'em_andamento',
                'data_vencimento' => now()->addDays(5)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Curso de PostgreSQL avançado',
                'descricao' => 'Completar módulos 3 e 4 do curso de banco de dados',
                'categoria_nome' => 'Estudos',
                'prioridade' => 'media',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(10)->format('Y-m-d H:i:s'),
            ],
            // Saúde
            [
                'titulo' => 'Consulta médica anual',
                'descricao' => 'Check-up de rotina com Dr. Silva',
                'categoria_nome' => 'Saúde',
                'prioridade' => 'urgente',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(2)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Academia - 3x por semana',
                'descricao' => 'Manter rotina de exercícios físicos',
                'categoria_nome' => 'Saúde',
                'prioridade' => 'media',
                'status' => 'em_andamento',
                'data_vencimento' => now()->addDays(30)->format('Y-m-d H:i:s'),
            ],
            // Compras
            [
                'titulo' => 'Comprar material de escritório',
                'descricao' => 'Papel, canetas, pastas e organizadores',
                'categoria_nome' => 'Compras',
                'prioridade' => 'baixa',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(15)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Supermercado mensal',
                'descricao' => 'Fazer compras do mês',
                'categoria_nome' => 'Compras',
                'prioridade' => 'alta',
                'status' => 'concluida',
                'data_vencimento' => now()->subDays(5)->format('Y-m-d H:i:s'),
                'data_conclusao' => now()->subDays(4)->format('Y-m-d H:i:s'),
            ],
            // Lazer
            [
                'titulo' => 'Assistir série recomendada',
                'descricao' => 'Começar a série que todos estão comentando',
                'categoria_nome' => 'Lazer',
                'prioridade' => 'baixa',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(20)->format('Y-m-d H:i:s'),
            ],
            [
                'titulo' => 'Jantar com amigos',
                'descricao' => 'Encontro mensal com o pessoal',
                'categoria_nome' => 'Lazer',
                'prioridade' => 'media',
                'status' => 'pendente',
                'data_vencimento' => now()->addDays(4)->format('Y-m-d H:i:s'),
            ],
        ];

        foreach ($tarefas as $tarefaData) {
            // Buscar a categoria pelo nome
            $categoria = $categorias->firstWhere('nome', $tarefaData['categoria_nome']);

            if (! $categoria) {
                $this->command->warn("Categoria '{['categoria_nome']}' não encontrada.");

                continue;
            }

            // Remover o campo categoria_nome e adicionar o categoria_id (UUID)
            unset($tarefaData['categoria_nome']);
            $tarefaData['categoria_id'] = $categoria->id;

            Tarefa::create($tarefaData);
        }

        $this->command->info('Tarefas criadas com sucesso e vinculadas às categorias!');
    }
}
