<?php

declare(strict_types=1);

namespace App\Modules\Tarefas\Application\DTOs;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
readonly class CreateTarefaDTO
{
    public function __construct(
        public string $titulo,
        public ?string $descricao,
        public string $categoria_id,
        public string $prioridade,
        public string $status,
        public string $data_vencimento,
        public ?string $data_conclusao,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            titulo: $data['titulo'],
            descricao: $data['descricao'] ?? null,
            categoria_id: $data['categoria_id'],
            prioridade: $data['prioridade'],
            status: $data['status'] ?? 'pendente',
            data_vencimento: $data['data_vencimento'],
            data_conclusao: $data['data_conclusao'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'categoria_id' => $this->categoria_id,
            'prioridade' => $this->prioridade,
            'status' => $this->status,
            'data_vencimento' => $this->data_vencimento,
            'data_conclusao' => $this->data_conclusao,
        ];
    }
}
