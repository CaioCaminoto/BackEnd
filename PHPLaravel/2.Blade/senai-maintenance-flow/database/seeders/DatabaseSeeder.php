<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder {
    /**
     * Carga inicial pra testar as telas (maquinas e algumas O.S.).
     */
    public function run(): void {
        $cnc = Equipamento::create(['tag' => 'CNC-01', 'nome' => 'Torno CNC 5 Eixos Romi', 'setor' => 'Usinagem', 'criticidade' => 'ALTA', 'status' => 'OPERANDO']);
        $prensa = Equipamento::create(['tag' => 'PRS-02', 'nome' => 'Prensa Hidráulica 200t', 'setor' => 'Estamparia', 'criticidade' => 'CRITICA', 'status' => 'MANUTENCAO']);
        Equipamento::create(['tag' => 'ROB-03', 'nome' => 'Robô Soldador ABB', 'setor' => 'Soldagem', 'criticidade' => 'MEDIA', 'status' => 'OPERANDO']);
        Equipamento::create(['tag' => 'CMP-04', 'nome' => 'Compressor de Ar Parafuso', 'setor' => 'Utilidades', 'criticidade' => 'BAIXA', 'status' => 'PARADO']);

        OrdemServico::create([
            'codigo' => 'OS-20261119-0001', 'titulo' => 'Vazamento de óleo no cilindro principal',
            'equipamento_id' => $prensa->id, 'tipo' => 'CORRETIVA', 'prioridade' => 'CRITICA',
            'status' => 'EM_ANDAMENTO', 'tecnico' => 'Carlos Eduardo',
            'data_abertura' => '2026-11-19', 'prazo_limite' => '2026-11-21',
        ]);
        OrdemServico::create([
            'codigo' => 'OS-20261119-0002', 'titulo' => 'Troca preventiva dos rolamentos do eixo árvore',
            'equipamento_id' => $cnc->id, 'tipo' => 'PREVENTIVA', 'prioridade' => 'MEDIA',
            'status' => 'ABERTA', 'tecnico' => 'Fernanda Lima',
            'data_abertura' => '2026-11-19', 'prazo_limite' => '2026-11-28',
        ]);
    }
}
