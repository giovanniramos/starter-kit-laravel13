<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\BrasilApi\CnpjData;
use App\Rules\CnpjRule;
use App\Services\Integrations\BaseExternalApiService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class BrasilApiService extends BaseExternalApiService
{
    public function consultarCnpj(string $cnpj): CnpjData
    {
        $sanitizedCnpj = CnpjRule::sanitize($cnpj);

        $payload = $this->getCachedJson(
            cacheKey: "brasilapi:cnpj:{$sanitizedCnpj}",
            ttlSeconds: (int) config('services.brasilapi.cache_ttl', 3600),
            uri: "/cnpj/v1/{$sanitizedCnpj}",
            notFoundMessage: 'CNPJ não encontrado na base consultada.',
            invalidInputMessage: 'O CNPJ informado é inválido.',
            unavailableMessage: 'A consulta de CNPJ está temporariamente indisponível. Tente novamente em instantes.',
        );

        return CnpjData::fromBrasilApi($payload, $sanitizedCnpj);
    }

    protected function serviceName(): string
    {
        return 'brasilapi';
    }

    protected function client(): PendingRequest
    {
        /** @var PendingRequest $client */
        $client = Http::brasilApi();

        return $client;
    }
}
