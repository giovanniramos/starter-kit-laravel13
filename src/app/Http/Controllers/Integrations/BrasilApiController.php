<?php

declare(strict_types=1);

namespace App\Http\Controllers\Integrations;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultarCepRequest;
use App\Http\Requests\ConsultarCnpjRequest;
use App\Services\BrasilApiService;
use Illuminate\Http\JsonResponse;

/**
 * Fachada HTTP fina para consultas na BrasilAPI.
 *
 * Erros externos são traduzidos e renderizados automaticamente por ExternalApiException,
 * mantendo as ações do controller livres de blocos try/catch repetitivos.
 */
class BrasilApiController extends Controller
{
    public function __construct(
        private readonly BrasilApiService $brasilApi,
    ) {}

    public function cnpj(ConsultarCnpjRequest $request): JsonResponse
    {
        $dados = $this->brasilApi->consultarCnpj($request->validated('cnpj'));

        return response()->json([
            'data' => $dados->toArray(),
        ]);
    }

    public function cep(ConsultarCepRequest $request): JsonResponse
    {
        $dados = $this->brasilApi->consultarCep($request->validated('cep'));

        return response()->json([
            'data' => $dados->toArray(),
        ]);
    }
}
