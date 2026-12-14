<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

// Lista Semana 14 - Ex 2 - recurso somente leitura (so index e show)
// criado com: php artisan make:controller FornecedorController --resource
// os metodos create, store, edit, update e destroy foram tirados pois a rota usa ->only()

class FornecedorController extends Controller
{
    //lista simulada de fornecedores
    private function fornecedores(): array
    {
        return [
            1 => ["id" => 1, "nome" => "Aços Brasil Ltda", "categoria" => "Matéria-prima"],
            2 => ["id" => 2, "nome" => "Ferramentaria Paulista", "categoria" => "Ferramentas"],
            3 => ["id" => 3, "nome" => "Lubrificantes Industriais SA", "categoria" => "Insumos"],
        ];
    }

    /**
     * Listar todos os fornecedores
     */
    public function index(): JsonResponse
    {
        return response()->json(array_values($this->fornecedores()));
    }

    /**
     * Exibir um fornecedor especifico
     */
    public function show(int $id): JsonResponse
    {
        $fornecedor = $this->fornecedores()[$id] ?? null;

        if ($fornecedor === null) {
            return response()->json(["erro" => "Fornecedor não encontrado"], 404);
        }
        return response()->json($fornecedor);
    }
}
