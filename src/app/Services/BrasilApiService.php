<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\BrasilApi\CepData;
use App\Data\BrasilApi\CnpjData;
use App\Rules\CepRule;
use App\Rules\CnpjRule;
use App\Services\Integrations\BaseExternalApiService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class BrasilApiService extends BaseExternalApiService
{
    /**
     * Consulta dados cadastrais da empresa na BrasilAPI v1.
     *
     * Sanitiza o CNPJ antes de montar a chave de cache para que requisições com e sem
     * máscara compartilhem a mesma entrada em cache.
     */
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

    /**
     * Consulta dados de CEP (endereço, códigos IBGE, fuso horário e coordenadas) na BrasilAPI v2.
     *
     * Usa um TTL dedicado e mais longo (24h por padrão), pois dados de CEP raramente mudam.
     */
    public function consultarCep(string $cep): CepData
    {
        $sanitizedCep = CepRule::sanitize($cep);

        $payload = $this->getCachedJson(
            cacheKey: "brasilapi:cep:{$sanitizedCep}",
            ttlSeconds: (int) config('services.brasilapi.cep_cache_ttl', 86400),
            uri: "/cep/v2/{$sanitizedCep}",
            notFoundMessage: 'CEP não encontrado na base consultada.',
            invalidInputMessage: 'O CEP informado é inválido.',
            unavailableMessage: 'A consulta de CEP está temporariamente indisponível. Tente novamente em instantes.',
        );

        return CepData::fromBrasilApi($payload, $sanitizedCep);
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
