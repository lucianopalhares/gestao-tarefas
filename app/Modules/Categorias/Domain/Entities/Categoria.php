<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Domain\Entities;

use App\Modules\Tarefas\Domain\Entities\Tarefa;
use App\Traits\HasUuid;
use Database\Factories\CategoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class Categoria extends Model
{
    use HasFactory, HasUuid;

    /**
     * A tabela associada ao modelo
     */
    protected $table = 'categorias';

    /**
     * Os atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'cor',
    ];

    /**
     * Relacionamento: Uma categoria tem várias tarefas
     */
    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class, 'categoria_id');
    }

    /**
     * Cria uma nova instância da factory para o modelo
     */
    protected static function newFactory(): CategoriaFactory
    {
        return CategoriaFactory::new();
    }
}
