<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Domain\Entities;

use App\Modules\Categorias\Domain\Entities\Categoria;
use App\Traits\HasUuid;
use Database\Factories\TarefaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class Tarefa extends Model
{
    use HasFactory, HasUuid;

    /**
     * A tabela associada ao modelo
     */
    protected $table = 'tarefas';

    /**
     * Os atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'titulo',
        'descricao',
        'categoria_id',
        'prioridade',
        'status',
        'data_vencimento',
        'data_conclusao',
    ];

    /**
     * Os atributos que devem ser convertidos para tipos nativos
     */
    protected $casts = [
        'data_vencimento' => 'datetime',
        'data_conclusao' => 'datetime',
    ];

    /**
     * Relacionamento: Uma tarefa pertence a uma categoria
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Cria uma nova instância da factory para o modelo
     */
    protected static function newFactory(): TarefaFactory
    {
        return TarefaFactory::new();
    }
}
