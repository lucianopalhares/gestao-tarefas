<?php

declare(strict_types=1);

namespace App\Modules\Categorias\Application\DTOs;

/**
 * DTO para criação de uma nova categoria
 *
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
readonly class CreateCategoriaDTO
{
    /**
     * @param  string  $nome  Nome da categoria
     * @param  string  $cor  Cor da categoria em formato hexadecimal
     */
    public function __construct(
        public string $nome,
        public string $cor,
    ) {}

    /**
     * Cria um DTO a partir de um array de dados
     *
     * @param  array  $data  Array contendo nome e cor
     */
    public static function fromArray(array $data): self
    {
        return new self(
            nome: $data['nome'],
            cor: $data['cor'],
        );
    }

    /**
     * Converte o DTO para array
     */
    public function toArray(): array
    {
        return [
            'nome' => $this->nome,
            'cor' => $this->cor,
        ];
    }
}
