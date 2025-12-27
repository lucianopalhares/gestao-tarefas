<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Modules\Tarefas\Domain\Entities\Tarefa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Tarefas\Domain\Entities\Tarefa>
 */
class TarefaFactory extends Factory
{
    /**
     * O nome do modelo correspondente à factory
     */
    protected $model = Tarefa::class;

    /**
     * Define o estado padrão do modelo
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(4),
            'descricao' => fake()->paragraph(),
            'categoria_id' => Categoria::factory(),
            'prioridade' => fake()->randomElement(['urgente', 'alta', 'media', 'baixa']),
            'status' => fake()->randomElement(['pendente', 'em_andamento', 'concluida', 'cancelada']),
            'data_vencimento' => fake()->dateTimeBetween('now', '+30 days'),
            'data_conclusao' => fake()->optional(0.3)->dateTimeBetween('-10 days', 'now'),
        ];
    }
}
