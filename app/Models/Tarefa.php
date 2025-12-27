<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasUuid;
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
}
