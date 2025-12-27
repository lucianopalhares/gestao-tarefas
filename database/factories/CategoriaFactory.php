<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Modules\Categorias\Domain\Entities\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\Categorias\Domain\Entities\Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * O nome do modelo correspondente à factory
     */
    protected $model = Categoria::class;

    /**
     * Define o estado padrão do modelo
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'cor' => fake()->hexColor(),
        ];
    }
}
