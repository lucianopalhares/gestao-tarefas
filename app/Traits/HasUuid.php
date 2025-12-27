<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
trait HasUuid
{
    /**
     * Boot da trait para gerar UUID automaticamente
     */
    protected static function bootHasUuid(): void
    {
        static::creating(function (Model $model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid()->toString();
            }
        });
    }

    /**
     * Indica que a chave primária não é auto-incrementável
     */
    public function getIncrementing(): bool
    {
        return false;
    }

    /**
     * Define o tipo da chave primária como string
     */
    public function getKeyType(): string
    {
        return 'string';
    }
}
