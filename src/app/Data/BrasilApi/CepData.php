<?php

declare(strict_types=1);

namespace App\Data\BrasilApi;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
final readonly class CepData implements Arrayable
{
    public function __construct(
        public string $cep,
        public ?string $logradouro,
        public ?string $bairro,
        public ?string $cidade,
        public ?string $uf,
        public ?string $ibgeCidade,
        public ?string $ibgeUf,
        public ?string $timezone,
        public ?string $latitude,
        public ?string $longitude,
    ) {}

    /**
     * Mapeia o payload bruto de /cep/v2 da BrasilAPI para um DTO tipado.
     *
     * Trata de forma defensiva objetos aninhados opcionais (ibge, location.coordinates),
     * que a BrasilAPI pode omitir ou retornar como array vazio sem geocodificação.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function fromBrasilApi(array $payload, string $fallbackCep): self
    {
        $ibge = is_array($payload['ibge'] ?? null) ? $payload['ibge'] : [];
        $location = is_array($payload['location'] ?? null) ? $payload['location'] : [];
        $coordinates = is_array($location['coordinates'] ?? null) ? $location['coordinates'] : [];

        return new self(
            cep: (string) ($payload['cep'] ?? $fallbackCep),
            logradouro: self::nullableString($payload['street'] ?? null),
            bairro: self::nullableString($payload['neighborhood'] ?? null),
            cidade: self::nullableString($payload['city'] ?? null),
            uf: self::nullableString($payload['state'] ?? null),
            ibgeCidade: self::nullableString($ibge['city'] ?? null),
            ibgeUf: self::nullableString($ibge['state'] ?? null),
            timezone: self::nullableString($payload['timezoneName'] ?? null),
            latitude: self::nullableString($coordinates['latitude'] ?? null),
            longitude: self::nullableString($coordinates['longitude'] ?? null),
        );
    }

    /**
     * @return array{
     *     cep: string,
     *     logradouro: ?string,
     *     bairro: ?string,
     *     cidade: ?string,
     *     uf: ?string,
     *     ibge_cidade: ?string,
     *     ibge_uf: ?string,
     *     timezone: ?string,
     *     coordenadas: ?array{latitude: ?string, longitude: ?string},
     * }
     */
    public function toArray(): array
    {
        $coordenadas = ($this->latitude !== null || $this->longitude !== null)
            ? [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ]
            : null;

        return [
            'cep' => $this->cep,
            'logradouro' => $this->logradouro,
            'bairro' => $this->bairro,
            'cidade' => $this->cidade,
            'uf' => $this->uf,
            'ibge_cidade' => $this->ibgeCidade,
            'ibge_uf' => $this->ibgeUf,
            'timezone' => $this->timezone,
            'coordenadas' => $coordenadas,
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
