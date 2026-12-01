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

    public function report(): bool
    {
        return $this->statusCode >= Response::HTTP_INTERNAL_SERVER_ERROR;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], $this->statusCode);
    }
}
