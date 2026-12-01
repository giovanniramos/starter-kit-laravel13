<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class CnpjRule implements ValidationRule
{
    /**
     * Aceita tanto o CNPJ numérico legado quanto o novo padrão alfanumérico da Receita Federal
     * (12 caracteres alfanuméricos seguidos por 2 dígitos verificadores numéricos).
     */
    public const string PATTERN = '/^[A-Z0-9]{12}[0-9]{2}$/';

    public static function sanitize(?string $value): string
    {
        return strtoupper(preg_replace('/[.\/\-\s]/', '', (string) $value) ?? '');
    }

    public static function isValid(?string $value): bool
    {
        return preg_match(self::PATTERN, self::sanitize($value)) === 1;
    }

    /**
     * Formata um CNPJ válido para o padrão canônico XX.XXX.XXX/XXXX-XX.
     *
     * Preserva entradas inválidas (apenas com trim) para que a validação do FormRequest
     * rejeite o payload com erro HTTP 422 claro em vez de alterar silenciosamente o dado.
     */
    public static function format(?string $value): string
    {
        $sanitized = self::sanitize($value);

        if (! self::isValid($sanitized)) {
            return trim((string) $value);
        }

        return sprintf(
            '%s.%s.%s/%s-%s',
            substr($sanitized, 0, 2),
            substr($sanitized, 2, 3),
            substr($sanitized, 5, 3),
            substr($sanitized, 8, 4),
            substr($sanitized, 12, 2),
        );
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! self::isValid($value)) {
            $fail('O CNPJ deve conter 14 caracteres alfanuméricos e terminar com dois números.');
        }
    }
}
