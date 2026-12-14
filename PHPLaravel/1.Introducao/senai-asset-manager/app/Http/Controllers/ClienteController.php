<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Listar todos os clientes cadastrados
     */
    public function index(): View
    {
        return view("clientes.index", [
            "clientes"  => Cliente::all(), //busca todo os clientes do banco
            "titulo"    => "Parceiros e Clientes Industriais"
        ]);
    }

    /**
     * exibir um Formulário para cadastro de novos clientes
     */
    public function create() : View
    {
        return view("clientes.create", [
            "titulo" => "Novo Cadastro de Parceiro Industrial"
        ]);
    }

    /**
     * Salva os dados do novo cliente no banco de dados usando request e dando uma response 
     */
    public function store(Request $request) : RedirectResponse
    {
        $dados = $request->validate([
            "razao_social" => "required|min:3",
            "cnpj"         => "required|unique:clientes,cnpj", // 
            "setor"        => "required"
        ]);
        // fazer o cadastro no banco
        Cliente::create($dados);
        return redirect()->route("clientes.index")->with("sucesso", "Cliente Cadastrado com sucesso");
    }

    /**
     * Exibir os detalhes de um cliente especifico 
     */
    public function show(int $id): View
    {
        $cliente = Cliente::findOrFail($id); // manda uma mensagem de erro caso não encontrado 

        return view("clientes.show",[
            "cliente" => $cliente,
            "titulo"  => "Ficha Técnica: {$cliente["razao_social"]}"
        ]);
    }

    /**
     * Exibir um formulario com os dados de um cliente especifico para atualização 
     */
    public function edit(string $id): View
    {
        $cliente = Cliente::findOrFail($id);

        return view("clientes.edit", [
            "cliente"   => $cliente,
            "titulo"    => "Editar parceiro {$cliente ["razao_social"]}"
        ]);
    }

    /**
     * Atualizar os dados do cliente utilizando method spoofing(PUT)
     */
    public function update(Request $request, int $id):
    RedirectResponse{
        $dados = $request->validate([
            "razao_social"  => "required|min:3",
            "setor"         => "required"
        ]);
        Cliente::findOrFail($id)->update($dados);
        return redirect()->route("clientes.show", $id)->with
        ("sucesso", "Dados atualizados com sucesso");
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        Cliente::findOrFail($id)->delete();
        return redirect()->route("clientes.index")->with("sucesso", "parceiro removido do sistema");

    }

    //filtragem de Clintes/Empresas por setor
    public function filtrarPorSetor (?string $setor = null): View {
        $consulta = Cliente::query();
        if($setor !== null) {
            $consulta->where("setor", "like", $setor);
        }

        return view("clientes.index", [
            "clientes"  => $consulta->get(),
            "titulo"    => $setor ? "Setor: ".ucfirst($setor) :
            "Todos os Setores"
        ]);
    }

    // Lista Semana 14 - Ex 1 - contratos do cliente filtrados pelo ano
    public function contratosPorAno(int $cliente, int $ano): JsonResponse {
        $parceiro = Cliente::findOrFail($cliente);

        //contratos simulados (ainda nao temos a tabela de contratos)
        $contratos = collect([
            ["numero" => "CT-{$ano}-001", "descricao" => "Manutenção preventiva de tornos CNC", "ano" => $ano],
            ["numero" => "CT-{$ano}-002", "descricao" => "Fornecimento de ferramentas de usinagem", "ano" => $ano],
            ["numero" => "CT-2023-010", "descricao" => "Calibração de instrumentos", "ano" => 2023],
        ])->where("ano", $ano)->values();

        return response()->json([
            "cliente"   => $parceiro->razao_social,
            "ano"       => $ano,
            "contratos" => $contratos
        ]);
    }

    // Ex 3 - lendo IP e navegador pelo Request injetado pelo Laravel
    public function origemRequisicao(Request $request): JsonResponse {
        return response()->json([
            "ip"          => $request->ip(),
            "user_agent"  => $request->userAgent(),
            "metodo"      => $request->method(),
            "url"         => $request->fullUrl()
        ]);
    }

    // Ex 4 - rota administrativa (grupo /admin)
    public function auditoriaClientes(): JsonResponse {
        return response()->json([
            "parceiros_ativos" => Cliente::where("status", "ATIVO")->count(),
            "total_parceiros"  => Cliente::count(),
            "url_desta_rota"   => route("admin.auditoria.clientes")
        ]);
    }

    // Ex 5 - PATCH que so troca o status (ATIVO <-> SUSPENSO)
    public function alterarStatus(Request $request, int $id): RedirectResponse {
        $cliente = Cliente::findOrFail($id);
        $cliente->status = $cliente->status === "ATIVO" ? "SUSPENSO" : "ATIVO";
        $cliente->save();

        return redirect()->route("clientes.index")
            ->with("sucesso", "Status de {$cliente->razao_social} alterado para {$cliente->status}");
    }
}
