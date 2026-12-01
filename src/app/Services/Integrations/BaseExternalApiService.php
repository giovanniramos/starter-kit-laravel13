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
     * Execute a GET request against the external API and normalize error handling.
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
     * Execute a cached GET request. Errors are never cached because exceptions abort storage.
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
