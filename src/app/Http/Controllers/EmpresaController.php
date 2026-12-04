<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmpresaRequest;
use App\Http\Resources\EmpresaResource;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $empresas = Empresa::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $termo = '%' . $request->search . '%';
                $query->where(function ($q) use ($termo) {
                    $q->where('razao_social', 'like', $termo)
                      ->orWhere('nome_fantasia', 'like', $termo)
                      ->orWhere('cnpj', 'like', $termo)
                      ->orWhere('cidade', 'like', $termo);
                });
            })
            ->latest()
            ->get();

        return EmpresaResource::collection($empresas);
    }

    public function store(EmpresaRequest $request)
    {
        $empresa = Empresa::create($request->validated());

        return new EmpresaResource($empresa)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Empresa $empresa)
    {
        return new EmpresaResource($empresa);
    }

    public function update(EmpresaRequest $request, Empresa $empresa)
    {
        $empresa->update($request->validated());

        return new EmpresaResource($empresa);
    }

    public function destroy(Empresa $empresa)
    {
        $empresa->delete();

        return response()->noContent();
    }
}
