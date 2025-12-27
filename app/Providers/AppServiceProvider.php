<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Categorias\Domain\Repositories\CategoriaRepositoryInterface;
use App\Modules\Categorias\Infrastructure\Repositories\EloquentCategoriaRepository;
use App\Modules\Tarefas\Domain\Repositories\TarefaRepositoryInterface;
use App\Modules\Tarefas\Infrastructure\Repositories\EloquentTarefaRepository;
use Illuminate\Support\ServiceProvider;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind de repositórios DDD
        $this->app->bind(
            CategoriaRepositoryInterface::class,
            EloquentCategoriaRepository::class
        );

        $this->app->bind(
            TarefaRepositoryInterface::class,
            EloquentTarefaRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
