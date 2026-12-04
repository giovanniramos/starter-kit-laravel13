<?php

declare(strict_types=1);

namespace App\Data\BrasilApi;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, ?string>
 */
final readonly class CnpjData implements Arrayable
{
    public function __construct(
        public string $razaoSocial,
        public ?string $nomeFantasia,
        public string $cnpj,
        public ?string $email,
        public ?string $telefone,
        public ?string $cidade,
        public ?string $uf,
    ) {}

    /**
     * Mapeia o payload bruto de /cnpj/v1 da BrasilAPI para um DTO tipado.
     *
     * Usa ddd_telefone_2 como fallback quando ddd_telefone_1 está vazio e converte
     * strings vazias retornadas pela API externa para null.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function fromBrasilApi(array $payload, string $fallbackCnpj): self
    {
        return new self(
            razaoSocial: (string) ($payload['razao_social'] ?? ''),
            nomeFantasia: self::nullableString($payload['nome_fantasia'] ?? null),
            cnpj: (string) ($payload['cnpj'] ?? $fallbackCnpj),
            email: self::nullableString($payload['email'] ?? null),
            telefone: self::nullableString($payload['ddd_telefone_1'] ?? null)
                ?? self::nullableString($payload['ddd_telefone_2'] ?? null),
            cidade: self::nullableString($payload['municipio'] ?? null),
            uf: self::nullableString($payload['uf'] ?? null),
        );
    }

    /**
     * @return array{razao_social: string, nome_fantasia: ?string, cnpj: string, email: ?string, telefone: ?string, cidade: ?string, uf: ?string}
     */
    public function toArray(): array
    {
        return [
            'razao_social' => $this->razaoSocial,
            'nome_fantasia' => $this->nomeFantasia,
            'cnpj' => $this->cnpj,
            'email' => $this->email,
            'telefone' => $this->telefone,
            'cidade' => $this->cidade,
            'uf' => $this->uf,
        ];
    }

    private static function nullableString(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
