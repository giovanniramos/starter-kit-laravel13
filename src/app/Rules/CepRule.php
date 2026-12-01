<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class CepRule implements ValidationRule
{
    public const string PATTERN = '/^[0-9]{8}$/';

    public static function sanitize(?string $value): string
    {
        return preg_replace('/[.\-\s]/', '', (string) $value) ?? '';
    }

    public static function isValid(?string $value): bool
    {
        return preg_match(self::PATTERN, self::sanitize($value)) === 1;
    }

    /**
     * Formata um CEP válido de 8 dígitos para o padrão canônico XXXXX-XXX.
     *
     * Preserva entradas inválidas (apenas com trim) para que as regras de validação as rejeitem.
     */
    public static function format(?string $value): string
    {
        $sanitized = self::sanitize($value);

        if (! self::isValid($sanitized)) {
            return trim((string) $value);
        }

        return sprintf('%s-%s', substr($sanitized, 0, 5), substr($sanitized, 5, 3));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! self::isValid($value)) {
            $fail('O CEP deve conter exatamente 8 dígitos numéricos.');
        }
    }
}
