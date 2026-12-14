<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\PerfilFinanceiro;
use App\Models\Produto;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder {
    // carga completa pra testar os relacionamentos
    public function run(): void {
        // 1. categorias e produtos (SKU no padrao PRD-0000 da regra da semana 18)
        $catUsinagem = Categoria::create(['nome' => 'Usinagem de Precisão', 'slug' => 'usinagem-precisao']);
        $catRobo = Categoria::create(['nome' => 'Automação Robótica', 'slug' => 'automacao-robotica']);
        $fresa = Produto::create(['categoria_id' => $catUsinagem->id, 'sku' => 'PRD-0501', 'nome' => 'Fresa Metal Duro 12mm', 'preco' => 180.00, 'estoque' => 50]);
        $broca = Produto::create(['categoria_id' => $catUsinagem->id, 'sku' => 'PRD-0502', 'nome' => 'Broca Canhoneira HSS', 'preco' => 240.00, 'estoque' => 30]);
        $sensor = Produto::create(['categoria_id' => $catRobo->id, 'sku' => 'PRD-0801', 'nome' => 'Sensor Indutivo PNP M12', 'preco' => 320.00, 'estoque' => 80]);

        // 2. clientes com perfil financeiro (1:1)
        $clienteAuto = Cliente::create(['razao_social' => 'AutoTech Montadora S/A', 'cnpj' => '12.345.678/0001-90', 'email' => 'suprimentos@autotech.com', 'telefone' => '(11) 4002-8922']);
        PerfilFinanceiro::create(['cliente_id' => $clienteAuto->id, 'limite_credito' => 250000.00, 'dias_faturamento' => 45, 'status_credito' => 'VIP']);
        $clienteMetal = Cliente::create(['razao_social' => 'Metalúrgica Precision Tech', 'cnpj' => '98.765.432/0001-10', 'email' => 'compras@precisiontech.com', 'telefone' => '(19) 3881-4500']);
        PerfilFinanceiro::create(['cliente_id' => $clienteMetal->id, 'limite_credito' => 80000.00, 'dias_faturamento' => 30, 'status_credito' => 'APROVADO']);

        // 3. pedidos com itens na tabela pivo (1:N e N:N)
        $pedido1 = Pedido::create(['cliente_id' => $clienteAuto->id, 'numero_pedido' => 'PED-2026-001', 'status' => 'APROVADO', 'data_pedido' => '2026-11-10', 'valor_total' => 6400.00]);
        $pedido1->produtos()->attach([
            $fresa->id  => ['quantidade' => 20, 'preco_unitario' => 180.00],
            $sensor->id => ['quantidade' => 10, 'preco_unitario' => 280.00]
        ]);

        $pedido2 = Pedido::create(['cliente_id' => $clienteMetal->id, 'numero_pedido' => 'PED-2026-002', 'status' => 'PENDENTE', 'data_pedido' => '2026-11-12', 'valor_total' => 3600.00]);
        $pedido2->produtos()->attach([
            $broca->id => ['quantidade' => 15, 'preco_unitario' => 240.00]
        ]);
    }
}
