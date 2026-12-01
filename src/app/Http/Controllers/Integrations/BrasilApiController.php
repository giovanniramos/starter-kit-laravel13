<?php

declare(strict_types=1);

namespace App\Http\Controllers\Integrations;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultarCnpjRequest;
use App\Services\BrasilApiService;
use Illuminate\Http\JsonResponse;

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
}
