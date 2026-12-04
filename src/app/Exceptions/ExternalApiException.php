<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ExternalApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly string $service,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public static function invalidInput(string $service, string $message): self
    {
        return new self($message, Response::HTTP_UNPROCESSABLE_ENTITY, $service);
    }

    public static function notFound(string $service, string $message): self
    {
        return new self($message, Response::HTTP_NOT_FOUND, $service);
    }

    public static function unavailable(string $service, string $message, ?Throwable $previous = null): self
    {
        return new self($message, Response::HTTP_SERVICE_UNAVAILABLE, $service, $previous);
    }

    /**
     * Reporta apenas falhas de servidor/indisponibilidade externa (5xx), evitando poluir
     * os logs com resultados esperados de cliente/domínio como 404 ou 422.
     */
    public function report(): bool
    {
        return $this->statusCode >= Response::HTTP_INTERNAL_SERVER_ERROR;
    }

    /**
     * Serializa automaticamente erros de integração como JSON pelo handler do Laravel,
     * eliminando traduções manuais com try/catch dentro dos controllers da API.
     */
    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], $this->statusCode);
    }
}
