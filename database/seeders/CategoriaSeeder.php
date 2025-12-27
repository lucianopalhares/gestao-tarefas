<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Categorias\Domain\Entities\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nome' => 'Trabalho',
                'cor' => '#3B82F6', // Azul
            ],
            [
                'nome' => 'Pessoal',
                'cor' => '#10B981', // Verde
            ],
            [
                'nome' => 'Estudos',
                'cor' => '#8B5CF6', // Roxo
            ],
            [
                'nome' => 'Saúde',
                'cor' => '#EF4444', // Vermelho
            ],
            [
                'nome' => 'Compras',
                'cor' => '#F59E0B', // Laranja
            ],
            [
                'nome' => 'Lazer',
                'cor' => '#EC4899', // Rosa
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
