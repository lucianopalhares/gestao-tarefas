<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Application\DTOs;

/**
 * DTO para atualização de uma categoria existente
 *
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
readonly class UpdateCategoriaDTO
{
    /**
     * @param  string|null  $nome  Nome da categoria (opcional)
     * @param  string|null  $cor  Cor da categoria em formato hexadecimal (opcional)
     */
    public function __construct(
        public ?string $nome = null,
        public ?string $cor = null,
    ) {}

    /**
     * Cria um DTO a partir de um array de dados
     *
     * @param  array  $data  Array contendo nome e/ou cor
     */
    public static function fromArray(array $data): self
    {
        return new self(
            nome: $data['nome'] ?? null,
            cor: $data['cor'] ?? null,
        );
    }

    /**
     * Converte o DTO para array removendo valores nulos
     */
    public function toArray(): array
    {
        return array_filter([
            'nome' => $this->nome,
            'cor' => $this->cor,
        ], fn ($value) => $value !== null);
    }
}
