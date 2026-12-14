<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntregaRequest;
use App\Http\Requests\UpdateEntregaRequest;
use App\Http\Resources\EntregaResource;
use App\Models\Entrega;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

// API REST de entregas (rotas em routes/api.php com prefixo /api)
final class EntregaController extends Controller
{
    // GET /api/entregas -> 200 com data, links e meta
    public function index(): AnonymousResourceCollection
    {
        $entregas = Entrega::with('pedido.cliente')
            ->orderByDesc('created_at')
            ->paginate(10);

        return EntregaResource::collection($entregas);
    }

    // POST /api/entregas -> 201 Created
    public function store(StoreEntregaRequest $request): JsonResponse
    {
        $entrega = Entrega::create($request->validated());
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // GET /api/entregas/{id} -> 200 (ou 404 se nao existir)
    public function show(Entrega $entrega): EntregaResource
    {
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    // PUT /api/entregas/{id} -> 200 com os dados atualizados
    public function update(UpdateEntregaRequest $request, Entrega $entrega): EntregaResource
    {
        $entrega->update($request->validated());
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    // DELETE /api/entregas/{id} -> 204 sem corpo
    public function destroy(Entrega $entrega): Response
    {
        $entrega->delete();

        return response()->noContent();
    }
}
