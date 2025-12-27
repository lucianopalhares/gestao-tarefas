<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Application\DTOs;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
readonly class UpdateTarefaDTO
{
    public function __construct(
        public ?string $titulo = null,
        public ?string $descricao = null,
        public ?string $categoria_id = null,
        public ?string $prioridade = null,
        public ?string $status = null,
        public ?string $data_vencimento = null,
        public ?string $data_conclusao = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            titulo: $data['titulo'] ?? null,
            descricao: $data['descricao'] ?? null,
            categoria_id: $data['categoria_id'] ?? null,
            prioridade: $data['prioridade'] ?? null,
            status: $data['status'] ?? null,
            data_vencimento: $data['data_vencimento'] ?? null,
            data_conclusao: $data['data_conclusao'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'categoria_id' => $this->categoria_id,
            'prioridade' => $this->prioridade,
            'status' => $this->status,
            'data_vencimento' => $this->data_vencimento,
            'data_conclusao' => $this->data_conclusao,
        ], fn ($value) => $value !== null);
    }
}
