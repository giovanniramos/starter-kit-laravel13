<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultarCnpjRequest;
use App\Services\BrasilApiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;

class CnpjConsultaController extends Controller
{
    public function __invoke(ConsultarCnpjRequest $request, BrasilApiService $brasilApi): JsonResponse
    {
        try {
            $empresa = $brasilApi->consultarCnpj($request->validated('cnpj'));
        } catch (ConnectionException|RequestException $exception) {
            if ($exception instanceof RequestException && $exception->response->badRequest()) {
                return response()->json(['message' => 'O CNPJ informado é inválido.'], 422);
            }

            return response()->json([
                'message' => 'A consulta de CNPJ está temporariamente indisponível. Tente novamente em instantes.',
            ], 503);
        }

        if ($empresa === null) {
            return response()->json(['message' => 'CNPJ não encontrado na base consultada.'], 404);
        }

        return response()->json(['data' => $empresa]);
    }
}
