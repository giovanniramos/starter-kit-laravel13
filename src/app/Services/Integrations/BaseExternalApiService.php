<?php

declare(strict_types=1);

namespace App\Services\Integrations;

use App\Exceptions\ExternalApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;

abstract class BaseExternalApiService
{
    abstract protected function serviceName(): string;

    abstract protected function client(): PendingRequest;

    /**
     * Executa uma requisição GET na API externa e padroniza o tratamento de falhas.
     *
     * Mapeia HTTP 400 para 422, 404 para 404 e falhas de rede/5xx/JSON inválido para 503
     * via ExternalApiException, evitando blocos try/catch repetitivos nos controllers.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     *
     * @throws ExternalApiException
     */
    protected function getJson(
        string $uri,
        string $notFoundMessage,
        string $invalidInputMessage,
        string $unavailableMessage,
        array $query = [],
    ): array {
        try {
            $response = $this->client()->get($uri, $query);

            if ($response->notFound()) {
                throw ExternalApiException::notFound($this->serviceName(), $notFoundMessage);
            }

            if ($response->badRequest()) {
                throw ExternalApiException::invalidInput($this->serviceName(), $invalidInputMessage);
            }

            $response->throw();
        } catch (ExternalApiException $exception) {
            throw $exception;
        } catch (ConnectionException|RequestException $exception) {
            throw ExternalApiException::unavailable($this->serviceName(), $unavailableMessage, $exception);
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw ExternalApiException::unavailable($this->serviceName(), $unavailableMessage);
        }

        return $payload;
    }

    /**
     * Executa uma requisição GET com cache para evitar chamadas repetidas à API externa.
     *
     * Falhas lançam ExternalApiException dentro da closure, garantindo que respostas
     * 404/422/503 nunca sejam cacheadas. Informe $ttlSeconds <= 0 para desativar o cache.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     *
     * @throws ExternalApiException
     */
    protected function getCachedJson(
        string $cacheKey,
        int $ttlSeconds,
        string $uri,
        string $notFoundMessage,
        string $invalidInputMessage,
        string $unavailableMessage,
        array $query = [],
    ): array {
        if ($ttlSeconds <= 0) {
            return $this->getJson($uri, $notFoundMessage, $invalidInputMessage, $unavailableMessage, $query);
        }

        return Cache::remember(
            $cacheKey,
            $ttlSeconds,
            fn(): array => $this->getJson($uri, $notFoundMessage, $invalidInputMessage, $unavailableMessage, $query),
        );
    }
}
