<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Modules\Tarefas\Domain\Entities\Tarefa;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tarefa
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class TarefaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'categoria_id' => $this->categoria_id,
            'prioridade' => $this->prioridade,
            'status' => $this->status,
            'data_vencimento' => $this->data_vencimento->format('Y-m-d H:i:s'),
            'data_conclusao' => $this->data_conclusao?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
